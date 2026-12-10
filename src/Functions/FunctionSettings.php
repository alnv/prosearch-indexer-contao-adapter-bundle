<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Functions;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotSettings;

/**
 * Configuration of the data sources ("function calling") of the front end search
 * (alnv_pro_search_indexer_contao_adapter.functions). The model decides with the chat key of bluebot AI Cloud
 * (scope inference:text), so the functions work with and without embeddings.
 */
class FunctionSettings
{
    public function __construct(
        private readonly BluebotSettings $bluebot,
        private readonly int             $routerMaxTokens = 400,
        private readonly float           $routerTimeout = 8.0,
        private readonly int             $decisionCacheTtl = 3600,
        private readonly float           $timeout = 3.0,
        private readonly int             $maxItems = 10,
        private readonly int             $maxResponseBytes = 1048576,
        private readonly int             $maxFunctions = 10,
        private readonly bool            $allowHttp = false,
        private readonly bool            $allowPrivateNetworks = false,
    )
    {
    }

    public function isAvailable(): bool
    {
        return $this->bluebot->hasChatKey();
    }

    /**
     * Completion tokens of the decision incl. reasoning tokens.
     */
    public function getRouterMaxTokens(): int
    {
        return $this->routerMaxTokens;
    }

    public function getRouterTimeout(): float
    {
        return $this->routerTimeout;
    }

    public function getDecisionCacheTtl(): int
    {
        return $this->decisionCacheTtl;
    }

    /**
     * Default timeout of a data source (seconds), a function may set a shorter one.
     */
    public function getTimeout(): float
    {
        return $this->timeout;
    }

    public function getMaxItems(): int
    {
        return $this->maxItems;
    }

    public function getMaxResponseBytes(): int
    {
        return $this->maxResponseBytes;
    }

    /**
     * Functions offered to the model per search (more cost tokens and make the choice less accurate).
     */
    public function getMaxFunctions(): int
    {
        return $this->maxFunctions;
    }

    /**
     * Plain http URLs (development only).
     */
    public function allowsHttp(): bool
    {
        return $this->allowHttp;
    }

    /**
     * Private and reserved addresses (localhost, 10.x, 192.168.x …); off by default against SSRF.
     */
    public function allowsPrivateNetworks(): bool
    {
        return $this->allowPrivateNetworks;
    }
}
