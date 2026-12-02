<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Search;

use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\IndexVectorInspector;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Logger;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\IndicesRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\Queue\IndexSynchronizer;
use Alnv\ProSearchIndexerContaoAdapterBundle\Indexing\Queue\SyncReport;
use Alnv\ProSearchIndexerContaoAdapterBundle\Models\IndicesModel;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\Exception\ProxyException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\Exception\ProxyRateLimitException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\ProxyClient;
use Contao\CoreBundle\Monolog\ContaoContext;
use Contao\PageModel;
use Contao\System;
use Psr\Log\LoggerInterface;
use Psr\Log\LogLevel;

class IndexingService
{
    private array $ensuredIndices = [];

    private array $preparedIndices = [];

    /**
     * @var array<string, bool> index => vector field matches the embedding configuration
     */
    private array $vectorIndices = [];

    public function __construct(
        private readonly ProxyClient       $proxy,
        private readonly LicenseProvider   $licenseProvider,
        private readonly IndexNameResolver $indexNames,
        private readonly MappingFactory    $mappingFactory,
        private readonly DocumentFactory   $documentFactory,
        private readonly ?LoggerInterface  $contaoLogger = null,
        private readonly int               $maxRateLimitWait = 15,
        private readonly ?IndexSchemaResolver $schemaResolver = null,
        private readonly ?IndexVectorInspector $vectorInspector = null,
    )
    {
    }

    public function indexDocuments(int|string|null $indicesId, array $options = [], ?object $hookContext = null): void
    {
        if (!$indicesId) {
            return;
        }

        $this->synchronizeNow([(int)$indicesId], false);
    }

    private function synchronizeNow(array $ids, bool $delete): ?SyncReport
    {
        $container = System::getContainer();
        $repository = $container->get(IndicesRepository::class);

        $delete ? $repository->markDeleted($ids) : $repository->requeue($ids);

        try {
            $report = $container->get(IndexSynchronizer::class)->run(ids: $ids);
        } catch (\Throwable $e) {
            Logger::set('ProSearch: transfer of ' . implode(', ', $ids) . ' failed: ' . $e->getMessage(), LogLevel::ERROR, __METHOD__);

            return null;
        }

        foreach ($report->errors as $error) {
            Logger::set('ProSearch: ' . $error, LogLevel::ERROR, __METHOD__);
        }

        return $report;
    }

    public function getIndex(int|string|null $indicesId = null, int $limit = 5): array
    {
        $columns = ['state=?'];
        $values = [States::ACTIVE];

        if ($indicesId) {
            $columns[] = 'id=?';
            $values[] = $indicesId;
        }

        $indices = IndicesModel::findAll(['column' => $columns, 'value' => $values, 'limit' => $limit, 'order' => 'last_indexed ASC']);

        if (!$indices) {
            return [];
        }

        $documents = [];

        while ($indices->next()) {
            $documents[$indices->url] = $this->documentFactory->create($indices->id);
        }

        return $documents;
    }

    public function ensureMapping(string $license, string $index, array $options = [], ?object $hookContext = null): void
    {
        if (isset($this->ensuredIndices[$index])) {
            return;
        }

        $params = $this->mappingFactory->create($index, $options, $hookContext);
        $result = $this->proxy->createIndex($license, $params['index'], $params['body']);

        if ($result['created'] ?? false) {
            $this->log('Mapping for Index ' . $params['index'] . ' was created.');
        }

        $this->ensuredIndices[$index] = true;
    }

    /**
     * Creates the index or completes its mapping. Returns whether chunks can be transferred; with
     * $embedding (model + dimensions) the vector field is created/added as well, see {@see hasVectors()}.
     *
     * @param array{model: string, dimensions: int, space_type?: string}|null $embedding
     */
    public function ensureIndex(string $license, string $index, array $options, bool $chunks, bool $vectors = false, ?array $embedding = null): bool
    {
        $embedding = $chunks && $vectors ? $embedding : null;
        $key = $index . '|' . ($chunks ? 'c' : '') . ($vectors ? 'v' : '') . (null !== $embedding ? 'e' . $embedding['dimensions'] . ':' . $embedding['model'] : '');

        if (isset($this->preparedIndices[$key])) {
            return $this->preparedIndices[$key];
        }

        $params = $this->mappingFactory->create($index, $options, null, $chunks, $vectors, $embedding);
        $result = $this->proxy->createIndex($license, $params['index'], $params['body']);
        $this->ensuredIndices[$index] = true;
        $ready = $chunks;
        $this->vectorIndices[$index] = false;

        if ($result['created'] ?? false) {
            // searches read the analyzer of the new index from its mapping
            $this->schemaResolver?->forget($params['index']);
            $this->vectorInspector?->forget($params['index']);
            $this->log('Mapping for Index ' . $params['index'] . ' was created' . ($chunks ? ' (with chunks' . (null !== $embedding ? ' and vectors' : '') . ').' : '.'));

            // the proxy removes the chunk mapping if its engine does not support chunks
            if (!empty($result['warnings'])) {
                $ready = false;
            }

            $this->vectorIndices[$index] = $ready && null !== $embedding;
        } elseif ($chunks) {
            $ready = $this->addChunkMapping($license, $index, $params['body']['mappings']['properties']);

            if ($ready && null !== $embedding) {
                $this->vectorIndices[$index] = $this->addVectorMapping($license, $index, $embedding);
            }
        }

        return $this->preparedIndices[$key] = $ready;
    }

    /**
     * The index has a vector field matching the embedding configuration (after {@see ensureIndex()}).
     */
    public function hasVectors(string $index): bool
    {
        return $this->vectorIndices[$index] ?? false;
    }

    /**
     * Adds the vector field to an existing index with nested chunks (possible if the index was created
     * with index.knn = true, i.e. on a k-NN cluster by ProSearch 4). A field with other dimensions or
     * another model can not be changed: the index has to be rebuilt.
     *
     * @param array{model: string, dimensions: int, space_type?: string} $embedding
     */
    private function addVectorMapping(string $license, string $index, array $embedding): bool
    {
        $mapping = $this->proxy->getMapping($license, $index);
        $state = IndexVectorInspector::evaluate($mapping, (string)$embedding['model'], (int)$embedding['dimensions']);

        if (IndexVectorInspector::STATE_READY === $state['state']) {
            return true;
        }

        if (IndexVectorInspector::STATE_MISMATCH === $state['state']) {
            Logger::set('ProSearch: index ' . $index . ': ' . $state['message'], LogLevel::ERROR, __METHOD__);

            return false;
        }

        $meta = \is_array($mapping['_meta'] ?? null) ? $mapping['_meta'] : [];
        $meta['prosearch'] = (\is_array($meta['prosearch'] ?? null) ? $meta['prosearch'] : []) + ['schema' => 2];
        $meta['prosearch']['embedding'] = MappingFactory::embeddingMeta($embedding);

        try {
            $result = $this->proxy->updateMapping($license, $index, [
                'properties' => ['chunks' => ['type' => 'nested', 'properties' => ['embedding' => $this->mappingFactory->getVectorMapping((int)$embedding['dimensions'], (string)($embedding['space_type'] ?? 'cosinesimil'))]]],
                '_meta' => $meta,
            ]);
        } catch (ProxyException $e) {
            // "Cannot set modelId or method parameters when index.knn setting is false": index created without k-NN
            Logger::set('ProSearch: the vector field can not be added to index ' . $index . ' (' . $e->getMessage() . '). Rebuild the index ("prosearch:index:rebuild") to use the hybrid search; until then it is searched with BM25 only.', LogLevel::ERROR, __METHOD__);

            return false;
        } finally {
            $this->vectorInspector?->forget($index);
        }

        if (!empty($result['warnings'])) {
            return false;
        }

        $this->log('Vector field (' . $embedding['dimensions'] . ' dimensions) added to index ' . $index . '.');

        return true;
    }

    /**
     * @param array<string, mixed> $properties target properties of the Contao mapping
     */
    private function addChunkMapping(string $license, string $index, array $properties): bool
    {
        $existing = (array)($this->proxy->getMapping($license, $index)['properties'] ?? []);
        $type = $existing['chunks']['type'] ?? null;

        if ('nested' === $type) {
            return true;
        }

        if (null !== $type || isset($existing['chunks'])) {
            // created dynamically as object by an older client: can not be changed into nested
            Logger::set('ProSearch: the index ' . $index . ' contains "chunks" without nested mapping. Run "prosearch:index:rebuild" to recreate the index; chunks are not transferred until then.', LogLevel::ERROR, __METHOD__);

            return false;
        }

        $add = ['chunks' => $properties['chunks']];

        foreach (['image', 'text'] as $field) {
            if (!isset($existing[$field]) && isset($properties[$field])) {
                $add[$field] = $properties[$field];
            }
        }

        $result = $this->proxy->updateMapping($license, $index, ['properties' => $add]);

        if (!empty($result['warnings'])) {
            return false;
        }

        $this->log('Chunk mapping added to index ' . $index . '.');

        return true;
    }

    public function forgetIndex(string $index): void
    {
        unset($this->ensuredIndices[$index], $this->vectorIndices[$index]);
        $this->schemaResolver?->forget($index);
        $this->vectorInspector?->forget($index);

        foreach (array_keys($this->preparedIndices) as $key) {
            if (str_starts_with($key, $index . '|')) {
                unset($this->preparedIndices[$key]);
            }
        }
    }

    public function deleteIndex(int|string $indicesId): bool
    {
        if (!IndicesModel::findByPk($indicesId)) {
            return true;
        }

        $report = $this->synchronizeNow([(int)$indicesId], true);

        return null !== $report && 1 === $report->deleted;
    }

    public function deleteDatabases(): void
    {
        $roots = PageModel::findPublishedRootPages();

        if (!$roots || !$this->licenseProvider->hasCredentials()) {
            return;
        }

        $deleted = [];

        while ($roots->next()) {
            $index = $this->indexNames->getIndexName($roots->id);

            if (isset($deleted[$index])) {
                continue;
            }

            try {
                $this->proxy->deleteIndex($this->licenseProvider->getLicenseIdentifier((string)$roots->dns ?: null), $index);
                $deleted[$index] = true;
                unset($this->ensuredIndices[$index]);
            } catch (ProxyException $e) {
                Logger::set('ProSearch: deleting index ' . $index . ' failed: ' . $e->getMessage(), LogLevel::ERROR, __METHOD__);
            }
        }
    }

    private function withRateLimitRetry(callable $operation): mixed
    {
        try {
            return $operation();
        } catch (ProxyRateLimitException $e) {
            $wait = max(1, $e->getRetryAfter());

            if ($wait > $this->maxRateLimitWait) {
                throw $e;
            }

            sleep($wait);

            return $operation();
        }
    }

    private function log(string $message): void
    {
        $this->contaoLogger?->log(LogLevel::DEBUG, $message, ['contao' => new ContaoContext(__CLASS__)]);
    }
}
