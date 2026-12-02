<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\AuthenticationException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\InsufficientCreditException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\RateLimitException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\UnavailableException;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class BluebotClient
{
    public function __construct(
        private readonly HttpClientInterface $client,
        private readonly bool                $verifyTls = true,
        private readonly float               $timeout = 30.0,
        private readonly ?LoggerInterface    $logger = null,
    )
    {
    }

    public function embeddings(BluebotConnection $connection, string $model, array $input, ?int $dimensions = null, ?float $timeout = null): array
    {
        $payload = ['model' => $model, 'input' => array_values($input), 'encoding_format' => 'float'];

        if (null !== $dimensions) {
            $payload['dimensions'] = $dimensions;
        }

        [$data, $headers] = $this->request($connection, 'POST', 'v1/embeddings', $payload, [], $timeout);

        $vectors = [];

        foreach ((array)($data['data'] ?? []) as $item) {
            $index = (int)($item['index'] ?? \count($vectors));
            $embedding = $item['embedding'] ?? null;

            if (!\is_array($embedding) || [] === $embedding) {
                throw new UnavailableException('bluebot returned an embedding response without vectors.', 502, 'invalid_response');
            }

            $vectors[$index] = array_map('floatval', $embedding);
        }

        ksort($vectors);

        if (\count($vectors) !== \count($input)) {
            throw new UnavailableException(\sprintf('bluebot returned %d vectors for %d texts.', \count($vectors), \count($input)), 502, 'invalid_response');
        }

        return [
            'vectors' => array_values($vectors),
            'tokens' => (int)($data['usage']['total_tokens'] ?? $data['usage']['prompt_tokens'] ?? 0),
            'credits_remaining' => isset($headers['x-credits-remaining'][0]) ? (string)$headers['x-credits-remaining'][0] : null,
            'model' => (string)($data['model'] ?? $model),
        ];
    }

    public function models(BluebotConnection $connection): array
    {
        return $this->get($connection, 'v1/models');
    }

    public function wallet(BluebotConnection $connection, string $type = 'embedding'): array
    {
        return $this->get($connection, 'api/v1/wallets/' . rawurlencode($type));
    }

    public function lots(BluebotConnection $connection, string $type = 'embedding'): array
    {
        return $this->get($connection, 'api/v1/wallets/' . rawurlencode($type) . '/lots');
    }

    public function ledger(BluebotConnection $connection, string $type = 'embedding', array $query = []): array
    {
        return $this->get($connection, 'api/v1/wallets/' . rawurlencode($type) . '/ledger', $query);
    }

    public function usage(BluebotConnection $connection, array $query = []): array
    {
        return $this->get($connection, 'api/v1/usage', $query);
    }

    public function topupPackages(BluebotConnection $connection): array
    {
        return $this->get($connection, 'api/v1/topup-packages');
    }

    public function createTopup(BluebotConnection $connection, string $packageId, string $idempotencyKey): array
    {
        return $this->post($connection, 'api/v1/topups', ['package_id' => $packageId], ['Idempotency-Key' => $idempotencyKey]);
    }

    public function topups(BluebotConnection $connection, array $query = []): array
    {
        return $this->get($connection, 'api/v1/topups', $query);
    }

    public function topup(BluebotConnection $connection, string $id): array
    {
        return $this->get($connection, 'api/v1/topups/' . rawurlencode($id));
    }

    public function invoice(BluebotConnection $connection, string $id): array
    {
        return $this->get($connection, 'api/v1/topups/' . rawurlencode($id) . '/invoice');
    }

    public function notificationSettings(BluebotConnection $connection): array
    {
        return $this->get($connection, 'api/v1/notification-settings');
    }

    public function updateNotificationSettings(BluebotConnection $connection, array $settings): array
    {
        return $this->request($connection, 'PUT', 'api/v1/notification-settings', $settings)[0];
    }

    public function keys(BluebotConnection $connection): array
    {
        return $this->get($connection, 'api/v1/keys');
    }

    public function createKey(BluebotConnection $connection, string $name, array $scopes): array
    {
        return $this->post($connection, 'api/v1/keys', ['name' => $name, 'scopes' => $scopes]);
    }

    public function register(BluebotConnection $connection, array $profile): array
    {
        return $this->post($connection->withApiKey(''), 'api/v1/register', $profile);
    }

    public function verify(BluebotConnection $connection, #[\SensitiveParameter] string $token): array
    {
        return $this->post($connection->withApiKey(''), 'api/v1/register/verify', ['token' => $token]);
    }

    public function resendVerification(BluebotConnection $connection, string $email): array
    {
        return $this->post($connection->withApiKey(''), 'api/v1/register/resend', ['email' => $email]);
    }

    /**
     * Sends a recovery code to the e-mail address of an existing account (answers 202 for any address).
     */
    public function recover(BluebotConnection $connection, string $email): array
    {
        return $this->post($connection->withApiKey(''), 'api/v1/recover', ['email' => $email]);
    }

    /**
     * Exchanges the recovery code for an additional API key of the account; existing keys stay valid.
     */
    public function confirmRecover(BluebotConnection $connection, #[\SensitiveParameter] string $token, string $name = ''): array
    {
        return $this->post($connection->withApiKey(''), 'api/v1/recover/confirm', ['token' => $token] + ('' !== $name ? ['name' => $name] : []));
    }

    private function post(BluebotConnection $connection, string $path, array $body, array $headers = []): array
    {
        return $this->request($connection, 'POST', $path, $body, $headers)[0];
    }

    private function get(BluebotConnection $connection, string $path, array $query = []): array
    {
        $query = array_filter($query, static fn($value): bool => null !== $value && '' !== $value);

        return $this->request($connection, 'GET', $path . ([] !== $query ? '?' . http_build_query($query) : ''))[0];
    }

    private function request(BluebotConnection $connection, string $method, string $path, ?array $body = null, array $headers = [], ?float $timeout = null): array
    {
        $options = [
            'timeout' => $timeout ?? $this->timeout,
            'max_duration' => ($timeout ?? $this->timeout) + 1.0,
            'verify_peer' => $this->verifyTls,
            'verify_host' => $this->verifyTls,
            'headers' => ['Accept' => 'application/json'] + $headers,
        ];

        if ($connection->hasApiKey()) {
            $options['auth_bearer'] = $connection->getApiKey();
        }

        if (null !== $body) {
            $options['body'] = json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
            $options['headers']['Content-Type'] = 'application/json';
        }

        try {
            $response = $this->client->request($method, $connection->url . '/' . $path, $options);
            $status = $response->getStatusCode();
            $content = $response->getContent(false);
            $responseHeaders = $response->getHeaders(false);
        } catch (TransportExceptionInterface $e) {
            $this->logger?->warning('bluebot AI Cloud not reachable ({url}): {message}', ['url' => $connection->url, 'message' => $e->getMessage()]);

            throw new UnavailableException('bluebot AI Cloud is not reachable: ' . $e->getMessage(), 0, 'unreachable', [], $e);
        }

        $data = '' === $content ? [] : json_decode($content, true);

        if (!\is_array($data)) {
            throw new UnavailableException(\sprintf('bluebot AI Cloud returned an invalid response (HTTP %d).', $status), $status, 'invalid_response');
        }

        if ($status >= 200 && $status < 300) {
            return [$data, $responseHeaders];
        }

        throw $this->createException($status, $data, (int)($responseHeaders['retry-after'][0] ?? 0));
    }

    private function createException(int $status, array $data, int $retryAfter): BluebotException
    {
        if (\is_array($data['error'] ?? null)) {
            $code = (string)($data['error']['code'] ?? $data['error']['type'] ?? 'http_' . $status);
            $message = (string)($data['error']['message'] ?? 'HTTP ' . $status);
            $details = $data['error'];
        } else {
            $code = (string)($data['code'] ?? 'http_' . $status);
            $message = trim((string)($data['detail'] ?? '') ?: (string)($data['title'] ?? '')) ?: 'HTTP ' . $status;
            $details = $data;
        }

        $message = 'bluebot: ' . $message;

        return match (true) {
            402 === $status => new InsufficientCreditException($message, $status, $code, $details),
            429 === $status => new RateLimitException($message, $retryAfter, $code, $details),
            401 === $status, 403 === $status => new AuthenticationException($message, $status, $code, $details),
            $status >= 500, 408 === $status => new UnavailableException($message, $status, $code, $details),
            default => new BluebotException($message, $status, $code, $details),
        };
    }
}
