<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Chat;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotClient;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

/**
 * Net sell prices of the chat model (GET /v1/models of bluebot, cached for a day) for the cost figures of
 * the statistics.
 */
class ChatPricing
{
    private const int TTL = 86400;
    private const int ERROR_TTL = 600;

    private ?array $memory = null;

    public function __construct(
        private readonly BluebotClient    $client,
        private readonly ChatSettings     $settings,
        private readonly BluebotSettings  $bluebot,
        private readonly ?CacheInterface  $cache = null,
        private readonly ?LoggerInterface $logger = null,
    )
    {
    }

    /**
     * @return array{input: float, output: float, currency: string}|null per 1 million tokens
     */
    public function getPrices(): ?array
    {
        $prices = $this->load();

        return isset($prices['input'], $prices['output']) ? ['input' => (float)$prices['input'], 'output' => (float)$prices['output'], 'currency' => (string)($prices['currency'] ?? 'EUR')] : null;
    }

    public function costOf(int $promptTokens, int $completionTokens): ?float
    {
        $prices = $this->getPrices();

        return null === $prices ? null : ($promptTokens * $prices['input'] + $completionTokens * $prices['output']) / 1_000_000;
    }

    private function load(): array
    {
        if (null !== $this->memory) {
            return $this->memory;
        }

        $connection = $this->bluebot->hasIndexingKey() ? $this->bluebot->indexingConnection() : $this->bluebot->chatConnection();

        if (!$connection->hasApiKey()) {
            return $this->memory = [];
        }

        $fetch = function (?ItemInterface $item) use ($connection): array {
            try {
                foreach ((array)($this->client->models($connection)['data'] ?? []) as $model) {
                    if (($model['id'] ?? null) === $this->settings->getModel() && isset($model['pricing']['input'], $model['pricing']['output'])) {
                        return ['input' => (string)$model['pricing']['input'], 'output' => (string)$model['pricing']['output'], 'currency' => (string)($model['pricing']['currency'] ?? 'EUR')];
                    }
                }
            } catch (BluebotException $e) {
                $this->logger?->notice('ProSearch: bluebot chat prices not available: ' . $e->getMessage());
            }

            $item?->expiresAfter(self::ERROR_TTL);

            return [];
        };

        if (null === $this->cache) {
            return $this->memory = $fetch(null);
        }

        return $this->memory = $this->cache->get('prosearch_chat_price_' . md5($this->bluebot->getApiUrl() . '|' . $this->settings->getModel()), static function (ItemInterface $item) use ($fetch): array {
            $item->expiresAfter(self::TTL);

            return $fetch($item);
        });
    }
}
