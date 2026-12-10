<?php

// Legends
$GLOBALS['TL_LANG']['tl_module']['search_legend'] = 'Search settings';
$GLOBALS['TL_LANG']['tl_module']['toggle_legend'] = 'Search button';
$GLOBALS['TL_LANG']['tl_module']['display_legend'] = 'Display of the search results';
$GLOBALS['TL_LANG']['tl_module']['ai_legend'] = 'Semantic search and AI';
$GLOBALS['TL_LANG']['tl_module']['style_legend'] = 'Style sheets';

// Search
$GLOBALS['TL_LANG']['tl_module']['psLanguage'] = ['Language (ISO 639)', 'Language of the searched documents, e.g. “en”. It must match the language set in the site structure. Empty = language of the current page.'];
$GLOBALS['TL_LANG']['tl_module']['psDomains'] = ['Domains', 'Domains to be searched. Separate several domains with commas.'];
$GLOBALS['TL_LANG']['tl_module']['psSearchCategories'] = ['Categories', 'The search only returns the selected categories, in this order. No selection = all categories.'];
$GLOBALS['TL_LANG']['tl_module']['psAutoCompletionType'] = ['Type of suggestions', '“Word completion” suggests search terms, “Search results” shows matching pages directly.'];
$GLOBALS['TL_LANG']['tl_module']['psReference'] = [];
$GLOBALS['TL_LANG']['tl_module']['psReference']['simple'] = ['Word completion', 'Suggest search terms'];
$GLOBALS['TL_LANG']['tl_module']['psReference']['advanced'] = ['Search results', 'Suggest matching pages directly'];
$GLOBALS['TL_LANG']['tl_module']['psOpenDocumentInBrowser'] = ['Open documents in the browser', 'Show PDFs and other files in the browser instead of downloading them.'];

// Search button
$GLOBALS['TL_LANG']['tl_module']['psSearchToggle'] = ['Show the search bar only after a click on the search button', 'The module first shows only a search button (magnifier); a click opens the search bar. After a search it is already open. Without JavaScript the search bar is always visible.'];
$GLOBALS['TL_LANG']['tl_module']['psToggleStyle'] = ['Display', 'How the search bar opens.'];
$GLOBALS['TL_LANG']['tl_module']['psToggleStyleOptions'] = [
    'inline' => 'Inline (opens next to or below the button, e.g. in the header)',
    'overlay' => 'Overlay (layer above the page, full screen on mobile)',
];
$GLOBALS['TL_LANG']['tl_module']['psToggleLabel'] = ['Button label', 'Visible text next to the magnifier. Empty = magnifier only (“Open search” is then for screen readers only).'];
$GLOBALS['TL_LANG']['tl_module']['psToggleCloseOutside'] = ['Close on click outside', 'Inline: a click outside or on the dimmed background closes the search bar and the results; the search term is kept. Overlay: a click on the dimmed background closes the layer.'];

// Display of the results
$GLOBALS['TL_LANG']['tl_module']['psShowImage'] = ['Show image', 'Show the image or file icon of the results.'];
$GLOBALS['TL_LANG']['tl_module']['psImageSize'] = ['Image size', 'Empty = the image is output in its original size.'];
$GLOBALS['TL_LANG']['tl_module']['psResultText'] = ['Text of the results', 'Text below the title. The excerpt shows where the search term was found; without a match, the beginning of the description.'];
$GLOBALS['TL_LANG']['tl_module']['psResultTextOptions'] = [
    'summary' => 'Excerpt with matches',
    'description' => 'Description',
    'both' => 'Description and excerpt',
    'none' => 'No text',
];
$GLOBALS['TL_LANG']['tl_module']['psSummaryLength'] = ['Excerpt length', 'Maximum number of characters (default: 250).'];
$GLOBALS['TL_LANG']['tl_module']['psShowDocType'] = ['Show file type', 'Show the file type of documents (e.g. PDF) next to the title.'];
$GLOBALS['TL_LANG']['tl_module']['psHideElements'] = ['Hide elements', 'These elements are not shown. “Load more” always appears when there are further results (number per page: “Items per page”).'];
$GLOBALS['TL_LANG']['tl_module']['psHideElementsOptions'] = [
    'url' => 'URL of the results',
    'status' => 'Number of results (“x results for …”; the screen reader announcement remains)',
    'didYouMean' => '“Did you mean …”',
    'categoryFilter' => 'Category filter',
    'groupHeadings' => 'Category group headings (one continuous list)',
];
$GLOBALS['TL_LANG']['tl_module']['psResultsTemplate'] = ['Search result template', 'Template of a single search result (default: elasticsearch_result).'];
$GLOBALS['TL_LANG']['tl_module']['psPreventCssLoading'] = ['Do not load CSS files', 'Do not include the bundled style sheets, e.g. if the theme styles the search itself.'];

// Semantic search and AI
$GLOBALS['TL_LANG']['tl_module']['psSemanticSearch'] = ['Use semantic search', 'Combines the full-text search with a search by meaning (AI cloud, set up under “Credentials”). Without setup the module keeps searching the full text only. Search queries are sent to the AI cloud.'];
$GLOBALS['TL_LANG']['tl_module']['psVectorWeight'] = ['Weight of the meaning search', 'Share of the search by meaning in the combined score (0–1). Empty = default 0.7, the full-text search then gets 0.3.'];
$GLOBALS['TL_LANG']['tl_module']['psMinScore'] = ['Minimum score (optional)', 'Results below this combined score (0–1) are hidden, e.g. 0.2. Empty = no limit.'];
$GLOBALS['TL_LANG']['tl_module']['psAiAnswer'] = ['Show AI answer', 'An AI answer based on the matching text passages appears above the search results, with sources and thumbs up/down. The query and the passages are sent to the AI cloud (processed in the EU) – please mention this in the privacy policy. The costs are deducted from the credit.'];
$GLOBALS['TL_LANG']['tl_module']['psFunctions'] = ['Data sources', 'For each search query the AI decides whether one of these data sources is queried; its results appear in a separate section. Requires the AI answer key of the credentials, not the semantic search. Search queries are sent to the AI cloud.'];
