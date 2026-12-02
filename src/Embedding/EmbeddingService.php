<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Embedding;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\AuthenticationException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\RateLimitException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\UnavailableException;
use Contao\System;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

/**
 * Creates and caches Bluebot vectors for indexing and hybrid search.
 */
class EmbeddingService
{
    public const int MAX_RATE_LIMIT_WAIT = 15;

    /**
     * Rough characters per token for the request splitting (the built-in tokenizer is an approximation too).
     */
    private const int CHARS_PER_TOKEN = 3;

    private const int LOG_INTERVAL = 600;
    private const int MAX_QUERY_LENGTH = 500;

    /** @var array<string, list<float>> query vectors of this request */
    private array $queryVectors = [];

    private readonly \Closure $sleep;

    public function __construct(
        private readonly BluebotClient $client,
        private readonly EmbeddingSettings $settings,
        private readonly BluebotSettings   $bluebot,
        private readonly EmbeddingCache $chunkCache,
        private readonly ?EmbeddingPricing $pricing = null,
        private readonly ?CacheInterface $queryCache = null,
        private readonly ?LoggerInterface $logger = null,
        ?\Closure $sleep = null,
    )
    {
        $this->sleep = $sleep ?? static function (int $seconds): void {
            sleep($seconds);
        };
    }

    public function getModel(): string
    {
        return $this->settings->getModel();
    }

    public function getDimensions(): int
    {
        return $this->settings->getDimensions();
    }

    /**
     * Embeds document texts without a query instruction or chunk cache lookup.
     *
     * @param list<string> $texts
     * @throws BluebotException
     */
    public function embedDocuments(array $texts): EmbeddingBatch
    {
        $texts = array_values($texts);

        if ([] === $texts) {
            return new EmbeddingBatch([]);
        }

        $connection = $this->bluebot->indexingConnection();

        if (!$connection->hasApiKey()) {
            throw new AuthenticationException('No bluebot API key for the indexing configured.', 401, 'missing_api_key');
        }

        $vectors = [];
        $tokens = 0;
        $credits = null;

        foreach ($this->split($texts) as $batch) {
            $result = $this->withRateLimitRetry(fn(): array => $this->client->embeddings($connection, $this->getModel(), $batch, $this->getDimensions(), $this->settings->getTimeoutIndexing()));

            foreach ($result['vectors'] as $vector) {
                $vectors[] = $this->fit($vector);
            }

            $tokens += $result['tokens'];
            $credits = $result['credits_remaining'] ?? $credits;
        }

        return new EmbeddingBatch($vectors, $tokens, $credits);
    }

    /**
     * @param iterable<array{text: string, hash?: string, token_count?: int}> $chunks
     * @param bool $cacheOnly only cached vectors (embeddings paused), nothing is sent to the provider
     */
    public function embedChunks(iterable $chunks, bool $cacheOnly = false): ChunkEmbeddingResult
    {
        $texts = [];

        foreach ($chunks as $chunk) {
            $text = (string)($chunk['text'] ?? '');

            if ('' === trim($text)) {
                continue;
            }

            $hash = (string)($chunk['hash'] ?? '');
            $texts[64 === \strlen($hash) ? $hash : hash('sha256', $text)] = $text;
        }

        $result = new ChunkEmbeddingResult();

        if ([] === $texts) {
            return $result;
        }

        $model = $this->getModel();
        $dimensions = $this->getDimensions();
        $result->vectors = $this->chunkCache->fetch(array_map('strval', array_keys($texts)), $model, $dimensions);
        $result->fromCache = \count($result->vectors);
        $missing = $cacheOnly ? [] : array_diff_key($texts, $result->vectors);

        // Store each completed chunk batch before moving on; a later failure must not discard it.
        foreach (array_chunk($missing, max(1, $this->settings->getBatchSize()), true) as $batch) {
            try {
                $embedded = $this->embedDocuments(array_values($batch));
            } catch (BluebotException $e) {
                $result->error = $e;

                break;
            }

            $entries = [];
            $hashes = array_keys($batch);
            $lengths = array_map('mb_strlen', array_values($batch));
            $totalLength = max(1, array_sum($lengths));

            foreach ($embedded->vectors as $i => $vector) {
                $hash = (string)$hashes[$i];
                $result->vectors[$hash] = $vector;
                // the provider bills the request as a whole: distribute the tokens by text length
                $entries[$hash] = ['vector' => $vector, 'tokens' => (int)round($embedded->tokens * $lengths[$i] / $totalLength)];
            }

            $this->chunkCache->store($entries, $model, $dimensions);
            $result->requested += \count($batch);
            $result->tokens += $embedded->tokens;
        }

        $result->cost = $result->tokens > 0 ? $this->pricing?->costOf($result->tokens) : 0.0;

        return $result;
    }

    /**
     * Reuses normalized query vectors; embedding failures fall back to BM25 without retry.
     *
     * @return array{vector: list<float>, cached: bool}|null null: no vector, search with BM25
     */
    public function embedQuery(string $query): ?array
    {
        $text = mb_substr(trim((string)preg_replace('/\s+/u', ' ', $query)), 0, self::MAX_QUERY_LENGTH);
        $text = $this->applyHook($text, $query);

        if ('' === $text) {
            return null;
        }

        $key = 'prosearch_qvec_' . hash('sha256', mb_strtolower($text) . '|' . $this->getModel() . '|' . $this->getDimensions() . '|' . $this->settings->getQueryInstruction());

        if (isset($this->queryVectors[$key])) {
            return ['vector' => $this->queryVectors[$key], 'cached' => true];
        }

        $computed = false;

        try {
            if (null === $this->queryCache || $this->settings->getQueryCacheTtl() <= 0) {
                $vector = $this->requestQueryVector($text);
                $computed = true;
            } else {
                $packed = $this->queryCache->get($key, function (ItemInterface $item) use ($text, &$computed): string {
                    $item->expiresAfter($this->settings->getQueryCacheTtl());
                    $computed = true;

                    return base64_encode(VectorMath::pack($this->requestQueryVector($text)));
                });
                $vector = VectorMath::unpack((string)base64_decode((string)$packed, true));
            }
        } catch (BluebotException $e) {
            $this->logThrottled($e);

            return null;
        }

        if (\count($vector) !== $this->getDimensions()) {
            $this->queryCache?->delete($key);

            return null;
        }

        $this->queryVectors[$key] = $vector;

        return ['vector' => $vector, 'cached' => !$computed];
    }

    /** @return list<float> */
    private function requestQueryVector(string $query): array
    {
        $connection = $this->bluebot->searchConnection();

        if (!$connection->hasApiKey()) {
            throw new AuthenticationException('No bluebot API key for the search configured.', 401, 'missing_api_key');
        }

        $result = $this->client->embeddings($connection, $this->getModel(), [$this->queryText($query)], $this->getDimensions(), $this->settings->getTimeoutQuery());

        return $this->fit($result['vectors'][0]);
    }

    /**
     * Text sent for a query: with instruction for asymmetric retrieval models.
     */
    private function queryText(string $query): string
    {
        $instruction = $this->settings->getQueryInstruction();

        return '' === $instruction ? $query : 'Instruct: ' . $instruction . "\nQuery: " . $query;
    }

    private function applyHook(string $text, string $query): string
    {
        if (empty($GLOBALS['TL_HOOKS']['psEmbeddingQuery']) || !\is_array($GLOBALS['TL_HOOKS']['psEmbeddingQuery'])) {
            return $text;
        }

        foreach ($GLOBALS['TL_HOOKS']['psEmbeddingQuery'] as $callback) {
            if (\is_array($callback) && isset($callback[0], $callback[1])) {
                $text = trim((string)System::importStatic($callback[0])->{$callback[1]}($text, $query));
            } elseif (\is_callable($callback)) {
                $text = trim((string)$callback($text, $query));
            }
        }

        return $text;
    }

    private function logThrottled(BluebotException $e): void
    {
        if (null === $this->logger) {
            return;
        }

        $type = (new \ReflectionClass($e))->getShortName();

        if (null !== $this->queryCache) {
            $log = false;

            try {
                $this->queryCache->get('prosearch_qvec_log_' . $type, static function (ItemInterface $item) use (&$log): bool {
                    $item->expiresAfter(self::LOG_INTERVAL);
                    $log = true;

                    return true;
                });
            } catch (\Throwable) {
                $log = true;
            }

            if (!$log) {
                return;
            }
        }

        $this->logger->warning('ProSearch: search query could not be embedded, BM25 search is used (further errors of this type are not logged for 10 minutes): ' . $e->getMessage());
    }

    /**
     * @param list<string> $texts
     *
     * @return list<list<string>>
     */
    private function split(array $texts): array
    {
        $batches = [];
        $current = [];
        $estimated = 0;
        $maxTokens = $this->settings->getMaxRequestTokens();
        $maxTexts = max(1, $this->settings->getBatchSize());

        foreach ($texts as $text) {
            $tokens = (int)ceil(mb_strlen($text) / self::CHARS_PER_TOKEN) + 1;

            if ([] !== $current && (\count($current) >= $maxTexts || $estimated + $tokens > $maxTokens)) {
                $batches[] = $current;
                $current = [];
                $estimated = 0;
            }

            $current[] = $text;
            $estimated += $tokens;
        }

        if ([] !== $current) {
            $batches[] = $current;
        }

        return $batches;
    }

    private function fit(array $vector): array
    {
        $dimensions = $this->getDimensions();

        if (\count($vector) === $dimensions) {
            return $vector;
        }

        if (\count($vector) < $dimensions) {
            throw new UnavailableException(\sprintf('bluebot returned vectors with %d instead of %d dimensions.', \count($vector), $dimensions), 502, 'dimension_mismatch');
        }

        return VectorMath::truncate($vector, $dimensions);
    }

    private function withRateLimitRetry(callable $operation): array
    {
        try {
            return $operation();
        } catch (RateLimitException $e) {
            $wait = max(1, $e->getRetryAfter());

            if ($wait > self::MAX_RATE_LIMIT_WAIT) {
                throw $e;
            }

            ($this->sleep)($wait);

            return $operation();
        }
    }
}
