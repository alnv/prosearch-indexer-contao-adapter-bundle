<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Embedding;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;

/**
 * Effective embedding configuration (model, dimensions, hybrid weighting, limits, pause state): back end
 * "Zugangsdaten" (tl_search_credentials) over the bundle configuration (alnv_pro_search_indexer_contao_adapter.embeddings).
 * Access to bluebot AI Cloud (URL, API keys) lives in BluebotSettings.
 *
 * Without the columns (database not updated yet) or without the checkbox "embeddingsEnabled" the
 * bundle behaves exactly as before (no embeddings, BM25 only).
 */
class EmbeddingSettings
{
    public const string BLOCKED_CREDIT = 'credit';
    public const string BLOCKED_AUTH = 'auth';

    public const array DIMENSIONS = [256, 512, 1024, 2048, 4096];

    public function __construct(
        private readonly LicenseProvider  $licenseProvider,
        private readonly BluebotSettings  $bluebot,
        private readonly string           $model = 'Qwen3-Embedding-8B',
        private readonly int              $dimensions = 1024,
        private readonly int              $batchSize = 25,
        private readonly int              $maxRequestTokens = 30000,
        private readonly float            $timeoutIndexing = 30.0,
        private readonly float            $timeoutQuery = 1.5,
        private readonly int              $queryCacheTtl = 86400,
        private readonly string           $queryInstruction = '',
        private readonly int              $hybridK = 50,
        private readonly int              $cacheOrphanDays = 30,
    )
    {
    }

    /**
     * Checkbox "Embeddings / hybride Suche" in the credentials.
     */
    public function isEnabled(): bool
    {
        return '1' === (string)($this->credentials()['embeddingsEnabled'] ?? '');
    }

    /**
     * Chunks are embedded during indexing (enabled, indexing key present, not blocked by 401/403).
     */
    public function canIndex(): bool
    {
        return $this->isConfigured() && self::BLOCKED_AUTH !== $this->getBlockedReason();
    }

    /**
     * Enabled and an indexing key is stored (regardless of a pause because of credit or authentication).
     */
    public function isConfigured(): bool
    {
        return $this->isEnabled() && $this->bluebot->hasIndexingKey();
    }

    /**
     * Search queries are embedded (enabled and an own search key present). A wallet without credit is not
     * checked here: the query embedding then fails fast with 402 and the search falls back to BM25.
     */
    public function canSearch(): bool
    {
        // separate keys are required: the indexing must never use up the rate limit of the search
        return $this->isEnabled() && $this->bluebot->hasSeparateSearchKey() && self::BLOCKED_AUTH !== $this->getBlockedReason();
    }

    public function getModel(): string
    {
        return $this->model;
    }

    public function getDimensions(): int
    {
        $value = (int)($this->credentials()['embeddingDimensions'] ?? 0);

        return $value >= 32 && $value <= 4096 ? $value : $this->dimensions;
    }

    /**
     * Weight of the vector part (0–1, default 0.7); BM25 gets 1 − weight. The value of the front end module
     * ($moduleValue) wins over the former value of the credentials.
     */
    public function getVectorWeight(?string $moduleValue = null): float
    {
        return self::parseWeight($moduleValue) ?? self::parseWeight((string)($this->credentials()['hybridVectorWeight'] ?? '')) ?? 0.7;
    }

    /**
     * Minimum combined score (0–1) of the hybrid search, null = no limit. The value of the front end module
     * wins over the former value of the credentials.
     */
    public function getMinScore(?string $moduleValue = null): ?float
    {
        if (null !== $moduleValue && '' !== trim($moduleValue)) {
            return self::parseMinScore($moduleValue);
        }

        return self::parseMinScore((string)($this->credentials()['hybridMinScore'] ?? ''));
    }

    public static function parseWeight(?string $value): ?float
    {
        $value = str_replace(',', '.', trim((string)$value));

        if ('' === $value || !is_numeric($value)) {
            return null;
        }

        return round(max(0.0, min(1.0, (float)$value)), 2);
    }

    public static function parseMinScore(?string $value): ?float
    {
        $value = str_replace(',', '.', trim((string)$value));

        return '' !== $value && is_numeric($value) && (float)$value > 0 ? min(1.0, (float)$value) : null;
    }

    public function getBatchSize(): int
    {
        return $this->batchSize;
    }

    public function getMaxRequestTokens(): int
    {
        return $this->maxRequestTokens;
    }

    public function getTimeoutIndexing(): float
    {
        return $this->timeoutIndexing;
    }

    public function getTimeoutQuery(): float
    {
        return $this->timeoutQuery;
    }

    public function getQueryCacheTtl(): int
    {
        return $this->queryCacheTtl;
    }

    public function getQueryInstruction(): string
    {
        return trim($this->queryInstruction);
    }

    public function getHybridK(): int
    {
        return $this->hybridK;
    }

    public function getCacheOrphanDays(): int
    {
        return $this->cacheOrphanDays;
    }

    /**
     * '' (not blocked), self::BLOCKED_CREDIT (402, wallet empty) or self::BLOCKED_AUTH (401/403).
     */
    public function getBlockedReason(): string
    {
        return (string)($this->credentials()['embeddingsBlocked'] ?? '');
    }

    public function getBlockedMessage(): string
    {
        return (string)($this->credentials()['embeddingsBlockedMessage'] ?? '');
    }

    public function getBlockedAt(): int
    {
        return (int)($this->credentials()['embeddingsBlockedAt'] ?? 0);
    }

    /**
     * Model and dimensions as stored in the index mapping (_meta.prosearch.embedding).
     *
     * @return array{model: string, dimensions: int, space_type: string}
     */
    public function getIndexSpec(): array
    {
        return ['model' => $this->getModel(), 'dimensions' => $this->getDimensions(), 'space_type' => 'cosinesimil'];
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
