<?php

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Helpers;

class Text
{
    /** Keep valid UTF-8 and repair legacy single bytes in PDF text. */
    public static function toValidUtf8(?string $text): string
    {
        $text ??= '';
        if (mb_check_encoding($text, 'UTF-8')) {
            return $text;
        }

        // Match complete UTF-8 characters first, then convert only the unmatched high bytes.
        $fixed = preg_replace_callback(
            '/
                [\xC2-\xDF][\x80-\xBF]
                | \xE0[\xA0-\xBF][\x80-\xBF]
                | [\xE1-\xEC\xEE\xEF][\x80-\xBF]{2}
                | \xED[\x80-\x9F][\x80-\xBF]
                | \xF0[\x90-\xBF][\x80-\xBF]{2}
                | [\xF1-\xF3][\x80-\xBF]{3}
                | \xF4[\x80-\x8F][\x80-\xBF]{2}
                | ([\x80-\xFF])
            /x',
            static fn (array $match): string => isset($match[1]) ? mb_convert_encoding($match[1], 'UTF-8', 'Windows-1252') : $match[0],
            $text,
        );

        return $fixed !== null && mb_check_encoding($fixed, 'UTF-8') ? $fixed : mb_scrub($text, 'UTF-8');
    }

    public static function tokenize($strString): string
    {

        $strString = str_replace(["\r", "\n"], " ", $strString);
        $strString = preg_replace('/\s+/', ' ', $strString);

        return trim($strString);
    }
}