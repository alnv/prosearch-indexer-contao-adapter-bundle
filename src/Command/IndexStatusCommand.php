<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Command;

use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingCache;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\IndexVectorInspector;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\Queue\IndexQueue;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\SyncStatus;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\EngineCapabilities;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Alnv\ProSearchIndexerContaoAdapterBundle\Search\IndexNameResolver;
use Contao\CoreBundle\Framework\ContaoFramework;
use Doctrine\DBAL\Connection;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'prosearch:index:status', description: 'Shows the transfer queue, the detected search engine and failed documents.')]
class IndexStatusCommand extends Command
{
    public function __construct(
        private readonly ContaoFramework       $framework,
        private readonly IndexQueue            $queue,
        private readonly EngineCapabilities    $engine,
        private readonly Connection            $connection,
        private readonly ?EmbeddingSettings    $embeddingSettings = null,
        private readonly ?EmbeddingCache       $embeddingCache = null,
        private readonly ?IndexVectorInspector $vectorInspector = null,
        private readonly ?IndexNameResolver    $indexNames = null,
        private readonly ?LicenseProvider      $licenseProvider = null,
        private readonly ?IndicesRepository    $repository = null,
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('errors', null, InputOption::VALUE_REQUIRED, 'Number of failed/postponed documents to list', '20');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $this->framework->initialize();

        $engine = $this->engine->get();
        $stats = $this->queue->statistics();

        $io->definitionList(
            ['Search engine' => $engine->describe()],
            ['Chunks transferred' => $engine->supportsChunks ? 'yes (nested)' : 'no'],
            ['Detected at' => $engine->checkedAt > 0 ? date('Y-m-d H:i:s', $engine->checkedAt) : '-'],
            ['Documents done' => $stats['done']],
            ['Pending (due now)' => \sprintf('%d (%d)', $stats['pending'], $stats['due'])],
            ['Marked for deletion' => $stats['delete']],
            ['Being transferred' => $stats['processing']],
            ['Failed' => $stats['failed']],
            ['Chunks stored' => $stats['chunks']],
        );

        $this->embeddingStatus($io, $engine->supportsVectors, $engine->supportsHybrid);

        $rows = $this->connection->fetchAllAssociative(
            "SELECT id, state, sync_status, sync_attempts, sync_next_at, url, sync_error FROM " . IndicesRepository::TABLE . " WHERE sync_error<>'' AND sync_status<>? ORDER BY sync_status, id LIMIT " . max(1, (int)$input->getOption('errors')),
            [SyncStatus::DONE],
        );

        if ([] !== $rows) {
            $io->table(['ID', 'State', 'Sync', 'Attempts', 'Next try', 'URL', 'Error'], array_map(static fn(array $row): array => [
                $row['id'], $row['state'], $row['sync_status'], $row['sync_attempts'],
                (int)$row['sync_next_at'] > 0 ? date('d.m. H:i', (int)$row['sync_next_at']) : '-',
                mb_strimwidth((string)$row['url'], 0, 60, '…'), mb_strimwidth((string)$row['sync_error'], 0, 80, '…'),
            ], $rows));
        }

        return Command::SUCCESS;
    }

    private function embeddingStatus(SymfonyStyle $io, bool $vectors, bool $hybrid): void
    {
        if (null === $this->embeddingSettings) {
            return;
        }

        $settings = $this->embeddingSettings;
        $io->section('Embeddings / hybrid search');

        if (!$settings->isEnabled()) {
            $io->text('Disabled (BM25 only). Enable them in the back end ("Zugangsdaten").');

            return;
        }

        $state = match ($settings->getBlockedReason()) {
            EmbeddingSettings::BLOCKED_CREDIT => 'paused: no credit (' . $settings->getBlockedMessage() . ')',
            EmbeddingSettings::BLOCKED_AUTH => 'paused: API key rejected (' . $settings->getBlockedMessage() . ')',
            default => $settings->canSearch() ? 'active' : 'indexing only (no separate search key)',
        };

        $rows = [
            ['State' => $state],
            ['Model' => $settings->getModel() . ' (' . $settings->getDimensions() . ' dimensions)'],
            ['Vector search (engine)' => $vectors ? ($hybrid ? 'yes, hybrid query available' : 'k-NN yes, hybrid query no (update the proxy)') : 'no'],
            ['Hybrid weight (vector)' => $settings->getVectorWeight()],
        ];

        try {
            $cache = $this->embeddingCache?->statistics($settings->getModel(), $settings->getDimensions());

            if (null !== $cache) {
                $rows[] = ['Chunk texts with vector' => \sprintf('%d of %d (%d tokens without vector)', $cache['embedded'], $cache['embedded'] + $cache['missing'], $cache['missing_tokens'])];
                $rows[] = ['Cached vectors' => \sprintf('%d (%d billed tokens)', $cache['cached'], $cache['cached_tokens'])];
            }

            if (null !== $this->repository) {
                $rows[] = ['Documents with pending embeddings' => $this->repository->countPendingEmbeddings()];
            }
        } catch (\Throwable) {
            $rows[] = ['Cache' => 'database update pending ("contao:migrate")'];
        }

        $io->definitionList(...$rows);

        if (null === $this->vectorInspector || null === $this->indexNames || null === $this->licenseProvider) {
            return;
        }

        $table = [];
        $seen = [];

        foreach ($this->connection->fetchFirstColumn("SELECT id FROM tl_page WHERE type='root'") as $root) {
            $index = $this->indexNames->getIndexName((int)$root);

            if (isset($seen[$index])) {
                continue;
            }

            $seen[$index] = true;
            $this->vectorInspector->forget($index);
            $inspection = $this->vectorInspector->inspect($this->licenseProvider->getLicenseIdentifier(), $index);
            $table[] = [$index, match ($inspection['state']) {
                IndexVectorInspector::STATE_READY => 'yes (' . $inspection['dimensions'] . ')',
                IndexVectorInspector::STATE_MISSING => 'no: added with the next transfer if the index was created with k-NN (ProSearch 4), otherwise run "prosearch:index:rebuild"',
                IndexVectorInspector::STATE_MISMATCH => 'REBUILD NEEDED: run "prosearch:index:rebuild"',
                IndexVectorInspector::STATE_NO_INDEX => 'index does not exist yet',
                default => 'unknown: ' . $inspection['message'],
            }];
        }

        if ([] !== $table) {
            $io->table(['Index', 'Vector field'], $table);
        }
    }
}