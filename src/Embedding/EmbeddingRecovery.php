<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Embedding;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\AuthenticationException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\InsufficientCreditException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\WalletService;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Log\LoggerInterface;

/**
 * Catches up embeddings of documents that were transferred without vectors ("pending"):
 *
 *  - paused for lack of credit: checks the wallet (at most every 15 minutes) and resumes after a top-up
 *  - otherwise: queues pending documents again; the queue embeds the missing chunks (cached chunks
 *    are not paid again) and transfers the documents with vectors
 *
 * Runs before every minutely queue run and right after a completed top-up (back end module).
 * {@see catchUpAll()} also queues documents transferred before the API keys existed (after saving the
 * credentials or connecting an account).
 */
class EmbeddingRecovery
{
    private const int INTERVAL = 900;
    private const int BATCH = 500;
    private const string CACHE_KEY = 'prosearch_embedding_recovery';

    public function __construct(
        private readonly EmbeddingSettings $settings,
        private readonly BluebotSettings   $bluebot,
        private readonly WalletService      $wallet,
        private readonly EmbeddingBlocker  $blocker,
        private readonly IndicesRepository $repository,
        private readonly ?EmbeddingService $embedding = null,
        private readonly ?CacheItemPoolInterface $cache = null,
        private readonly ?LoggerInterface  $logger = null,
    )
    {
    }

    /**
     * @return array{checked: bool, resumed: bool, requeued: int, message: string}
     */
    public function run(bool $force = false): array
    {
        $result = ['checked' => false, 'resumed' => false, 'requeued' => 0, 'message' => ''];

        if (!$this->settings->isConfigured()) {
            return $result;
        }

        if (!$force && !$this->due()) {
            return $result;
        }

        $result['checked'] = true;
        $blocked = $this->settings->getBlockedReason();

        if (EmbeddingSettings::BLOCKED_AUTH === $blocked) {
            $result['message'] = 'Embeddings are paused until the bluebot credentials are corrected.';

            return $result;
        }

        if (EmbeddingSettings::BLOCKED_CREDIT === $blocked) {
            if (!$this->hasCredit()) {
                $result['message'] = 'No embedding credit available.';

                return $result;
            }

            $this->blocker->clear();
            $result['resumed'] = true;
        }

        try {
            $ids = $this->repository->findPendingEmbeddings(self::BATCH);
        } catch (\Throwable $e) {
            // database update pending
            $result['message'] = $e->getMessage();

            return $result;
        }

        if ([] !== $ids) {
            $result['requeued'] = $this->repository->requeue($ids);
            $this->logger?->info(\sprintf('ProSearch: %d documents queued again to catch up their embeddings.', $result['requeued']));
        }

        return $result;
    }

    /**
     * Queues every transferred document whose vectors are missing in the search index (pending or
     * transferred without API key): the queue embeds the missing chunks (cached ones are free) and transfers
     * the documents with vectors. Called after the API keys were stored or changed.
     *
     * @return int queued documents
     */
    public function catchUpAll(): int
    {
        if (!$this->settings->isConfigured() || EmbeddingSettings::BLOCKED_AUTH === $this->settings->getBlockedReason()) {
            return 0;
        }

        $queued = 0;

        try {
            // requeue() sets the documents to "pending", so the next query returns the following ones
            while ([] !== ($ids = $this->repository->findDocumentsWithoutVectors(self::BATCH))) {
                $count = $this->repository->requeue($ids);
                $queued += $count;

                if (0 === $count) {
                    break;
                }
            }
        } catch (\Throwable $e) {
            // database update pending
            $this->logger?->notice('ProSearch: embeddings could not be caught up: ' . $e->getMessage());

            return $queued;
        }

        if ($queued > 0) {
            $this->logger?->info(\sprintf('ProSearch: %d documents queued again to transfer them with vectors.', $queued));
        }

        return $queued;
    }

    /**
     * Available credit in the shared wallet (needs scope billing:read; without it a minimal
     * embedding request decides, it costs a fraction of a micro cent).
     */
    private function hasCredit(): bool
    {
        try {
            $wallet = $this->wallet->balance($this->bluebot->indexingConnection(), true);

            return !($wallet['blocked'] ?? false) && (int)($wallet['available_micro'] ?? 0) > 0;
        } catch (AuthenticationException $e) {
            if (null === $e->getMissingScope() || null === $this->embedding) {
                $this->blocker->block(EmbeddingSettings::BLOCKED_AUTH, $e->getMessage());

                return false;
            }
        } catch (BluebotException $e) {
            $this->logger?->notice('ProSearch: the bluebot wallet could not be checked: ' . $e->getMessage());

            return false;
        }

        try {
            $this->embedding->embedDocuments(['ok']);

            return true;
        } catch (InsufficientCreditException) {
            return false;
        } catch (BluebotException $e) {
            $this->logger?->notice('ProSearch: the bluebot credit could not be checked: ' . $e->getMessage());

            return false;
        }
    }

    private function due(): bool
    {
        if (null === $this->cache) {
            return true;
        }

        $item = $this->cache->getItem(self::CACHE_KEY);

        if ($item->isHit()) {
            return false;
        }

        $item->set(time());
        $item->expiresAfter(self::INTERVAL);
        $this->cache->save($item);

        return true;
    }
}
