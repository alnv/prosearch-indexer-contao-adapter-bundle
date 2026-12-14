<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Cron;

use Alnv\ProSearchIndexerContaoAdapterBundle\Adapter\Adapter;
use Alnv\ProSearchIndexerContaoAdapterBundle\Adapter\Options;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;
use Alnv\ProSearchIndexerContaoAdapterBundle\Models\IndicesModel;
use Contao\CoreBundle\Exception\CronExecutionSkippedException;
use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\StringUtil;
use Doctrine\DBAL\Connection;
use Psr\Log\LoggerInterface;
use Symfony\Component\Lock\LockFactory;
use Symfony\Component\Lock\Store\FlockStore;

final class IndexMaintenance
{
    public function __construct(
        private ContaoFramework $framework,
        private Connection $connection,
        private LoggerInterface $logger,
        private string $lockDirectory,
    ) {
    }

    public function run(string $scope, bool $enabled, string $state): void
    {
        if (!$enabled || PHP_SAPI !== 'cli' || ($scope !== '' && $scope !== 'cli')) {
            $this->skip();

            return;
        }

        $lock = (new LockFactory(new FlockStore($this->lockDirectory)))->createLock('prosearch-index-maintenance');
        if (!$lock->acquire()) {
            $this->skip();

            return;
        }

        try {
            $this->framework->initialize();
            $this->process($state === States::DELETE);
        } finally {
            $lock->release();
        }
    }

    private function skip(): void
    {
        if (class_exists(CronExecutionSkippedException::class)) {
            throw new CronExecutionSkippedException();
        }
    }

    private function process(bool $delete): void
    {
        $state = $delete ? States::DELETE : States::ACTIVE;
        $sql = 'SELECT id FROM tl_indices WHERE state = ?';
        $params = [$state];
        // Keep the PDF refresh window from the regular indexing path.
        if (!$delete) {
            $sql .= " AND (COALESCE(last_indexed, 0) = 0 OR (last_indexed < tstamp AND (doc_type <> 'file' OR last_indexed <= ?)))";
            $params[] = time() - 3 * 3600;
        }

        // Vary the selection so a permanently failing row cannot block the queue.
        $ids = $this->connection->fetchFirstColumn($sql . ' ORDER BY RAND() LIMIT 50', $params);
        $deadline = hrtime(true) + 35_000_000_000;
        $attempts = $failures = 0;
        foreach ($ids as $id) {
            if ($attempts >= ($delete ? 50 : 5) || hrtime(true) >= $deadline) {
                break;
            }

            $record = IndicesModel::findByPk($id);
            if (!$record || $record->state !== $state || (!$delete && in_array('preventIndex', StringUtil::deserialize($record->settings, true), true))) {
                continue;
            }

            ++$attempts;
            try {
                $adapter = (new Adapter())->getInstance((new Options())->getOptions());
                if ($delete ? $adapter->deleteIndex($id, true) : $adapter->indexDocuments($id)) {
                    continue;
                }
                $reason = 'not acknowledged';
            } catch (\Exception $exception) {
                // Exception messages from HTTP clients can include credentials.
                $reason = $exception::class;
            }

            ++$failures;
            $this->logger->warning('ProSearch {operation} failed for document {id} ({reason}); kept pending.', [
                'operation' => $delete ? 'delete' : 'sync', 'id' => $id, 'reason' => $reason,
            ]);
        }

        if ($failures > 0) {
            throw new \RuntimeException(sprintf('ProSearch %s: %d of %d document operations failed.', $delete ? 'delete' : 'sync', $failures, $attempts));
        }
    }
}