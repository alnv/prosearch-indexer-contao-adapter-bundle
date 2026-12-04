<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot;

use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Alnv\ProSearchIndexerContaoAdapterBundle\Security\SecretBox;
use Psr\Log\LoggerInterface;

/**
 * Access to bluebot AI Cloud (the cloud/proxy for chat AI and embeddings): API URL and the encrypted API keys
 * from the back end "Zugangsdaten" (tl_search_credentials) over the bundle configuration, plus the legal URLs
 * shown at the registration.
 *
 * Keys of the same account: the indexing key (indexing, billing, key management), a separate search key, so
 * that a running indexing never uses up the rate limit of the front end search, and an optional chat key
 * (scope inference:text) for the AI answers of the search.
 */
class BluebotSettings
{
    /**
     * @var array<string, true> fields whose decryption error was logged
     */
    private array $reported = [];

    public function __construct(
        private readonly LicenseProvider  $licenseProvider,
        private readonly SecretBox        $secretBox,
        private readonly string           $apiUrl = 'https://ai-cloud.bluebot-it.com',
        private readonly string           $termsUrl = '',
        private readonly string           $privacyUrl = '',
        private readonly ?LoggerInterface $logger = null,
    )
    {
    }

    /**
     * URL entered in the back end, otherwise the configured default.
     */
    public function getApiUrl(): string
    {
        $url = trim((string)($this->credentials()['bluebotUrl'] ?? ''));

        try {
            return BluebotConnection::normalizeUrl('' !== $url ? $url : $this->apiUrl);
        } catch (\InvalidArgumentException) {
            return BluebotConnection::normalizeUrl($this->apiUrl);
        }
    }

    public function getConfiguredApiUrl(): string
    {
        return $this->apiUrl;
    }

    /**
     * Key for indexing and billing (scopes inference:embedding, billing:read, optionally billing:write, keys:manage).
     */
    public function getIndexingKey(): string
    {
        return $this->decrypt('bluebotApiKey');
    }

    /**
     * Key for the front end search (scope inference:embedding).
     */
    public function getSearchKey(): string
    {
        return $this->decrypt('bluebotSearchApiKey');
    }

    /**
     * Key for the AI answers of the front end search (scope inference:text).
     */
    public function getChatKey(): string
    {
        return $this->decrypt('bluebotChatApiKey');
    }

    public function hasChatKey(): bool
    {
        return '' !== $this->getChatKey();
    }

    public function hasIndexingKey(): bool
    {
        return '' !== $this->getIndexingKey();
    }

    /**
     * An own search key exists and differs from the indexing key.
     */
    public function hasSeparateSearchKey(): bool
    {
        $searchKey = $this->getSearchKey();

        return '' !== $searchKey && $searchKey !== $this->getIndexingKey();
    }

    /**
     * A key is stored but can not be decrypted (secret changed).
     */
    public function hasUnreadableKey(): bool
    {
        foreach (['bluebotApiKey', 'bluebotSearchApiKey', 'bluebotChatApiKey'] as $field) {
            $stored = (string)($this->credentials()[$field] ?? '');

            if ('' !== $stored && null === $this->secretBox->decrypt($stored)) {
                return true;
            }
        }

        return false;
    }

    public function getIndexingKeyId(): string
    {
        return (string)($this->credentials()['bluebotApiKeyId'] ?? '');
    }

    public function getSearchKeyId(): string
    {
        return (string)($this->credentials()['bluebotSearchApiKeyId'] ?? '');
    }

    public function getChatKeyId(): string
    {
        return (string)($this->credentials()['bluebotChatApiKeyId'] ?? '');
    }

    public function indexingConnection(): BluebotConnection
    {
        return new BluebotConnection($this->getApiUrl(), $this->getIndexingKey());
    }

    public function searchConnection(): BluebotConnection
    {
        return new BluebotConnection($this->getApiUrl(), $this->getSearchKey());
    }

    public function chatConnection(): BluebotConnection
    {
        return new BluebotConnection($this->getApiUrl(), $this->getChatKey());
    }

    /**
     * Without API key: registration, verification and account recovery.
     */
    public function anonymousConnection(): BluebotConnection
    {
        return new BluebotConnection($this->getApiUrl());
    }

    public function getTermsUrl(): string
    {
        return $this->termsUrl;
    }

    public function getPrivacyUrl(): string
    {
        return $this->privacyUrl;
    }

    private function decrypt(string $field): string
    {
        $stored = trim((string)($this->credentials()[$field] ?? ''));

        if ('' === $stored) {
            return '';
        }

        $plain = $this->secretBox->decrypt($stored);

        if (null === $plain) {
            if (isset($this->reported[$field])) {
                return '';
            }

            $this->reported[$field] = true;
            $this->logger?->error(\sprintf('ProSearch: the bluebot API key (%s) can not be decrypted (PROSEARCH_SECRET_KEY or kernel.secret changed?). Enter it again in "Zugangsdaten".', $field));

            return '';
        }

        return $plain;
    }

    /**
     * @return array<string, mixed>
     */
    private function credentials(): array
    {
        try {
            $credentials = $this->licenseProvider->getCredentials();
        } catch (\Throwable) {
            return [];
        }

        return \is_array($credentials) ? $credentials : [];
    }
}
