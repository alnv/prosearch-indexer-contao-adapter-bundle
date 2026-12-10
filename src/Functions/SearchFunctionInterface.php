<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Functions;

/**
 * A data source the AI may query for a search ("function calling"): the result is shown as an own section
 * next to the search results, without scoring.
 *
 * Implementations must be read-only and free of side effects: the model chooses the call from the visitor's
 * query (prompt injection must never trigger anything). Register own PHP functions as services with the tag
 * "prosearch.search_function"; functions maintained in the back end are HttpFunction instances.
 */
interface SearchFunctionInterface
{
    /**
     * Unique name for the model (a–z, 0–9, _; at most 64 characters).
     */
    public function getName(): string;

    /**
     * What the function returns and when to use it (read by the model, in English or the site language).
     */
    public function getDescription(): string;

    /**
     * Parameters as JSON schema object ("type": "object", "properties", "required"). Supported property types:
     * string (maxLength, enum, format "date"), integer, number (minimum, maximum) and boolean.
     *
     * @return array<string, mixed>
     */
    public function getParameters(): array;

    /**
     * Heading of the result section in the front end.
     */
    public function getHeading(): string;

    /**
     * Seconds a result for the same arguments is cached (0 = no cache).
     */
    public function getCacheTtl(): int;

    /**
     * @param array<string, mixed> $arguments validated against getParameters()
     *
     * @throws Exception\FunctionException the data source failed (the section is skipped)
     */
    public function execute(array $arguments, FunctionContext $context): FunctionResult;
}
