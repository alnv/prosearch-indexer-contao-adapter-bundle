<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Embedding;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;

final class ChunkEmbeddingResult
{
    public function __construct(
        public array               $vectors = [],
        public int                 $requested = 0,
        public int                 $fromCache = 0,
        public int                 $tokens = 0,
        public ?float              $cost = null,
        public ?BluebotException $error = null,
    )
    {
    }

    public function has(string $hash): bool
    {
        return isset($this->vectors[$hash]);
    }
}
