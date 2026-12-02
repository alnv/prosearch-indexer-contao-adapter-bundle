<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception;

/**
 * HTTP 401/403: API key missing, invalid, revoked, account suspended or a scope is missing.
 */
class AuthenticationException extends BluebotException
{
    /**
     * Scope named by an "insufficient_scope" problem (e.g. "billing:read"), otherwise null.
     */
    public function getMissingScope(): ?string
    {
        if ('insufficient_scope' !== $this->getErrorCode()) {
            return null;
        }

        return preg_match('/scope\s+"([a-z:_]+)"/i', (string)($this->getDetails()['detail'] ?? $this->getMessage()), $m) ? $m[1] : null;
    }
}
