<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Functions;

use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\Exception\InvalidArgumentsException;

/**
 * Checks the arguments chosen by the model against the parameter schema of a function. Only flat values are
 * supported (string, integer, number, boolean); unknown properties are dropped, empty optional values
 * removed. Nothing the model invents outside the schema ever reaches a data source.
 */
final class ArgumentValidator
{
    public const int DEFAULT_MAX_LENGTH = 200;
    public const array TYPES = ['string', 'integer', 'number', 'boolean'];

    /**
     * @param array<string, mixed> $schema    JSON schema object of the function
     * @param array<string, mixed> $arguments decoded arguments of the tool call
     *
     * @return array<string, string|int|float|bool>
     *
     * @throws InvalidArgumentsException
     */
    public function validate(array $schema, array $arguments): array
    {
        $properties = (array)($schema['properties'] ?? []);
        $required = array_map('strval', (array)($schema['required'] ?? []));
        $valid = [];

        foreach ($properties as $name => $definition) {
            $name = (string)$name;
            $definition = (array)$definition;
            $value = $arguments[$name] ?? null;

            if (null === $value || (\is_string($value) && '' === trim($value))) {
                if (\in_array($name, $required, true)) {
                    throw new InvalidArgumentsException(\sprintf('The argument "%s" is required.', $name));
                }

                continue;
            }

            $valid[$name] = $this->value($name, $definition, $value);
        }

        return $valid;
    }

    /**
     * Normalises a parameter schema (back end definition or PHP function) to the supported subset.
     *
     * @param array<string, mixed> $schema
     *
     * @return array{type: string, properties: array<string, array<string, mixed>>, required: list<string>, additionalProperties: false}
     */
    public static function normalizeSchema(array $schema): array
    {
        $properties = [];

        foreach ((array)($schema['properties'] ?? []) as $name => $definition) {
            $definition = (array)$definition;
            $type = (string)($definition['type'] ?? 'string');

            if (!preg_match('/^[A-Za-z][A-Za-z0-9_]{0,63}$/', (string)$name) || !\in_array($type, self::TYPES, true)) {
                continue;
            }

            $properties[$name] = array_intersect_key($definition, array_flip(['type', 'description', 'enum', 'format', 'minimum', 'maximum', 'maxLength']));
        }

        $required = array_values(array_filter(array_map('strval', (array)($schema['required'] ?? [])), static fn(string $name): bool => isset($properties[$name])));

        return ['type' => 'object', 'properties' => $properties ?: new \stdClass(), 'required' => $required, 'additionalProperties' => false];
    }

    private function value(string $name, array $definition, mixed $value): string|int|float|bool
    {
        $type = (string)($definition['type'] ?? 'string');

        switch ($type) {
            case 'boolean':
                $bool = \is_bool($value) ? $value : filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

                if (null === $bool) {
                    throw new InvalidArgumentsException(\sprintf('The argument "%s" must be a boolean.', $name));
                }

                return $bool;

            case 'integer':
            case 'number':
                if (!is_numeric($value) || ('integer' === $type && (float)$value !== (float)(int)$value)) {
                    throw new InvalidArgumentsException(\sprintf('The argument "%s" must be a %s.', $name, $type));
                }

                $number = 'integer' === $type ? (int)$value : (float)$value;

                if ((isset($definition['minimum']) && $number < $definition['minimum']) || (isset($definition['maximum']) && $number > $definition['maximum'])) {
                    throw new InvalidArgumentsException(\sprintf('The argument "%s" is out of range.', $name));
                }

                return $number;

            case 'string':
                if (!\is_scalar($value)) {
                    throw new InvalidArgumentsException(\sprintf('The argument "%s" must be a string.', $name));
                }

                // no control characters, no line breaks: the value ends up in URLs and JSON bodies
                $string = trim((string)preg_replace('/[\x00-\x1F\x7F]+/u', ' ', (string)$value));
                $maxLength = (int)($definition['maxLength'] ?? self::DEFAULT_MAX_LENGTH);

                if (mb_strlen($string) > max(1, min(1000, $maxLength))) {
                    throw new InvalidArgumentsException(\sprintf('The argument "%s" is too long.', $name));
                }

                if (isset($definition['enum']) && \is_array($definition['enum'])) {
                    $enum = array_map('strval', $definition['enum']);
                    $match = array_values(array_filter($enum, static fn(string $option): bool => 0 === strcasecmp($option, $string)));

                    if ([] === $match) {
                        throw new InvalidArgumentsException(\sprintf('The argument "%s" must be one of: %s.', $name, implode(', ', $enum)));
                    }

                    return $match[0];
                }

                if ('date' === ($definition['format'] ?? null)) {
                    $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $string);

                    if (false === $date || $date->format('Y-m-d') !== $string) {
                        throw new InvalidArgumentsException(\sprintf('The argument "%s" must be a date (YYYY-MM-DD).', $name));
                    }
                }

                return $string;
        }

        throw new InvalidArgumentsException(\sprintf('The argument "%s" has an unsupported type.', $name));
    }
}
