<?php

$GLOBALS['TL_LANG']['tl_module']['search_legend'] = 'Search settings';
$GLOBALS['TL_LANG']['tl_module']['style_legend'] = 'Appearance';
$GLOBALS['TL_LANG']['tl_module']['open_ai_legend'] = 'OpenAI settings';

$GLOBALS['TL_LANG']['tl_module']['psSearchCategories'] = ['Categories', 'The search only returns results from the selected categories. Without a selection, all categories are searched.'];
$GLOBALS['TL_LANG']['tl_module']['psAutoCompletionType'] = ['Type of suggestions', 'Defines whether word completions or search results are suggested while typing.'];
$GLOBALS['TL_LANG']['tl_module']['psResultsTemplate'] = ['Result template', 'The template used to render a single search result.'];
$GLOBALS['TL_LANG']['tl_module']['psAnalyzer'] = ['Search analyzer', 'The analyzer used to process the search query.'];
$GLOBALS['TL_LANG']['tl_module']['psOpenDocumentInBrowser'] = ['Open documents in the browser', 'Files such as PDFs are displayed in the browser instead of being downloaded.'];
$GLOBALS['TL_LANG']['tl_module']['psDomains'] = ['Domains', 'The domains to search. Separate multiple domains with commas.'];
$GLOBALS['TL_LANG']['tl_module']['psUseRichSnippets'] = ['Use rich snippets', 'Show structured data (e.g. FAQ) in the search results.'];
$GLOBALS['TL_LANG']['tl_module']['psLanguage'] = ['Language (ISO 639)', 'The language to search in. It must match the language of the website root in the site structure.'];
$GLOBALS['TL_LANG']['tl_module']['psPreventCssLoading'] = ['Do not load CSS files', 'Do not include the bundled stylesheets, e.g. if the theme provides its own styles.'];

$GLOBALS['TL_LANG']['tl_module']['psOpenAssistant'] = ['Assistant', 'Make sure the assistant uses a vector store containing the Elasticsearch documents.'];
$GLOBALS['TL_LANG']['tl_module']['psUseOpenAi'] = ['Use OpenAI', 'If Elasticsearch does not return suitable results, OpenAI answers the query.'];
$GLOBALS['TL_LANG']['tl_module']['psOpenAiRelevance'] = ['Relevance threshold', 'OpenAI steps in at or below this relevance score. With a value of 40, for example, OpenAI is used when the Elasticsearch results have a relevance score of 40 or less. This way OpenAI is only used for less relevant results.'];

$GLOBALS['TL_LANG']['tl_module']['psReference'] = [];
$GLOBALS['TL_LANG']['tl_module']['psReference']['simple'] = ['Word completion', ''];
$GLOBALS['TL_LANG']['tl_module']['psReference']['advanced'] = ['Search results', ''];
