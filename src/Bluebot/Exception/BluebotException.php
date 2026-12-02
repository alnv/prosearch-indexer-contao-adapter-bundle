<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception;

/**
 * Error of an embedding provider or the bluebot API. Carries the HTTP status, an error code and the
 * details of the API error (RFC 7807 problem or OpenAI error object). Never contains API keys.
 */
class BluebotException extends \RuntimeException
{
    /**
     * @param array<string, mixed> $details
     */
    public function __construct(
        string                  $message,
        private readonly int    $statusCode = 0,
        private readonly string $errorCode = 'embedding_error',
        private readonly array  $details = [],
        ?\Throwable             $previous = null,
    )
    {
        parent::__construct($message, $statusCode, $previous);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    /**
     * @return array<string, mixed>
     */
    public function getDetails(): array
    {
        return $this->details;
    }

    /**
     * Field errors of a validation problem (Bluebot's "violations" or legacy "errors").
     *
     * @return array<string, list<string>>
     */
    public function getFieldErrors(): array
    {
        $errors = [];

        foreach ((array)($this->details['violations'] ?? $this->details['errors'] ?? []) as $field => $messages) {
            $errors[(string)$field] = array_values(array_map('strval', (array)$messages));
        }

        return $errors;
    }
}
