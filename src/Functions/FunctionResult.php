<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Functions;

/**
 * Result of a function call. Without call, $reason names the cause: "disabled", "no_function" (the model
 * decided that no data source is needed), "invalid_arguments", "empty", "error" or "rate_limit".
 */
final readonly class FunctionResult
{
    /**
     * @param list<FunctionResultItem> $items
     * @param array<string, mixed>     $arguments validated arguments of the call
     */
    public function __construct(
        public array  $items = [],
        public string $heading = '',
        public string $function = '',
        public array  $arguments = [],
        public string $reason = '',
        public bool   $cached = false,
    )
    {
    }

    public static function none(string $reason, string $function = '', array $arguments = []): self
    {
        return new self([], '', $function, $arguments, $reason);
    }

    public function hasItems(): bool
    {
        return [] !== $this->items;
    }

    public function withMeta(string $heading, string $function, array $arguments, bool $cached): self
    {
        return new self($this->items, '' !== $this->heading ? $this->heading : $heading, $function, $arguments, $this->hasItems() ? '' : 'empty', $cached);
    }
}
