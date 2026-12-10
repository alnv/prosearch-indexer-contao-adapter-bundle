<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Functions;

/**
 * Search the function is called for.
 */
final readonly class FunctionContext
{
    public function __construct(
        public string             $query,
        public string             $language = '',
        public int                $rootId = 0,
        public int                $moduleId = 0,
        public ?\DateTimeImmutable $now = null,
    )
    {
    }
}
