<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Command;

use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingService;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingCache;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingPricing;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\InsufficientCreditException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\PackageRecommender;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\Queue\IndexSynchronizer;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\EngineCapabilities;
use Contao\CoreBundle\Framework\ContaoFramework;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\ParameterType;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Computes missing embeddings of existing chunks (e.g. after enabling embeddings) and queues the
 * affected documents, so the queue transfers them with vectors. Cached vectors are never paid again.
 */
#[AsCommand(name: 'prosearch:embeddings:backfill', description: 'Computes missing embeddings of existing chunks and queues the documents for the transfer with vectors.')]
class EmbeddingBackfillCommand extends Command
{
    private const int PAGE = 100;

    public function __construct(
        private readonly ContaoFramework    $framework,
        private readonly Connection         $connection,
        private readonly EmbeddingSettings  $settings,
        private readonly EmbeddingCache     $cache,
        private readonly EmbeddingService $embeddingService,
        private readonly EmbeddingPricing   $pricing,
        private readonly IndicesRepository  $repository,
        private readonly EngineCapabilities $engine,
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('root', null, InputOption::VALUE_REQUIRED, 'Only documents of this root page (ID)')
            ->addOption('dry-run', null, InputOption::VALUE_NONE, 'Only show the estimated tokens and costs')
            ->addOption('limit', null, InputOption::VALUE_REQUIRED, 'At most n documents');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $this->framework->initialize();

        $root = null !== $input->getOption('root') ? (int)$input->getOption('root') : null;
        $limit = null !== $input->getOption('limit') ? max(1, (int)$input->getOption('limit')) : null;
        $model = $this->settings->getModel();
        $dimensions = $this->settings->getDimensions();
        $documents = $this->documents($root, $limit);

        // distinct chunk texts of these documents without cached vector
        $missing = $this->missingChunks(array_keys($documents), $model, $dimensions);
        $estimated = array_sum(array_column($missing, 'token_count'));
        $ratio = $this->cache->statistics($model, $dimensions)['token_ratio'] ?? null;
        $factor = $ratio ?? PackageRecommender::DEFAULT_TOKEN_FACTOR;
        $billable = (int)ceil($estimated * $factor);
        $cost = $this->pricing->costOf($billable);
        $requeue = array_keys(array_filter($documents, static fn(string $status): bool => IndexSynchronizer::EMBEDDING_DONE !== $status));

        $io->definitionList(
            ['Model' => $model . ' (' . $dimensions . ' dimensions)'],
            ['Documents' => \count($documents)],
            ['Chunk texts without vector' => \count($missing)],
            ['Estimated tokens' => \sprintf('%s (built-in tokenizer %s × %s%s)', number_format($billable, 0, ',', '.'), number_format($estimated, 0, ',', '.'), $factor, null === $ratio ? ', default factor' : ', measured')],
            ['Estimated cost (net)' => null === $cost ? 'unknown (price not available)' : number_format($cost, 4, ',', '.') . ' ' . $this->pricing->getCurrency()],
            ['Documents to transfer again' => \count($requeue)],
        );

        if ($input->getOption('dry-run')) {
            $io->note('Dry run: nothing was sent to bluebot.');

            return Command::SUCCESS;
        }

        if (!$this->settings->isConfigured()) {
            $io->error('Embeddings are not enabled or no bluebot API key for the indexing is stored ("Zugangsdaten").');

            return Command::FAILURE;
        }

        if (!$this->engine->get()->supportsVectors) {
            $io->error('The search engine behind the proxy does not support vectors (OpenSearch 3 with k-NN plugin required).');

            return Command::FAILURE;
        }

        $tokens = 0;
        $requested = 0;
        $progress = $io->createProgressBar(\count($missing));

        foreach (array_chunk($missing, self::PAGE) as $batch) {
            $result = $this->embeddingService->embedChunks($batch);
            $tokens += $result->tokens;
            $requested += $result->requested;
            $progress->advance(\count($batch));

            if (null !== $result->error) {
                $progress->finish();
                $io->newLine(2);
                $io->error($result->error->getMessage() . ($result->error instanceof InsufficientCreditException ? ' Buy credit in the back end module "Embeddings" and run the command again; computed vectors are kept.' : ''));
                $this->summary($io, $requested, $tokens);

                return Command::FAILURE;
            }
        }

        $progress->finish();
        $io->newLine(2);

        $queued = 0;

        foreach (array_chunk($requeue, 500) as $ids) {
            $queued += $this->repository->requeue($ids);
        }

        $this->summary($io, $requested, $tokens);
        $io->success(\sprintf('%d documents queued: the cron job (or "prosearch:index:sync") transfers them with vectors.', $queued));

        return Command::SUCCESS;
    }

    private function summary(SymfonyStyle $io, int $requested, int $tokens): void
    {
        $cost = $this->pricing->costOf($tokens);
        $io->text(\sprintf('Embedded: %d chunk texts, %s tokens, %s.', $requested, number_format($tokens, 0, ',', '.'), null === $cost ? 'cost unknown' : number_format($cost, 4, ',', '.') . ' ' . $this->pricing->getCurrency()));
    }

    /**
     * @return array<int, string> active documents with chunks: id => embedding_status
     */
    private function documents(?int $root, ?int $limit): array
    {
        $sql = 'SELECT id, embedding_status FROM ' . IndicesRepository::TABLE . ' WHERE state=? AND chunk_count>0' . (null !== $root ? ' AND rootId=' . $root : '') . ' ORDER BY id' . (null !== $limit ? ' LIMIT ' . $limit : '');

        return array_map('strval', $this->connection->fetchAllKeyValue($sql, [States::ACTIVE]));
    }

    /**
     * @param list<int> $ids
     *
     * @return list<array{text: string, hash: string, token_count: int}>
     */
    private function missingChunks(array $ids, string $model, int $dimensions): array
    {
        $missing = [];

        foreach (array_chunk($ids, 500) as $batch) {
            $rows = $this->connection->fetchAllAssociative(
                'SELECT c.hash, MAX(c.text) AS text, MAX(c.token_count) AS token_count FROM ' . IndicesRepository::CHUNK_TABLE . ' c'
                . ' LEFT JOIN ' . EmbeddingCache::TABLE . ' e ON e.hash=c.hash AND e.model=? AND e.dimensions=?'
                . ' WHERE c.pid IN (?) AND e.id IS NULL GROUP BY c.hash',
                [$model, $dimensions, $batch],
                [ParameterType::STRING, ParameterType::INTEGER, ArrayParameterType::INTEGER],
            );

            foreach ($rows as $row) {
                $missing[(string)$row['hash']] = ['text' => (string)$row['text'], 'hash' => (string)$row['hash'], 'token_count' => (int)$row['token_count']];
            }
        }

        return array_values($missing);
    }
}
