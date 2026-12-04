<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\AuthenticationException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class WalletService
{
    private const int CACHE_TTL = 60;
    private const string WALLET = 'prosearch';
    private const string LEGACY_WALLET = 'embedding';

    public function __construct(
        private readonly BluebotClient $client,
        private readonly ?CacheInterface $cache = null,
    ) {
    }

    /** @return array{wallet: array, notifications: array, packages: array, errors: array} */
    public function overview(BluebotConnection $connection, bool $refresh = false): array
    {
        $errors = [];
        $wallet = $this->safe(fn(): array => $this->balance($connection, $refresh), $errors, 'wallet');
        $notifications = $this->safe(fn(): array => $this->notificationSettings($connection, $refresh), $errors, 'notifications');
        $packages = $this->safe(fn(): array => $this->packages($connection, $refresh), $errors, 'packages');

        return ['wallet' => $wallet, 'notifications' => $notifications, 'packages' => $packages, 'errors' => $errors];
    }

    public function balance(BluebotConnection $connection, bool $refresh = false): array
    {
        return $this->cached($connection, 'balance', $refresh, function () use ($connection): array {
            $wallet = $this->withLegacyWallet(fn(string $type): array => $this->client->wallet($connection, $type));

            // Older Bluebot versions do not expose the threshold base; approximate from unspent lots.
            $wallet['threshold_base'] = array_sum(array_map(
                static fn(array $lot): float => (float)($lot['original_amount'] ?? 0),
                array_filter((array)($wallet['lots'] ?? []), static fn($lot): bool => \is_array($lot) && (float)($lot['remaining_amount'] ?? 0) > 0),
            ));

            return $wallet;
        });
    }

    public function packages(BluebotConnection $connection, bool $refresh = false): array
    {
        return $this->cached($connection, 'packages', $refresh, function () use ($connection): array {
            $catalog = (array)($this->client->topupPackages($connection)['data'] ?? []);
            $select = static fn(string $type): array => array_filter($catalog, static fn($package): bool => \is_array($package) && $type === ($package['wallet'] ?? null));

            return array_values($select(self::WALLET) ?: $select(self::LEGACY_WALLET));
        });
    }

    public function notificationSettings(BluebotConnection $connection, bool $refresh = false): array
    {
        return $this->cached($connection, 'notifications', $refresh, fn(): array => $this->client->notificationSettings($connection));
    }

    public function topups(BluebotConnection $connection, ?string $cursor = null, bool $refresh = false): array
    {
        return $this->cached($connection, $this->pageKey('topups', $cursor), $refresh, fn(): array => $this->client->topups($connection, ['limit' => 20, 'cursor' => $cursor]));
    }

    public function ledger(BluebotConnection $connection, ?string $cursor = null, bool $refresh = false): array
    {
        return $this->cached($connection, $this->pageKey('ledger', $cursor), $refresh, function () use ($connection, $cursor): array {
            $ledger = $this->withLegacyWallet(fn(string $type): array => $this->client->ledger($connection, $type, ['limit' => 20, 'cursor' => $cursor]));

            if (!\is_array($ledger['data'] ?? null)) {
                return $ledger;
            }

            $modelServices = null;

            foreach ($ledger['data'] as $index => $entry) {
                if (!\is_array($entry)) {
                    continue;
                }

                $service = $entry['service'] ?? null;
                if (\is_string($service) && '' !== trim($service)) {
                    if ('text' === $service) {
                        $ledger['data'][$index]['service'] = 'chat';
                    }
                    continue;
                }

                $metadata = \is_array($entry['metadata'] ?? null) ? $entry['metadata'] : [];
                $metadataService = $metadata['service'] ?? null;
                if (\is_string($metadataService) && '' !== trim($metadataService)) {
                    // bluebot records the wallet type of the inference ("text" for chat completions)
                    $ledger['data'][$index]['service'] = 'text' === $metadataService ? 'chat' : $metadataService;
                    continue;
                }

                // Older Bluebot versions recorded the charged model, not its service; archived months
                // arrive as monthly totals ("usage_summary") with the model only. Only use it for usage
                // debits and only if Bluebot publishes the type of that model.
                $model = $metadata['model'] ?? null;
                if (\in_array($entry['type'] ?? null, ['usage', 'usage_summary'], true) && \is_string($model) && '' !== $model) {
                    $modelServices ??= $this->modelServices($connection);
                    if (isset($modelServices[$model])) {
                        $ledger['data'][$index]['service'] = $modelServices[$model];
                    }
                }
            }

            return $ledger;
        });
    }

    /** @return array<string, string> model id => "embedding" or "chat" */
    private function modelServices(BluebotConnection $connection): array
    {
        try {
            return $this->cached($connection, 'model_services', false, function () use ($connection): array {
                $models = [];
                foreach ((array)($this->client->models($connection)['data'] ?? []) as $model) {
                    if (\is_array($model) && \in_array($model['type'] ?? null, ['embedding', 'chat'], true) && \is_string($model['id'] ?? null)) {
                        $models[$model['id']] = $model['type'];
                    }
                }

                return $models;
            });
        } catch (BluebotException) {
            return []; // The ledger is still useful if model metadata is unavailable.
        }
    }

    public function invoice(BluebotConnection $connection, string $id): array
    {
        return $this->client->invoice($connection, $id);
    }

    public function createTopup(BluebotConnection $connection, string $packageId, string $idempotencyKey): array
    {
        $result = $this->client->createTopup($connection, $packageId, $idempotencyKey);
        $this->forget($connection, $this->pageKey('topups', null));

        return $result;
    }

    public function topupStatus(BluebotConnection $connection, string $id): array
    {
        $topup = $this->client->topup($connection, $id);

        if ('completed' === ($topup['status'] ?? '')) {
            foreach (['balance', $this->pageKey('topups', null), $this->pageKey('ledger', null)] as $key) {
                $this->forget($connection, $key);
            }
        }

        return $topup;
    }

    public function updateNotifications(BluebotConnection $connection, array $settings): array
    {
        $payload = [];

        if (isset($settings['threshold_percent'])) {
            $payload['threshold_percent'] = max(1, min(99, (int)$settings['threshold_percent']));
        }

        if (isset($settings['notify_on_zero'])) {
            $payload['notify_on_zero'] = (bool)$settings['notify_on_zero'];
        }

        if (\array_key_exists('email', $settings)) {
            $email = trim((string)$settings['email']);
            $payload['email'] = '' === $email ? null : $email;
        }

        $result = $this->client->updateNotificationSettings($connection, $payload);
        $this->forget($connection, 'notifications');

        return $result;
    }

    public function register(BluebotConnection $connection, array $profile): array
    {
        return $this->client->register($connection, $profile);
    }

    public function resendVerification(BluebotConnection $connection, string $email): array
    {
        return $this->client->resendVerification($connection, $email);
    }

    public function verify(BluebotConnection $connection, #[\SensitiveParameter] string $token): array
    {
        return $this->client->verify($connection, $token);
    }

    public function recover(BluebotConnection $connection, string $email): array
    {
        return $this->client->recover($connection, $email);
    }

    public function confirmRecover(BluebotConnection $connection, #[\SensitiveParameter] string $token, string $name = ''): array
    {
        return $this->client->confirmRecover($connection, $token, $name);
    }

    private function withLegacyWallet(callable $load): array
    {
        try {
            return $load(self::WALLET);
        } catch (BluebotException $e) {
            if (404 !== $e->getStatusCode()) {
                throw $e;
            }

            return $load(self::LEGACY_WALLET);
        }
    }

    private function safe(callable $load, array &$errors, string $section): array
    {
        try {
            return $load();
        } catch (BluebotException $e) {
            $errors[$section] = ['message' => $e->getMessage(), 'code' => $e->getErrorCode(), 'status' => $e->getStatusCode(), 'scope' => $e instanceof AuthenticationException ? $e->getMissingScope() : null];

            // Keep the existing overview shape even when the balance call fails.
            return 'wallet' === $section ? ['threshold_base' => 0] : [];
        }
    }

    private function cached(BluebotConnection $connection, string $name, bool $refresh, callable $load): array
    {
        if (null === $this->cache) {
            return $load();
        }

        $key = $this->cacheKey($connection, $name);

        if ($refresh) {
            $this->cache->delete($key);
        }

        return $this->cache->get($key, static function (ItemInterface $item) use ($load): array {
            $item->expiresAfter(self::CACHE_TTL);

            return $load();
        });
    }

    private function cacheKey(BluebotConnection $connection, string $name): string
    {
        return 'prosearch_wallet_' . $name . '_' . hash('sha256', $connection->url . '|' . $connection->getApiKey());
    }

    private function forget(BluebotConnection $connection, string $name): void
    {
        $this->cache?->delete($this->cacheKey($connection, $name));
    }

    private function pageKey(string $name, ?string $cursor): string
    {
        return $name . '_' . hash('sha256', (string)$cursor);
    }
}