<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot;

final class BluebotConnection
{
    public readonly string $url;

    public function __construct(string $url, #[\SensitiveParameter] private readonly string $apiKey = '')
    {
        $this->url = self::normalizeUrl($url);
    }

    public function getApiKey(): string
    {
        return $this->apiKey;
    }

    public function hasApiKey(): bool
    {
        return '' !== $this->apiKey;
    }

    public function withApiKey(#[\SensitiveParameter] string $apiKey): self
    {
        return new self($this->url, $apiKey);
    }

    public static function normalizeUrl(string $url): string
    {
        $url = rtrim(trim($url), '/');
        $url = (string)preg_replace('~/(v1|api/v1)$~i', '', $url);

        if (!filter_var($url, FILTER_VALIDATE_URL) || !\in_array(strtolower((string)parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            throw new \InvalidArgumentException('The bluebot URL must be an absolute http(s) URL, e.g. https://ai-cloud.bluebot-it.com');
        }

        if (null !== parse_url($url, PHP_URL_USER) || null !== parse_url($url, PHP_URL_QUERY) || null !== parse_url($url, PHP_URL_FRAGMENT)) {
            throw new \InvalidArgumentException('The bluebot URL must not contain credentials, a query string or a fragment.');
        }

        return $url;
    }

    public static function isInsecure(string $url): bool
    {
        $host = strtolower((string)parse_url($url, PHP_URL_HOST));

        return 'http' === strtolower((string)parse_url($url, PHP_URL_SCHEME)) && !\in_array($host, ['localhost', '127.0.0.1', '::1', '[::1]'], true);
    }

    public function __debugInfo(): array
    {
        return ['url' => $this->url, 'apiKey' => '' !== $this->apiKey ? '***' : ''];
    }

    public function __serialize(): array
    {
        throw new \LogicException('A bluebot connection must not be serialized.');
    }
}
