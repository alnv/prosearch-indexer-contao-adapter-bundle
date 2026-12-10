<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Chat;

use Psr\Cache\CacheItemPoolInterface;
use Symfony\Component\RateLimiter\RateLimiterFactory;
use Symfony\Component\RateLimiter\Storage\CacheStorage;
use Symfony\Component\RateLimiter\Storage\InMemoryStorage;

/**
 * Limits the AI answers per visitor (sliding window per minute). The IP address is only used as hash.
 */
class AnswerRateLimiter
{
    private ?RateLimiterFactory $factory = null;

    public function __construct(
        private readonly int                     $limit = 10,
        private readonly ?CacheItemPoolInterface $cache = null,
        private readonly string                  $secret = '',
        private readonly string                  $id = 'prosearch_answer',
    )
    {
    }

    public function consume(?string $clientIp): bool
    {
        if ($this->limit <= 0) {
            return true;
        }

        $this->factory ??= new RateLimiterFactory(
            ['id' => $this->id, 'policy' => 'sliding_window', 'limit' => $this->limit, 'interval' => '1 minute'],
            null !== $this->cache ? new CacheStorage($this->cache) : new InMemoryStorage(),
        );

        return $this->factory->create(hash_hmac('sha256', (string)$clientIp, $this->secret))->consume()->isAccepted();
    }
}
