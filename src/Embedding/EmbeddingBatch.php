<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Embedding;

/**
 * Vectors of one embedding call, in the order of the input texts.
 */
final class EmbeddingBatch
{
    /**
     * @param list<list<float>> $vectors  L2-normalized vectors with {@see EmbeddingService::getDimensions()} values
     * @param int               $tokens   tokens billed by the provider (all texts together)
     * @param string|null       $creditsRemaining remaining credit reported by the provider (EUR, net)
     */
    public function __construct(
        public readonly array   $vectors,
        public readonly int     $tokens = 0,
        public readonly ?string $creditsRemaining = null,
    )
    {
    }
}
