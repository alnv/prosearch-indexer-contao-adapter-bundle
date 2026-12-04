<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Chat;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingSettings;

/**
 * Configuration of the AI answers of the front end search (alnv_pro_search_indexer_contao_adapter.chat).
 * Enabled per front end module ("KI-Antwort anzeigen"); the answers are based on the chunks of the hybrid
 * search, so they require working embeddings (EmbeddingSettings::canSearch()) and an own chat key
 * (scope inference:text) in the credentials.
 */
class ChatSettings
{
    public const array REASONING_EFFORTS = ['', 'low', 'medium', 'high'];

    public function __construct(
        private readonly BluebotSettings   $bluebot,
        private readonly EmbeddingSettings $embeddings,
        private readonly string            $model = 'gpt-oss-120b',
        private readonly int               $maxTokens = 1500,
        private readonly string            $reasoningEffort = 'low',
        private readonly float             $temperature = 0.2,
        private readonly int               $sources = 5,
        private readonly int               $contextTokens = 3000,
        private readonly int               $neighbours = 1,
        private readonly float             $minChunkScore = 0.0,
        private readonly float             $timeout = 25.0,
        private readonly int               $cacheTtl = 86400,
        private readonly int               $maxQueryLength = 200,
        private readonly string            $instructions = '',
    )
    {
    }

    /**
     * AI answers are possible at all: hybrid search possible and a chat key stored. Whether a module shows
     * them is decided by its option "KI-Antwort anzeigen" (moduleAllows()). A wallet without credit is not
     * checked here: the request then fails fast with 402 and the answer is skipped.
     */
    public function canAnswer(): bool
    {
        return $this->embeddings->canSearch() && $this->bluebot->hasChatKey();
    }

    /**
     * Options "Semantische Suche verwenden" and "KI-Antwort anzeigen" of a front end module (tl_module row).
     */
    public static function moduleAllows(?object $module): bool
    {
        return null !== $module && '1' === (string)($module->psSemanticSearch ?? '') && '1' === (string)($module->psAiAnswer ?? '');
    }

    public function getModel(): string
    {
        return $this->model;
    }

    /**
     * Maximum completion tokens incl. the reasoning tokens of reasoning models (gpt-oss).
     */
    public function getMaxTokens(): int
    {
        return $this->maxTokens;
    }

    public function getReasoningEffort(): string
    {
        return \in_array($this->reasoningEffort, self::REASONING_EFFORTS, true) ? $this->reasoningEffort : '';
    }

    public function getTemperature(): float
    {
        return $this->temperature;
    }

    /**
     * Search hits whose chunks are used as sources.
     */
    public function getSources(): int
    {
        return $this->sources;
    }

    /**
     * Token budget (built-in tokenizer) of all sources together.
     */
    public function getContextTokens(): int
    {
        return $this->contextTokens;
    }

    /**
     * Chunks before and after the best chunk of a hit that are added while the budget allows it.
     */
    public function getNeighbours(): int
    {
        return $this->neighbours;
    }

    /**
     * Hits whose best chunk scores lower are not used as sources (0 = no limit).
     */
    public function getMinChunkScore(): float
    {
        return $this->minChunkScore;
    }

    public function getTimeout(): float
    {
        return $this->timeout;
    }

    public function getCacheTtl(): int
    {
        return $this->cacheTtl;
    }

    public function getMaxQueryLength(): int
    {
        return $this->maxQueryLength;
    }

    /**
     * Additional instructions appended to the system prompt (tone, contact hint …).
     */
    public function getInstructions(): string
    {
        return trim($this->instructions);
    }
}
