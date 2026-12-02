<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Embedding;

use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\Exception\ProxyException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\ProxyClient;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

/**
 * Vector state of a search index, read from its mapping: vector field chunks.embedding, its
 * dimension and model/dimensions in _meta.prosearch.embedding. An index whose vectors do not match
 * the configuration (other model or dimensions) is searched with BM25 only until it is rebuilt.
 *
 * Cached for 15 minutes (searches ask for every query).
 */
class IndexVectorInspector
{
    public const string STATE_READY = 'ready';
    /** no vector field (index created before embeddings were enabled, can be added) */
    public const string STATE_MISSING = 'missing';
    /** vector field with other dimensions or model: "prosearch:index:rebuild" */
    public const string STATE_MISMATCH = 'mismatch';
    public const string STATE_NO_INDEX = 'no_index';
    public const string STATE_UNKNOWN = 'unknown';

    private const int TTL = 900;
    private const int ERROR_TTL = 60;

    private array $memory = [];

    public function __construct(
        private readonly ProxyClient       $proxy,
        private readonly EmbeddingSettings $settings,
        private readonly ?CacheInterface   $cache = null,
    )
    {
    }

    /**
     * @return array{state: string, dimensions: int|null, model: string|null, message: string}
     */
    public function inspect(#[\SensitiveParameter] string $license, string $index): array
    {
        $key = $index . '|' . $this->settings->getModel() . '|' . $this->settings->getDimensions();

        if (isset($this->memory[$key])) {
            return $this->memory[$key];
        }

        $load = function (?ItemInterface $item) use ($license, $index): array {
            try {
                $mapping = $this->proxy->getMapping($license, $index);
            } catch (ProxyException $e) {
                $item?->expiresAfter(self::ERROR_TTL);

                if (404 === $e->getStatusCode()) {
                    return ['state' => self::STATE_NO_INDEX, 'dimensions' => null, 'model' => null, 'message' => 'Index does not exist yet.'];
                }

                return ['state' => self::STATE_UNKNOWN, 'dimensions' => null, 'model' => null, 'message' => $e->getMessage()];
            }

            return $this->evaluate($mapping, $this->settings->getModel(), $this->settings->getDimensions());
        };

        if (null === $this->cache) {
            return $this->memory[$key] = $load(null);
        }

        return $this->memory[$key] = $this->cache->get($this->cacheKey($index), static function (ItemInterface $item) use ($load): array {
            $item->expiresAfter(self::TTL);

            return $load($item);
        });
    }

    public function isReady(#[\SensitiveParameter] string $license, string $index): bool
    {
        return self::STATE_READY === $this->inspect($license, $index)['state'];
    }

    /**
     * Must be called after the mapping of an index changed (created, vector field added, deleted).
     */
    public function forget(string $index): void
    {
        foreach (array_keys($this->memory) as $key) {
            if (str_starts_with($key, $index . '|')) {
                unset($this->memory[$key]);
            }
        }

        $this->cache?->delete($this->cacheKey($index));
    }

    /**
     * @param array<string, mixed> $mapping mapping of one index (with or without "mappings" wrapper)
     *
     * @return array{state: string, dimensions: int|null, model: string|null, message: string}
     */
    public static function evaluate(array $mapping, string $model, int $dimensions): array
    {
        if (isset($mapping['mappings']) && \is_array($mapping['mappings'])) {
            $mapping = $mapping['mappings'];
        }

        $field = $mapping['properties']['chunks']['properties']['embedding'] ?? null;
        $meta = (array)($mapping['_meta']['prosearch']['embedding'] ?? []);

        if (!\is_array($field) || 'knn_vector' !== ($field['type'] ?? null)) {
            return ['state' => self::STATE_MISSING, 'dimensions' => null, 'model' => null, 'message' => 'The index has no vector field.'];
        }

        $indexDimensions = (int)($field['dimension'] ?? $meta['dimensions'] ?? 0);
        $indexModel = isset($meta['model']) ? (string)$meta['model'] : null;

        if ($indexDimensions !== $dimensions || (null !== $indexModel && $indexModel !== $model)) {
            return [
                'state' => self::STATE_MISMATCH,
                'dimensions' => $indexDimensions,
                'model' => $indexModel,
                'message' => \sprintf('The index contains vectors of %s with %d dimensions, configured are %s with %d dimensions. Rebuild the index ("prosearch:index:rebuild"); until then it is searched with BM25 only.', $indexModel ?? 'an unknown model', $indexDimensions, $model, $dimensions),
            ];
        }

        return ['state' => self::STATE_READY, 'dimensions' => $indexDimensions, 'model' => $indexModel ?? $model, 'message' => ''];
    }

    private function cacheKey(string $index): string
    {
        return 'prosearch_vectors_' . md5($this->proxy->getBaseUrl() . '|' . $index . '|' . $this->settings->getModel() . '|' . $this->settings->getDimensions());
    }
}
