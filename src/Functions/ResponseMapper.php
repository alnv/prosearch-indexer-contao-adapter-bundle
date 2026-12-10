<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Functions;

/**
 * Maps a JSON response to result items with simple paths ("data.items", "links.0.href"). Values become plain
 * text; URLs and images are only accepted as http(s) or as path of the website.
 */
final class ResponseMapper
{
    public const int TEXT_LENGTH = 300;

    /**
     * @param array{items?: string, title?: string, url?: string, text?: string, image?: string, date?: string, base?: string} $mapping
     *
     * @return list<FunctionResultItem>
     */
    public function map(mixed $data, array $mapping, int $maxItems): array
    {
        $list = '' === trim((string)($mapping['items'] ?? '')) ? $data : self::get($data, (string)$mapping['items']);

        if (!\is_array($list)) {
            return [];
        }

        // a single object instead of a list
        if (!array_is_list($list)) {
            $list = [$list];
        }

        $items = [];

        foreach ($list as $entry) {
            $title = self::text(self::get($entry, (string)($mapping['title'] ?? 'title')), 200);

            if ('' === $title) {
                continue;
            }

            $base = (string)($mapping['base'] ?? '');

            $items[] = new FunctionResultItem(
                $title,
                self::url(self::get($entry, (string)($mapping['url'] ?? 'url')), $base),
                self::text(self::get($entry, (string)($mapping['text'] ?? '')), self::TEXT_LENGTH),
                self::url(self::get($entry, (string)($mapping['image'] ?? '')), $base, false),
                self::text(self::get($entry, (string)($mapping['date'] ?? '')), 50),
            );

            if (\count($items) >= $maxItems) {
                break;
            }
        }

        return $items;
    }

    public static function get(mixed $data, string $path): mixed
    {
        $path = trim($path);

        if ('' === $path) {
            return null;
        }

        foreach (explode('.', $path) as $key) {
            if (\is_array($data) && \array_key_exists($key, $data)) {
                $data = $data[$key];
            } elseif (\is_array($data) && ctype_digit($key) && \array_key_exists((int)$key, $data)) {
                $data = $data[(int)$key];
            } else {
                return null;
            }
        }

        return $data;
    }

    private static function text(mixed $value, int $length): string
    {
        if (\is_array($value)) {
            $value = implode(', ', array_filter($value, 'is_scalar'));
        }

        if (!\is_scalar($value)) {
            return '';
        }

        $text = trim((string)preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string)$value), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        return mb_strimwidth($text, 0, $length, '…');
    }

    private static function url(mixed $value, string $base, bool $allowRelative = true): string
    {
        if (!\is_string($value) || '' === ($value = trim($value))) {
            return '';
        }

        // umlauts and spaces in paths ("Faust._Eine_Tragödie"): percent-encoded, otherwise no valid URL
        $value = (string)preg_replace_callback('/[^\x21-\x7E]/u', static fn(array $m): string => rawurlencode($m[0]), $value);

        if (preg_match('#^https?://#i', $value)) {
            return filter_var($value, FILTER_VALIDATE_URL) ? $value : '';
        }

        // other schemes (javascript:, data:, mailto: …) and protocol-relative URLs ("//host")
        if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $value) || str_starts_with($value, '//')) {
            return '';
        }

        if ('' !== $base && preg_match('#^https?://#i', $base)) {
            $value = rtrim($base, '/') . '/' . ltrim($value, '/');

            return filter_var($value, FILTER_VALIDATE_URL) ? $value : '';
        }

        // path of the own website (no "//host", no "javascript:")
        return $allowRelative && str_starts_with($value, '/') && !str_starts_with($value, '//') ? $value : '';
    }
}
