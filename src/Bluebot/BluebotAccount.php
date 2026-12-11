<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingBlocker;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingCache;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingPricing;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingRecovery;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Alnv\ProSearchIndexerContaoAdapterBundle\Security\SecretBox;
use Alnv\ProSearchIndexerContaoAdapterBundle\Stats\SearchStatsRepository;
use Doctrine\DBAL\Connection;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class BluebotAccount
{
    public const int CACHE_TTL = 60;
    public const string WALLET = 'embedding';
    public const array PERIODS = ['7d', '30d', 'month', '12m'];
    public const array KEY_ROLES = ['indexing', 'search', 'chat'];

    public function __construct(
        private readonly EmbeddingSettings    $settings,
        private readonly BluebotSettings      $bluebot,
        private readonly BluebotClient        $client,
        private readonly WalletService        $wallet,
        private readonly EmbeddingCache       $embeddingCache,
        private readonly EmbeddingPricing     $pricing,
        private readonly EmbeddingRecovery    $recovery,
        private readonly EmbeddingBlocker     $blocker,
        private readonly IndicesRepository    $indices,
        private readonly LicenseProvider      $licenseProvider,
        private readonly SecretBox            $secretBox,
        private readonly Connection           $connection,
        private readonly ?CacheInterface      $cache = null,
    )
    {
    }

    public function hasAccount(): bool
    {
        return '' !== $this->bluebot->getIndexingKey();
    }

    public function overview(bool $refresh = false): array
    {
        $connection = $this->bluebot->indexingConnection();
        $local = $this->localStatistics();
        $data = [
            'account' => $this->hasAccount(),
            'enabled' => $this->settings->isEnabled(),
            'search_key' => '' !== $this->bluebot->getSearchKey(),
            'separate_keys' => '' !== $this->bluebot->getSearchKey() && $this->bluebot->getSearchKey() !== $this->bluebot->getIndexingKey(),
            'unreadable_key' => $this->bluebot->hasUnreadableKey(),
            'blocked' => $this->settings->getBlockedReason(),
            'blocked_message' => $this->settings->getBlockedMessage(),
            'blocked_at' => $this->settings->getBlockedAt() ?: null,
            'model' => $this->settings->getModel(),
            'dimensions' => $this->settings->getDimensions(),
            'api_url' => $this->bluebot->getApiUrl(),
            'local' => $local,
            'errors' => [],
        ];

        if (!$this->hasAccount()) {
            return $data;
        }

        $data = array_replace($data, $this->wallet->overview($connection, $refresh));

        if ($refresh) {
            $this->pricing->forget();
        }

        $data['price'] = ['per_million' => $this->pricing->getPricePerMillion(), 'currency' => $this->pricing->getCurrency()];

        return $data;
    }

    public function usage(string $period, bool $refresh = false): array
    {
        if (!\in_array($period, self::PERIODS, true)) {
            throw new \InvalidArgumentException('Unknown period.');
        }

        $tz = new \DateTimeZone('UTC');
        $to = new \DateTimeImmutable('tomorrow', $tz);
        $from = match ($period) {
            '7d' => new \DateTimeImmutable('-6 days midnight', $tz),
            '30d' => new \DateTimeImmutable('-29 days midnight', $tz),
            'month' => new \DateTimeImmutable('first day of this month midnight', $tz),
            '12m' => new \DateTimeImmutable('first day of -11 months midnight', $tz),
        };

        $roles = $this->projectKeyIds();
        $projectIds = array_values(array_unique(array_merge(...array_values($roles))));
        // one account can serve several projects: only the usage of the keys of this project is shown
        $scope = [] !== $projectIds ? ['api_key_id' => implode(',', $projectIds)] : [];
        $query = ['model' => $this->settings->getModel(), 'from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')] + $scope;
        $connection = $this->bluebot->indexingConnection();
        $cacheScope = [] !== $scope ? '_' . substr(hash('sha256', $scope['api_key_id']), 0, 12) : '';
        // 12 months are shown per month: bluebot keeps single usage records only for the last months and
        // archives older ones as monthly totals, which group_by=month includes.
        $monthly = '12m' === $period;
        $rows = $this->cached('usage_' . ($monthly ? 'month' : 'day') . '_' . $period . $cacheScope, $refresh, function () use ($connection, $query, $monthly): array {
            if (!$monthly) {
                return $this->client->usage($connection, $query + ['group_by' => 'day']);
            }

            try {
                return $this->client->usage($connection, $query + ['group_by' => 'month']);
            } catch (BluebotException $e) {
                if ('invalid_group_by' !== $e->getErrorCode()) {
                    throw $e;
                }

                // Older bluebot versions without group_by=month: sum the days per month.
                $byMonth = [];
                foreach ((array)($this->client->usage($connection, $query + ['group_by' => 'day'])['data'] ?? []) as $row) {
                    $month = substr((string)($row['day'] ?? ''), 0, 7);
                    $byMonth[$month] ??= ['month' => $month, 'requests' => 0, 'total_tokens' => 0, 'cost' => 0.0];
                    $byMonth[$month]['requests'] += (int)($row['requests'] ?? 0);
                    $byMonth[$month]['total_tokens'] += (int)($row['total_tokens'] ?? 0);
                    $byMonth[$month]['cost'] += (float)($row['cost'] ?? 0);
                }

                return ['data' => array_values($byMonth)];
            }
        });
        $keys = $this->cached('usage_key_' . $period . $cacheScope, $refresh, fn(): array => $this->client->usage($connection, $query + ['group_by' => 'api_key']));

        $byBucket = [];

        foreach ((array)($rows['data'] ?? []) as $row) {
            $byBucket[(string)($row[$monthly ? 'month' : 'day'] ?? '')] = $row;
        }

        $series = [];
        $totals = ['requests' => 0, 'tokens' => 0, 'cost' => 0.0];

        for ($day = $from; $day < $to; $day = $day->modify($monthly ? '+1 month' : '+1 day')) {
            $row = $byBucket[$day->format($monthly ? 'Y-m' : 'Y-m-d')] ?? [];
            $series[] = ['day' => $day->format('Y-m-d'), 'requests' => (int)($row['requests'] ?? 0), 'tokens' => (int)($row['total_tokens'] ?? 0), 'cost' => (float)($row['cost'] ?? 0)];
            $totals['requests'] += (int)($row['requests'] ?? 0);
            $totals['tokens'] += (int)($row['total_tokens'] ?? 0);
            $totals['cost'] += (float)($row['cost'] ?? 0);
        }

        $split = ['indexing' => null, 'search' => null, 'chat' => null, 'other' => null];

        foreach ((array)($keys['data'] ?? []) as $row) {
            $id = (string)($row['api_key'] ?? $row['api_key_id'] ?? '');
            $part = 'other';

            foreach (self::KEY_ROLES as $role) {
                if (\in_array($id, $roles[$role], true)) {
                    $part = $role;

                    break;
                }
            }

            $split[$part] ??= ['requests' => 0, 'tokens' => 0, 'cost' => 0.0];
            $split[$part]['requests'] += (int)($row['requests'] ?? 0);
            $split[$part]['tokens'] += (int)($row['total_tokens'] ?? 0);
            $split[$part]['cost'] += (float)($row['cost'] ?? 0);
        }

        $totals['cost'] = round($totals['cost'], 6);

        return [
            'period' => $period,
            'from' => $from->format('Y-m-d'),
            'to' => $to->modify('-1 day')->format('Y-m-d'),
            'granularity' => $monthly ? 'month' : 'day',
            'series' => $series,
            'totals' => $totals,
            'split' => $split,
            'split_available' => [] !== $projectIds,
            // project: usage of the keys of this project; account: key ids unknown, usage of all projects
            'scope' => [] !== $projectIds ? 'project' : 'account',
            // archived months (older than about 6 months) only exist as account totals without keys
            'archive_excluded' => [] !== $projectIds && $monthly,
        ];
    }

    public function topups(?string $cursor = null, bool $refresh = false): array
    {
        return $this->wallet->topups($this->bluebot->indexingConnection(), $cursor, $refresh);
    }

    public function invoice(string $id): array
    {
        return $this->wallet->invoice($this->bluebot->indexingConnection(), $id);
    }

    public function createTopup(string $packageId, string $idempotencyKey): array
    {
        return $this->wallet->createTopup($this->bluebot->indexingConnection(), $packageId, $idempotencyKey);
    }

    public function topupStatus(string $id): array
    {
        $topup = $this->wallet->topupStatus($this->bluebot->indexingConnection(), $id);

        if ('completed' === ($topup['status'] ?? '')) {
            if (EmbeddingSettings::BLOCKED_CREDIT === $this->settings->getBlockedReason()) {
                $this->blocker->clear();
            }

            $topup['catch_up'] = $this->recovery->run(true);
        }

        return $topup;
    }

    public function updateNotifications(array $settings): array
    {
        return $this->wallet->updateNotifications($this->bluebot->indexingConnection(), $settings);
    }

    public function register(array $profile): array
    {
        return $this->wallet->register($this->bluebot->anonymousConnection(), $profile);
    }

    public function resendVerification(string $email): array
    {
        return $this->wallet->resendVerification($this->bluebot->anonymousConnection(), $email);
    }

    public function verify(#[\SensitiveParameter] string $token, string $host = ''): array
    {
        $result = $this->wallet->verify($this->bluebot->anonymousConnection(), $token);

        return ['customer' => (array)($result['customer'] ?? [])] + $this->connectKey((array)($result['api_key'] ?? []), $host);
    }

    public function recover(string $email): array
    {
        return $this->wallet->recover($this->bluebot->anonymousConnection(), $email);
    }

    public function confirmRecover(#[\SensitiveParameter] string $token, string $host = ''): array
    {
        $name = 'ProSearch' . ('' !== $host ? ' (' . mb_substr($host, 0, 80) . ')' : '');
        $result = $this->wallet->confirmRecover($this->bluebot->anonymousConnection(), $token, $name);

        return $this->connectKey((array)($result['api_key'] ?? []), $host);
    }

    private function connectKey(#[\SensitiveParameter] array $apiKey, string $host): array
    {
        $plain = (string)($apiKey['key'] ?? '');

        if ('' === $plain) {
            throw new BluebotException('bluebot did not return an API key.', 502, 'invalid_response');
        }

        $this->storeKeys(['bluebotApiKey' => $this->secretBox->encrypt($plain), 'bluebotApiKeyId' => (string)($apiKey['id'] ?? ''), 'embeddingsEnabled' => '1']);
        $message = '';

        try {
            $this->createSearchKey($host);
        } catch (BluebotException $e) {
            $message = $e->getMessage();
        }

        // documents transferred before the account existed get their vectors now
        $requeued = $this->recovery->catchUpAll();

        return ['search_key' => '' !== $this->bluebot->getSearchKey(), 'message' => $message, 'requeued' => $requeued];
    }

    public function createSearchKey(string $host = ''): void
    {
        $this->createKey('bluebotSearchApiKey', 'ProSearch Suche', ['inference:embedding'], $host);
    }

    public function createChatKey(string $host = ''): void
    {
        $this->createKey('bluebotChatApiKey', 'ProSearch KI-Antwort', ['inference:text'], $host);
    }

    private function createKey(string $field, string $name, array $scopes, string $host): void
    {
        $key = $this->client->createKey($this->bluebot->indexingConnection(), $name . ('' !== $host ? ' (' . mb_substr($host, 0, 80) . ')' : ''), $scopes);
        $plain = (string)($key['key'] ?? '');

        if ('' === $plain) {
            throw new BluebotException('bluebot did not return the new API key.', 502, 'invalid_response');
        }

        $this->storeKeys([$field => $this->secretBox->encrypt($plain), $field . 'Id' => (string)($key['id'] ?? '')]);
    }

    public function keyIds(bool $resolve = true): array
    {
        $ids = ['indexing' => $this->bluebot->getIndexingKeyId(), 'search' => $this->bluebot->getSearchKeyId(), 'chat' => $this->bluebot->getChatKeyId()];
        $complete = '' !== $ids['indexing'] && ('' !== $ids['search'] || '' === $this->bluebot->getSearchKey()) && ('' !== $ids['chat'] || '' === $this->bluebot->getChatKey());

        if (!$resolve || $complete) {
            return $ids;
        }

        try {
            $keys = $this->cached('keys', false, fn(): array => $this->client->keys($this->bluebot->indexingConnection()));
        } catch (BluebotException) {
            return $ids;
        }

        $update = [];

        foreach ((array)($keys['data'] ?? []) as $key) {
            $prefix = (string)($key['prefix'] ?? '');

            if ('' === $prefix || null !== ($key['revoked_at'] ?? null)) {
                continue;
            }

            if ('' === $ids['indexing'] && str_starts_with($this->bluebot->getIndexingKey(), $prefix)) {
                $ids['indexing'] = $update['bluebotApiKeyId'] = (string)$key['id'];
            } elseif ('' === $ids['search'] && '' !== $this->bluebot->getSearchKey() && str_starts_with($this->bluebot->getSearchKey(), $prefix)) {
                $ids['search'] = $update['bluebotSearchApiKeyId'] = (string)$key['id'];
            } elseif ('' === $ids['chat'] && '' !== $this->bluebot->getChatKey() && str_starts_with($this->bluebot->getChatKey(), $prefix)) {
                $ids['chat'] = $update['bluebotChatApiKeyId'] = (string)$key['id'];
            }
        }

        if ([] !== $update) {
            $this->storeKeys($update);
        }

        return $ids;
    }

    /**
     * Ids of all keys this project uses or used, per role (current keys and the history in
     * tl_search_credentials.bluebotKeyHistory). New ids are added to the history.
     *
     * @return array{indexing: list<string>, search: list<string>, chat: list<string>}
     */
    public function projectKeyIds(bool $resolve = true): array
    {
        try {
            $current = $this->keyIds($resolve);
        } catch (\Throwable) {
            $current = ['indexing' => $this->bluebot->getIndexingKeyId(), 'search' => $this->bluebot->getSearchKeyId(), 'chat' => $this->bluebot->getChatKeyId()];
        }

        $credentials = $this->licenseProvider->getCredentials();
        $history = self::decodeKeyHistory(\is_array($credentials) ? ($credentials['bluebotKeyHistory'] ?? null) : null);
        $merged = self::mergeKeyHistory($history, $current);

        if ($merged !== $history && \is_array($credentials) && isset($credentials['id'])) {
            try {
                $this->storeKeys(['bluebotKeyHistory' => json_encode($merged, JSON_THROW_ON_ERROR)]);
            } catch (\Throwable) {
                // column not created yet (database update pending): the current keys are used
            }
        }

        return $merged;
    }

    /**
     * @return array{indexing: list<string>, search: list<string>, chat: list<string>}
     */
    public static function decodeKeyHistory(mixed $value): array
    {
        $data = \is_string($value) && '' !== $value ? json_decode($value, true) : null;
        $history = [];

        foreach (self::KEY_ROLES as $role) {
            $ids = \is_array($data) && \is_array($data[$role] ?? null) ? $data[$role] : [];
            $history[$role] = array_values(array_unique(array_filter(array_map('strval', array_filter($ids, 'is_scalar')), static fn(string $id): bool => '' !== $id && \strlen($id) <= 64)));
        }

        return $history;
    }

    /**
     * Adds the current key ids (role => id) to the history, keeps the order and avoids duplicates.
     *
     * @param array{indexing: list<string>, search: list<string>, chat: list<string>} $history
     * @param array<string, string>                                                   $current
     *
     * @return array{indexing: list<string>, search: list<string>, chat: list<string>}
     */
    public static function mergeKeyHistory(array $history, array $current): array
    {
        foreach (self::KEY_ROLES as $role) {
            $id = (string)($current[$role] ?? '');

            if ('' !== $id && !\in_array($id, $history[$role], true)) {
                $history[$role][] = $id;
            }
        }

        return $history;
    }

    /**
     * @return array<string, mixed>
     */
    public function localStatistics(): array
    {
        $stats = ['chunks' => 0, 'chunk_tokens' => 0, 'embedded' => 0, 'missing' => 0, 'missing_tokens' => 0, 'cached' => 0, 'cached_tokens' => 0, 'token_ratio' => null];

        try {
            $stats = $this->embeddingCache->statistics($this->settings->getModel(), $this->settings->getDimensions());
            $stats['pending_documents'] = $this->indices->countPendingEmbeddings();
        } catch (\Throwable $e) {
            $stats['error'] = 'database_update_required';
        }

        $stats['searches'] = $this->searchStatistics();

        return $stats;
    }

    private function searchStatistics(): array
    {
        $since = time() - 30 * 86400;
        $table = SearchStatsRepository::LOG_TABLE;

        try {
            $row = $this->connection->fetchAssociative("SELECT COUNT(*) AS searches, COUNT(DISTINCT keyword) AS keywords, AVG(CHAR_LENGTH(keyword)) AS chars, MIN(tstamp) AS first FROM $table WHERE tstamp>=? AND legacy=''", [$since]) ?: [];
        } catch (\Throwable) {
            return ['monthly' => 0.0, 'avg_chars' => 0.0, 'hit_rate' => 0.0, 'hit_rate_source' => 'none', 'hybrid' => null];
        }

        $searches = (int)($row['searches'] ?? 0);
        $first = (int)($row['first'] ?? 0);
        $coveredDays = $first > 0 ? max(1.0, (time() - max($first, $since)) / 86400) : 30.0;
        $monthly = $searches > 0 ? $searches / min(30.0, $coveredDays) * 30 : 0.0;

        $hybrid = null;

        try {
            $modes = $this->connection->fetchAllKeyValue("SELECT mode, COUNT(*) FROM $table WHERE tstamp>=? AND mode<>'' GROUP BY mode", [$since]);
            $embedded = (int)($modes['hybrid'] ?? 0) + (int)($modes['hybrid_cached'] ?? 0);
            $hybrid = ['hybrid' => (int)($modes['hybrid'] ?? 0), 'cached' => (int)($modes['hybrid_cached'] ?? 0), 'fallback' => (int)($modes['fallback'] ?? 0), 'hit_rate' => $embedded > 0 ? round((int)($modes['hybrid_cached'] ?? 0) / $embedded, 3) : null];
        } catch (\Throwable) {
            // column "mode" not created yet
        }

        if (null !== $hybrid && $hybrid['hybrid'] + $hybrid['cached'] >= 20) {
            $hitRate = (float)$hybrid['hit_rate'];
            $source = 'measured';
        } else {
            // repeated search terms within the cache lifetime are served from the query cache
            $hitRate = $searches > 0 ? max(0.0, 1 - (int)($row['keywords'] ?? 0) / $searches) : 0.0;
            $source = 'estimated';
        }

        return ['last_30_days' => $searches, 'monthly' => round($monthly, 1), 'avg_chars' => round((float)($row['chars'] ?? 0), 1), 'hit_rate' => round($hitRate, 3), 'hit_rate_source' => $source, 'hybrid' => $hybrid];
    }

    private function storeKeys(array $data): void
    {
        $credentials = $this->licenseProvider->getCredentials();

        if (!\is_array($credentials) || !isset($credentials['id'])) {
            throw new \RuntimeException('Save the ProSearch credentials ("Zugangsdaten") first.');
        }

        $this->connection->update('tl_search_credentials', $data + ['tstamp' => time()], ['id' => (int)$credentials['id']]);
        $this->licenseProvider->reset();
        $this->pricing->forget();
    }

    private function cached(string $name, bool $refresh, callable $load): array
    {
        if (null === $this->cache) {
            return $load();
        }

        $key = $this->cacheKey($name);

        if ($refresh) {
            $this->cache->delete($key);
        }

        return $this->cache->get($key, static function (ItemInterface $item) use ($load): array {
            $item->expiresAfter(self::CACHE_TTL);

            return $load();
        });
    }

    private function cacheKey(string $name): string
    {
        // per account (key): switching the key never shows data of the previous account
        return 'prosearch_bluebot_' . $name . '_' . substr(hash('sha256', $this->bluebot->getApiUrl() . '|' . $this->bluebot->getIndexingKey()), 0, 16);
    }
}