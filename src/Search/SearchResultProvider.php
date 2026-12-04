<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Search;

use Alnv\ProSearchIndexerContaoAdapterBundle\Adapter\Options;
use Alnv\ProSearchIndexerContaoAdapterBundle\Entity\Result;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Categories;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Credentials;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Keyword;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Stats;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Toolkit;
use Contao\FrontendTemplate;
use Contao\ModuleModel;
use Contao\StringUtil;
use Contao\System;

class SearchResultProvider
{
    public function __construct(
        private readonly SearchService     $searchService,
        private readonly IndexNameResolver $indexNameResolver,
        private readonly ?IndexSchemaResolver $schemaResolver = null,
    )
    {
    }

    public function search(array $params, ?object $context = null): array
    {
        $moduleId = (string)($params['module'] ?? '');
        $rootPageId = (string)($params['root'] ?? '');
        [$keywords, $options] = $this->prepare($params);

        $results = [
            'keywords' => $keywords,
            'results' => [],
        ];

        if ('' === $keywords['keyword']) {
            return $results;
        }

        // all credential types are served by the ProSearch proxy (no direct cluster connection)
        if (false !== (new Credentials())->getCredentials()) {
            $results['results'] = $this->searchService->search($keywords, $options, $this->indexNameResolver->getIndexName($rootPageId));
        }

        $hits = $results['results']['hits'] ?? [];
        $results['results']['hits'] = [];

        // the hybrid search found matching chunks: an AI answer can be requested (ChatSettings permitting)
        $results['results']['answerable'] = self::hasChunks($results['results']['searchMode'] ?? '', $hits);

        // cursor for the next page ("load more"), taken before grouping changes the order
        $lastHit = $hits ? $hits[array_key_last($hits)] : [];
        $results['results']['searchAfter'] = implode(',', array_map('strval', (array)($lastHit['sort'] ?? [])));

        $module = '' !== $moduleId ? ModuleModel::findByPk($moduleId) : null;
        $resultTemplate = $module ? ($module->psResultsTemplate ?: 'elasticsearch_result') : 'elasticsearch_result';
        $display = DisplayOptions::fromModule($module);

        if (true === ($params['group'] ?? false)) {
            $results['results']['hits'] = $this->groupHits($hits, (new Categories())->getTranslatedCategories($rootPageId), $keywords, $options, $resultTemplate, $display);
        } else {
            foreach ($hits as $hit) {
                if ($parsed = $this->parseHit($hit, $keywords, $options, $display->summaryLength)) {
                    $results['results']['hits'][] = $this->addTemplate($resultTemplate, $parsed, $display);
                }
            }
        }

        if (isset($results['results']['didYouMean'])) {
            $results['results']['didYouMean'] = array_values(Toolkit::parseDidYouMeanArray($keywords['keyword'], $results['results']['didYouMean']));
        }

        if (!isset($results['results']['autocomplete'])) {
            $results['results']['autocomplete'] = [];
        }

        Stats::setKeyword($keywords, \count($results['results']['hits']), (string)($params['source'] ?? ''), (string)($results['results']['searchMode'] ?? ''));

        if (isset($GLOBALS['TL_HOOKS']['psParseSearchResults']) && \is_array($GLOBALS['TL_HOOKS']['psParseSearchResults'])) {
            foreach ($GLOBALS['TL_HOOKS']['psParseSearchResults'] as $callback) {
                $results = System::importStatic($callback[0])->{$callback[1]}($results, $options, $context ?? $this);
            }
        }

        return $results;
    }

    /**
     * First page of the visible search hits as returned by SearchService (incl. the best chunk of hybrid
     * hits) plus "document" (id, title, url), without templates, statistics or psParseSearchResults hooks.
     * Used by the AI answers.
     *
     * @return array{hits: list<array<string, mixed>>, searchMode: string, options: array<string, mixed>, keywords: array<string, mixed>}
     */
    public function searchHits(array $params): array
    {
        [$keywords, $options] = $this->prepare(['search_after' => ''] + $params);
        $result = ['hits' => [], 'searchMode' => '', 'options' => $options, 'keywords' => $keywords];

        if ('' === $keywords['keyword'] || false === (new Credentials())->getCredentials()) {
            return $result;
        }

        $found = $this->searchService->search($keywords, $options, $this->indexNameResolver->getIndexName((string)($params['root'] ?? '')));
        $hits = [];

        // same visibility rules as the result list (deleted, "doNotShow", protected pages of other member groups)
        foreach ((array)($found['hits'] ?? []) as $hit) {
            $parsed = $this->parseHit($hit, $keywords, $options);

            if ([] === $parsed) {
                continue;
            }

            $hit['document'] = ['id' => (string)$parsed['id'], 'title' => (string)$parsed['title'], 'url' => (string)$parsed['usedUrl']];
            $hits[] = $hit;
        }

        return ['hits' => $hits, 'searchMode' => (string)($found['searchMode'] ?? '')] + $result;
    }

    /**
     * Hits of the hybrid search with at least one chunk text.
     */
    public static function hasChunks(string $searchMode, array $hits): bool
    {
        if (!\in_array($searchMode, [SearchService::SEARCH_HYBRID, SearchService::SEARCH_HYBRID_CACHED], true)) {
            return false;
        }

        foreach ($hits as $hit) {
            if ('' !== trim((string)($hit['chunk']['text'] ?? ''))) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array{0: array<string, mixed>, 1: array<string, mixed>} keywords and search options
     */
    private function prepare(array $params): array
    {
        $categories = $this->normalizeCategories($params['categories'] ?? []);
        $options = $this->getOptions((string)($params['module'] ?? ''), (string)($params['root'] ?? ''));
        $options['search_after'] = (string)($params['search_after'] ?? '');

        if (empty($categories)) {
            $categories = $options['categories'] ?? [];
        }

        return [(new Keyword())->setKeywords((string)($params['query'] ?? ''), ['categories' => $categories]), $options];
    }

    public function autocomplete(array $params): array
    {
        $rootPageId = (string)($params['root'] ?? '');
        $keywords = (new Keyword())->setKeywords((string)($params['query'] ?? ''), ['categories' => $this->normalizeCategories($params['categories'] ?? [])]);

        $results = [
            'keywords' => $keywords,
            'results' => [],
        ];

        if (false !== (new Credentials())->getCredentials()) {
            $results['results'] = $this->searchService->autocomplete($keywords, $this->getOptions((string)($params['module'] ?? ''), $rootPageId), $this->indexNameResolver->getIndexName($rootPageId));
        }

        if (isset($results['results']['didYouMean'])) {
            $results['results']['didYouMean'] = array_values(Toolkit::parseDidYouMeanArray($keywords['keyword'], $results['results']['didYouMean']));
        }

        return $results;
    }

    public function getOptions(string $moduleId, string $rootPageId = ''): array
    {
        $module = '' !== $moduleId ? ModuleModel::findByPk($moduleId) : null;

        $options = new Options();
        $options->setLanguage($module?->psLanguage ?: '');
        $options->setRootPageId($rootPageId);
        $options->setPerPage($module?->perPage ?: 50);
        $options->setAnalyzer();
        $options->setCategories(StringUtil::deserialize($module?->psSearchCategories, true));
        $options->setFuzzy((bool)$module?->fuzzy);
        $options->setOpenDocumentsInBrowser((bool)$module?->psOpenDocumentInBrowser);
        $options->setMinKeywordLength($module?->minKeywordLength ?: 3);
        $options->setDomain($module?->psDomains ?: '');
        $result = $options->getOptions();

        // hybrid search and AI answer per module; searches without module keep the hybrid search
        $result['semantic'] = null === $module || '1' === (string)$module->psSemanticSearch;
        $result['vectorWeight'] = null !== $module ? (string)$module->psVectorWeight : null;
        $result['minScore'] = null !== $module ? (string)$module->psMinScore : null;
        $result['aiAnswer'] = $result['semantic'] && null !== $module && '1' === (string)$module->psAiAnswer;

        // analyze the query like the index was built and filter categories on the exact field
        if (null !== $this->schemaResolver) {
            $schema = $this->schemaResolver->getSchema($this->indexNameResolver->getIndexName($rootPageId), $rootPageId);
            $result['analyzer'] = $schema['analyzer'];
            $result['typesField'] = $schema['typesField'];
        }

        return $result;
    }

    private function groupHits(array $hits, array $labels, array $keywords, array $options, string $resultTemplate, DisplayOptions $display): array
    {
        $byCategory = [];

        foreach ($hits as $hit) {
            $parsed = $this->parseHit($hit, $keywords, $options, $display->summaryLength);

            if (!$parsed) {
                continue;
            }

            $rendered = $this->addTemplate($resultTemplate, $parsed, $display, true);
            $types = array_values(array_unique(array_filter(array_map(static fn($type): string => \is_scalar($type) ? (string)$type : '', (array)($hit['_source']['types'] ?? [])), static fn(string $type): bool => '' !== $type)));

            foreach ($types ?: [''] as $type) {
                $byCategory[$type] ??= [
                    'hits' => [],
                    'label' => '' === $type ? '' : (string)($labels[$type]['label'] ?? $type),
                    'value' => $type,
                ];
                $byCategory[$type]['hits'][] = $rendered;
            }
        }

        $labelCount = array_count_values(array_column($byCategory, 'label'));
        $grouped = [];

        foreach ($byCategory as $type => $group) {
            $key = $labelCount[$group['label']] > 1 && '' !== $type ? $group['label'] . ' (' . $type . ')' : $group['label'];
            $grouped[$key] = $group;
        }

        uksort($grouped, static fn(string $a, string $b): int => strnatcasecmp($a, $b));

        return $grouped;
    }

    private function normalizeCategories(mixed $categories): array
    {
        if (\is_string($categories)) {
            $categories = '' === $categories ? [] : [$categories];
        }

        if (!\is_array($categories)) {
            return [];
        }

        return array_values(array_unique(array_filter(array_map(static fn($value): string => \is_scalar($value) ? Categories::normalize((string)$value) : '', $categories), static fn(string $value): bool => '' !== $value)));
    }

    private function parseHit(array $hit, array $keywords, array $options, int $summaryLength = DisplayOptions::DEFAULT_SUMMARY_LENGTH): array
    {
        $entity = new Result();
        $entity->addHit((string)$hit['_source']['id'], self::highlights($hit), [
            'types' => $hit['_source']['types'] ?? [],
            'score' => $hit['_score'] ?? 0,
            'sort' => $hit['sort'] ?? [],
            'keywords' => $keywords,
            'elasticOptions' => $options,
            'summaryLength' => $summaryLength,
        ]);

        return $entity->getResult() ?: [];
    }

    /**
     * Highlighted fragments of the keyword search; for hits of the vector search without keyword match
     * the beginning of the best matching chunk (plain text, escaped).
     */
    public static function highlights(array $hit): array
    {
        $highlights = array_filter((array)($hit['highlight'] ?? []));

        if ([] !== $highlights) {
            return $highlights;
        }

        $text = trim((string)preg_replace('/\s+/u', ' ', (string)($hit['chunk']['text'] ?? '')));

        if ('' === $text) {
            return [];
        }

        return ['chunk' => [StringUtil::specialchars(mb_strimwidth($text, 0, 250, '…'))]];
    }

    /**
     * Renders the hit template. The display options only change the template data (copy), the hit itself keeps
     * all fields for the psParseSearchResults hooks and the JSON response.
     */
    private function addTemplate(string $template, array $hit, ?DisplayOptions $display = null, bool $grouped = false): array
    {
        $objTemplate = new FrontendTemplate($template);
        $objTemplate->setData(($display ?? new DisplayOptions())->templateData($hit, $grouped));

        $hit['template'] = System::getContainer()->get('contao.insert_tag.parser')->replaceInline($objTemplate->parse());

        return $hit;
    }
}
