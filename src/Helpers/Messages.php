<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Helpers;

use Contao\System;

/**
 * Back end messages of the bundle from the language file "ps_messages" (all supported languages).
 */
final class Messages
{
    /**
     * Languages of the back end views (embeddings.js, search-dashboard.js); others fall back to English.
     */
    public const array LANGUAGES = ['de', 'en', 'fr', 'es', 'it'];

    private static bool $loaded = false;

    /**
     * Supported language of the current back end user.
     */
    public static function language(): string
    {
        $language = strtolower(substr((string)($GLOBALS['TL_LANGUAGE'] ?? 'en'), 0, 2));

        return \in_array($language, self::LANGUAGES, true) ? $language : 'en';
    }

    /**
     * Text of $key with sprintf arguments; the key itself if the text is missing.
     */
    public static function get(string $key, string|int|float ...$args): string
    {
        if (!self::$loaded || !isset($GLOBALS['TL_LANG']['ps_messages'])) {
            try {
                System::loadLanguageFile('ps_messages');
            } catch (\Throwable) {
                // no Contao framework (CLI, tests): the key is returned
            }

            self::$loaded = true;
        }

        $text = (string)($GLOBALS['TL_LANG']['ps_messages'][$key] ?? $key);

        return [] === $args ? $text : vsprintf($text, $args);
    }
}
