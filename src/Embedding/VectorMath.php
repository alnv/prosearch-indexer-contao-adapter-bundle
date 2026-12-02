<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Embedding;

/**
 * Helpers for embedding vectors: Matryoshka truncation with L2 renormalization, binary float32
 * storage and rounding for the JSON transfer.
 */
final class VectorMath
{
    /**
     * Keeps the first $dimensions values and normalizes the result to length 1 (allowed for
     * Matryoshka models such as Qwen3-Embedding; identical to the server side "dimensions" parameter).
     *
     * @param list<float> $vector
     *
     * @return list<float>
     */
    public static function truncate(array $vector, int $dimensions): array
    {
        if (\count($vector) < $dimensions) {
            throw new \LengthException(\sprintf('The vector has %d values, %d are required.', \count($vector), $dimensions));
        }

        return self::normalize(\array_slice($vector, 0, $dimensions));
    }

    /**
     * @param list<float> $vector
     *
     * @return list<float>
     */
    public static function normalize(array $vector): array
    {
        $norm = sqrt(array_sum(array_map(static fn(float $v): float => $v * $v, $vector)));

        if ($norm <= 0.0) {
            return array_values($vector);
        }

        return array_values(array_map(static fn(float $v): float => $v / $norm, $vector));
    }

    /**
     * Little-endian float32 (4 bytes per value).
     *
     * @param list<float> $vector
     */
    public static function pack(array $vector): string
    {
        return pack('g*', ...$vector);
    }

    /**
     * @return list<float>
     */
    public static function unpack(string $binary): array
    {
        if ('' === $binary || 0 !== \strlen($binary) % 4) {
            return [];
        }

        return array_values(unpack('g*', $binary));
    }

    /**
     * Rounded values for the JSON payload (7 decimals keep the float32 precision of OpenSearch).
     *
     * @param list<float> $vector
     *
     * @return list<float>
     */
    public static function round(array $vector, int $precision = 7): array
    {
        return array_map(static fn(float $v): float => round($v, $precision), $vector);
    }
}
