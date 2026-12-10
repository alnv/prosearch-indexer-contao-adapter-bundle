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

    /**
     * OpenAI-compatible chat completion (scope inference:text), complete response.
     *
     * @param array<string, mixed> $payload model, messages, max_tokens …
     *
     * @return array{content: string, tool_calls: list<array<string, mixed>>, finish_reason: string, usage: array{prompt_tokens: int, completion_tokens: int, total_tokens: int}, credits_remaining: string|null, model: string}
     */
    public function chatCompletions(BluebotConnection $connection, array $payload, ?float $timeout = null): array
    {
        $payload['stream'] = false;
        unset($payload['stream_options']);

        [$data, $headers] = $this->request($connection, 'POST', 'v1/chat/completions', $payload, [], $timeout);
        $choice = (array)($data['choices'][0] ?? []);

        if (!\is_array($choice['message'] ?? null)) {
            throw new UnavailableException('bluebot returned a chat response without message.', 502, 'invalid_response');
        }

        return [
            'content' => (string)($choice['message']['content'] ?? ''),
            // function calling: [{id, type: "function", function: {name, arguments (JSON string)}}]
            'tool_calls' => array_values(array_filter((array)($choice['message']['tool_calls'] ?? []), 'is_array')),
            'finish_reason' => (string)($choice['finish_reason'] ?? ''),
            'usage' => self::tokenUsage($data['usage'] ?? null),
            'credits_remaining' => isset($headers['x-credits-remaining'][0]) ? (string)$headers['x-credits-remaining'][0] : null,
            'model' => (string)($data['model'] ?? $payload['model'] ?? ''),
        ];
    }

    /**
     * Streamed chat completion (server-sent events): $onDelta receives every text fragment of the answer
     * as soon as it arrives (reasoning fragments of reasoning models are skipped). Errors before the first
     * byte throw the same exceptions as chatCompletions(), a broken stream throws UnavailableException.
     *
     * @param array<string, mixed>   $payload
     * @param callable(string): void $onDelta
     *
     * @return array{content: string, finish_reason: string, usage: array{prompt_tokens: int, completion_tokens: int, total_tokens: int}, credits_remaining: string|null, model: string}
     */
    public function streamChatCompletions(BluebotConnection $connection, array $payload, callable $onDelta, ?float $timeout = null): array
    {
        $payload['stream'] = true;
        $payload['stream_options'] = ['include_usage' => true];
        $timeout ??= $this->timeout;

        $options = [
            'timeout' => $timeout,
            'max_duration' => $timeout + 1.0,
            'verify_peer' => $this->verifyTls,
            'verify_host' => $this->verifyTls,
            'buffer' => false,
            'headers' => ['Accept' => 'text/event-stream', 'Content-Type' => 'application/json'],
            'body' => json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE),
        ];

        if ($connection->hasApiKey()) {
            $options['auth_bearer'] = $connection->getApiKey();
        }

        $result = ['content' => '', 'finish_reason' => '', 'usage' => self::tokenUsage(null), 'credits_remaining' => null, 'model' => (string)($payload['model'] ?? '')];

        try {
            $response = $this->client->request('POST', $connection->url . '/v1/chat/completions', $options);
            $status = $response->getStatusCode();
            $headers = $response->getHeaders(false);

            if ($status < 200 || $status >= 300) {
                $data = json_decode($response->getContent(false), true);

                throw $this->createException($status, \is_array($data) ? $data : [], (int)($headers['retry-after'][0] ?? 0));
            }

            $result['credits_remaining'] = isset($headers['x-credits-remaining'][0]) ? (string)$headers['x-credits-remaining'][0] : null;
            $buffer = '';
            $done = false;

            foreach ($this->client->stream($response, $timeout) as $chunk) {
                if ($chunk->isTimeout()) {
                    $response->cancel();

                    throw new UnavailableException('bluebot: the chat answer timed out.', 504, 'timeout');
                }

                $buffer .= $chunk->getContent();

                while (preg_match('/\r?\n\r?\n/', $buffer, $match, PREG_OFFSET_CAPTURE)) {
                    $event = substr($buffer, 0, $match[0][1]);
                    $buffer = substr($buffer, $match[0][1] + \strlen($match[0][0]));

                    if ($done = $this->readEvent($event, $result, $onDelta)) {
                        break 2;
                    }
                }
            }

            if (!$done && '' !== trim($buffer)) {
                $this->readEvent($buffer, $result, $onDelta);
            }
        } catch (TransportExceptionInterface $e) {
            $this->logger?->warning('bluebot chat stream failed ({url}): {message}', ['url' => $connection->url, 'message' => $e->getMessage()]);

            throw new UnavailableException('bluebot AI Cloud is not reachable: ' . $e->getMessage(), 0, 'unreachable', [], $e);
        }

        return $result;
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

    /**
     * @param array<string, mixed> $result
     *
     * @return bool the stream ended ([DONE])
     */
    private function readEvent(string $event, array &$result, callable $onDelta): bool
    {
        $data = '';

        foreach (preg_split('/\r?\n/', $event) ?: [] as $line) {
            if (str_starts_with($line, 'data:')) {
                $data .= ltrim(substr($line, 5), ' ');
            }
        }

        if ('' === $data) {
            return false;
        }

        if ('[DONE]' === trim($data)) {
            return true;
        }

        $json = json_decode($data, true);

        if (!\is_array($json)) {
            return false;
        }

        if (\is_array($json['error'] ?? null)) {
            throw $this->createException((int)($json['error']['status'] ?? 502) ?: 502, $json, 0);
        }

        if (\is_array($json['usage'] ?? null)) {
            $result['usage'] = self::tokenUsage($json['usage']);
        }

        if (isset($json['model']) && \is_string($json['model'])) {
            $result['model'] = $json['model'];
        }

        $choice = (array)($json['choices'][0] ?? []);
        $text = $choice['delta']['content'] ?? null;

        if (\is_string($text) && '' !== $text) {
            $result['content'] .= $text;
            $onDelta($text);
        }

        if (\is_string($choice['finish_reason'] ?? null)) {
            $result['finish_reason'] = $choice['finish_reason'];
        }

        return false;
    }

    /**
     * @return array{prompt_tokens: int, completion_tokens: int, total_tokens: int}
     */
    private static function tokenUsage(mixed $usage): array
    {
        $usage = \is_array($usage) ? $usage : [];
        $prompt = (int)($usage['prompt_tokens'] ?? 0);
        $completion = (int)($usage['completion_tokens'] ?? 0);

        return ['prompt_tokens' => $prompt, 'completion_tokens' => $completion, 'total_tokens' => (int)($usage['total_tokens'] ?? $prompt + $completion)];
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
