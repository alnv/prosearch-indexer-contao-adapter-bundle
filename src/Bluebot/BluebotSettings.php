<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot;

use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Alnv\ProSearchIndexerContaoAdapterBundle\Security\SecretBox;
use Psr\Log\LoggerInterface;

class BluebotSettings
{
    private array $reported = [];

    public function __construct(
        private readonly LicenseProvider  $licenseProvider,
        private readonly SecretBox        $secretBox,
        private readonly string           $apiUrl = 'https://cloud.bluebot-it.com',
        private readonly string           $termsUrl = '',
        private readonly string           $privacyUrl = '',
        private readonly ?LoggerInterface $logger = null,
    )
    {
    }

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

    public function getIndexingKey(): string
    {
        return $this->decrypt('bluebotApiKey');
    }

    public function getSearchKey(): string
    {
        return $this->decrypt('bluebotSearchApiKey');
    }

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

    public function hasSeparateSearchKey(): bool
    {
        $searchKey = $this->getSearchKey();

        return '' !== $searchKey && $searchKey !== $this->getIndexingKey();
    }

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