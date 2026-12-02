<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception;

/**
 * HTTP 429: request limit of the API key (default 60/min) or of the model exceeded.
 */
class RateLimitException extends BluebotException
{
    /**
     * @param array<string, mixed> $details
     */
    public function __construct(string $message, private readonly int $retryAfter = 0, string $errorCode = 'rate_limit_exceeded', array $details = [], ?\Throwable $previous = null)
    {
        parent::__construct($message, 429, $errorCode, $details, $previous);
    }

    /**
     * Seconds from the Retry-After header (0 = unknown).
     */
    public function getRetryAfter(): int
    {
        return $this->retryAfter;
    }
}
