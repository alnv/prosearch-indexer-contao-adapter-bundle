<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Functions;

use Contao\Config;
use Contao\Date;
use Contao\FrontendTemplate;
use Contao\StringUtil;

/**
 * Result section of a data source (template ps_search_functions). All values are escaped here, the
 * template outputs them as they are.
 */
class FunctionResultRenderer
{
    public const string TEMPLATE = 'ps_search_functions';

    public function render(FunctionResult $result, string $idPrefix, string $template = self::TEMPLATE, string $clickToken = ''): string
    {
        $items = [];

        foreach ($result->items as $item) {
            $items[] = [
                'title' => StringUtil::specialchars($item->title),
                'url' => StringUtil::specialchars($item->url),
                'text' => StringUtil::specialchars($item->text),
                'image' => StringUtil::specialchars($item->image),
                'date' => StringUtil::specialchars(self::formatDate($item->date)),
                'datetime' => StringUtil::specialchars(self::isoDate($item->date)),
                'meta' => array_combine(array_map(static fn($label): string => StringUtil::specialchars((string)$label), array_keys($item->meta)), array_map(static fn(string $value): string => StringUtil::specialchars($value), $item->meta)),
                'external' => '' !== $item->url && preg_match('#^https?://#i', $item->url) && parse_url($item->url, PHP_URL_HOST) !== ($_SERVER['HTTP_HOST'] ?? null),
            ];
        }

        $objTemplate = new FrontendTemplate($template ?: self::TEMPLATE);
        $objTemplate->setData([
            'id' => preg_replace('/[^A-Za-z0-9_-]/', '', $idPrefix) . '_functions',
            'heading' => StringUtil::specialchars($result->heading),
            'function' => StringUtil::specialchars($result->function),
            // signed id of the statistics row: clicks on the links are counted with it
            'clickToken' => preg_match('/^\d+\.[a-f0-9]{32}$/', $clickToken) ? $clickToken : '',
            'items' => $items,
            'count' => \count($items),
            'countLabel' => StringUtil::specialchars(\sprintf($GLOBALS['TL_LANG']['MSC']['searchFunctionsCount'] ?? '%s entries', \count($items))),
            'newWindowLabel' => StringUtil::specialchars($GLOBALS['TL_LANG']['MSC']['searchResultNewWindow'] ?? '(opens in a new window)'),
        ]);

        return $objTemplate->parse();
    }

    /**
     * ISO dates (2026-12-20, 2026-12-20T19:30:00+01:00) in the date format of the website, others unchanged.
     */
    public static function formatDate(string $value): string
    {
        $value = trim($value);

        if (!preg_match('/^\d{4}-\d{2}-\d{2}([T ]\d{2}:\d{2})?/', $value, $match)) {
            return $value;
        }

        $time = strtotime($value);

        if (false === $time) {
            return $value;
        }

        return Date::parse(isset($match[1]) ? (string)Config::get('datimFormat') : (string)Config::get('dateFormat'), $time);
    }

    private static function isoDate(string $value): string
    {
        $time = preg_match('/^\d{4}-\d{2}-\d{2}/', trim($value)) ? strtotime(trim($value)) : false;

        return false === $time ? '' : date(str_contains($value, ':') ? 'c' : 'Y-m-d', $time);
    }
}
