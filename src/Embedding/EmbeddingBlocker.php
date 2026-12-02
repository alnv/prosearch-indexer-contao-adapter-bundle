<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Embedding;

use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Doctrine\DBAL\Connection;
use Psr\Log\LoggerInterface;

/**
 * Persists why embeddings are paused (tl_search_credentials.embeddingsBlocked):
 *
 *  - "credit" (HTTP 402): documents are transferred without vectors and marked "pending"; the cron
 *    job checks the wallet and catches up after a top-up ({@see EmbeddingRecovery})
 *  - "auth" (HTTP 401/403): embeddings stay off until the credentials are saved again
 *
 * The system log gets one entry per change, not per batch.
 */
class EmbeddingBlocker
{
    public function __construct(
        private readonly Connection        $connection,
        private readonly LicenseProvider   $licenseProvider,
        private readonly EmbeddingSettings $settings,
        private readonly ?LoggerInterface  $logger = null,
    )
    {
    }

    public function block(string $reason, string $message): void
    {
        if ($reason === $this->settings->getBlockedReason()) {
            return;
        }

        if (!$this->persist(['embeddingsBlocked' => $reason, 'embeddingsBlockedAt' => time(), 'embeddingsBlockedMessage' => mb_substr($message, 0, 255)])) {
            return;
        }

        if (EmbeddingSettings::BLOCKED_CREDIT === $reason) {
            $this->logger?->warning('ProSearch: the bluebot embedding credit is used up. Documents are indexed without vectors (BM25 only) and get their embeddings automatically after a top-up (back end module "Embeddings"). ' . $message);
        } else {
            $this->logger?->error('ProSearch: bluebot rejected the API key, embeddings are paused until the credentials are corrected ("Zugangsdaten"). ' . $message);
        }
    }

    public function clear(): void
    {
        if ('' === $this->settings->getBlockedReason()) {
            return;
        }

        if ($this->persist(['embeddingsBlocked' => '', 'embeddingsBlockedAt' => 0, 'embeddingsBlockedMessage' => ''])) {
            $this->logger?->info('ProSearch: embeddings are active again.');
        }
    }

    private function persist(array $data): bool
    {
        $credentials = $this->licenseProvider->getCredentials();

        if (!\is_array($credentials) || !isset($credentials['id'])) {
            return false;
        }

        try {
            $this->connection->update('tl_search_credentials', $data, ['id' => (int)$credentials['id']]);
        } catch (\Throwable $e) {
            $this->logger?->notice('ProSearch: the embedding state could not be stored: ' . $e->getMessage());

            return false;
        } finally {
            $this->licenseProvider->reset();
        }

        return true;
    }
}
