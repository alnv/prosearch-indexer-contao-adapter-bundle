<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Embedding;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

/**
 * Net price of the embedding model per 1M tokens as published by bluebot (GET /v1/models), cached
 * for a day. Never hard coded: null while unknown.
 */
class EmbeddingPricing
{
    private const int TTL = 86400;
    private const int ERROR_TTL = 600;

    private ?array $memory = null;

    public function __construct(
        private readonly BluebotClient     $client,
        private readonly EmbeddingSettings $settings,
        private readonly BluebotSettings   $bluebot,
        private readonly ?CacheInterface   $cache = null,
        private readonly ?LoggerInterface  $logger = null,
    )
    {
    }

    /**
     * EUR (net) per 1M tokens, null if unknown.
     */
    public function getPricePerMillion(): ?float
    {
        $price = $this->load()['price'] ?? null;

        return null === $price ? null : (float)$price;
    }

    public function getCurrency(): string
    {
        return (string)($this->load()['currency'] ?? 'EUR');
    }

    public function costOf(int $tokens): ?float
    {
        $price = $this->getPricePerMillion();

        return null === $price ? null : $tokens * $price / 1_000_000;
    }

    public function forget(): void
    {
        $this->memory = null;
        $this->cache?->delete($this->key());
    }

    /**
     * @return array{price?: string|null, currency?: string}
     */
    private function load(): array
    {
        if (null !== $this->memory) {
            return $this->memory;
        }

        $connection = $this->bluebot->indexingConnection();

        if (!$connection->hasApiKey()) {
            $connection = $this->bluebot->searchConnection();
        }

        if (!$connection->hasApiKey()) {
            return $this->memory = [];
        }

        $fetch = function (?ItemInterface $item) use ($connection): array {
            try {
                foreach ((array)($this->client->models($connection)['data'] ?? []) as $model) {
                    if (($model['id'] ?? null) === $this->settings->getModel()) {
                        return ['price' => (string)($model['pricing']['input'] ?? ''), 'currency' => (string)($model['pricing']['currency'] ?? 'EUR')];
                    }
                }

                $this->logger?->warning(\sprintf('ProSearch: bluebot does not offer the model "%s".', $this->settings->getModel()));
            } catch (BluebotException $e) {
                $this->logger?->notice('ProSearch: bluebot model prices not available: ' . $e->getMessage());
            }

            $item?->expiresAfter(self::ERROR_TTL);

            return ['price' => null];
        };

        if (null === $this->cache) {
            return $this->memory = $fetch(null);
        }

        return $this->memory = $this->cache->get($this->key(), static function (ItemInterface $item) use ($fetch): array {
            $item->expiresAfter(self::TTL);

            return $fetch($item);
        });
    }

    private function key(): string
    {
        return 'prosearch_embedding_price_' . md5($this->bluebot->getApiUrl() . '|' . $this->settings->getModel());
    }
}
