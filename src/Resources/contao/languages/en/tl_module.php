<?php

// Legends
$GLOBALS['TL_LANG']['tl_module']['search_legend'] = 'Search settings';
$GLOBALS['TL_LANG']['tl_module']['style_legend'] = 'Style settings';

// Fields
$GLOBALS['TL_LANG']['tl_module']['psLanguage'] = ['Language (ISO 639)', 'Which language should be searched? It has to match the language set in the site structure. Empty = language of the current page.'];
$GLOBALS['TL_LANG']['tl_module']['psDomains'] = ['Domains', 'Domains that can be searched. Separate several domains with commas.'];
$GLOBALS['TL_LANG']['tl_module']['psSearchCategories'] = ['Categories', 'The search only returns the selected categories, in this order. No selection = all categories.'];
$GLOBALS['TL_LANG']['tl_module']['psAutoCompletionType'] = ['Type of suggestions', '"Word completion" suggests search terms, "Search results" shows matching pages directly.'];
$GLOBALS['TL_LANG']['tl_module']['psOpenDocumentInBrowser'] = ['Open documents in the browser', 'Show PDFs and other files in the browser instead of downloading them.'];
$GLOBALS['TL_LANG']['tl_module']['psPreventCssLoading'] = ['Do not load CSS files', 'Do not include the bundled style sheets, e.g. if the theme styles the search itself.'];
$GLOBALS['TL_LANG']['tl_module']['psResultsTemplate'] = ['Search result template', 'Template of a single search result (default: elasticsearch_result).'];

// References
$GLOBALS['TL_LANG']['tl_module']['psReference'] = [];
$GLOBALS['TL_LANG']['tl_module']['psReference']['simple'] = ['Word completion', 'Suggest search terms'];
$GLOBALS['TL_LANG']['tl_module']['psReference']['advanced'] = ['Search results', 'Suggest matching pages directly'];
$GLOBALS['TL_LANG']['tl_module']['ai_legend'] = 'Semantic search and AI answer';
$GLOBALS['TL_LANG']['tl_module']['psSemanticSearch'] = ['Use semantic search', 'Combines full text (BM25) and vector search with embeddings (bluebot AI Cloud, set up in "Credentials"). Without embeddings the module keeps searching the full text only. Search queries are sent to bluebot.'];
$GLOBALS['TL_LANG']['tl_module']['psVectorWeight'] = ['Vector weight', 'Share of the vector search in the combined score (0–1, empty = default 0.7 → BM25 0.3).'];
$GLOBALS['TL_LANG']['tl_module']['psMinScore'] = ['Minimum score (optional)', 'Hits below this combined score (0–1) are hidden, e.g. 0.2. Empty = no limit.'];
$GLOBALS['TL_LANG']['tl_module']['psAiAnswer'] = ['Show AI answer', 'An AI answer (gpt-oss-120b via bluebot AI Cloud, OVHcloud EU) based on the matching text passages is shown above the results, with sources and thumbs up/down. The query and the passages are sent to bluebot (update the privacy policy); the costs are charged to the ProSearch wallet.'];

$GLOBALS['TL_LANG']['tl_module']['toggle_legend'] = 'Search button';
$GLOBALS['TL_LANG']['tl_module']['display_legend'] = 'Display of the search results';
$GLOBALS['TL_LANG']['tl_module']['psSearchToggle'] = ['Show the search bar after a click on the search button', 'The module first shows a search button (magnifier) only. A click opens the search bar. After a search it is already open. Without JavaScript the search bar is always visible.'];
$GLOBALS['TL_LANG']['tl_module']['psToggleStyle'] = ['Style', 'How the search bar opens.'];
$GLOBALS['TL_LANG']['tl_module']['psToggleStyleOptions'] = ['inline' => 'Inline (opens next to/below the button, e.g. in the header)', 'overlay' => 'Overlay (layer above the page, full screen on mobile)'];
$GLOBALS['TL_LANG']['tl_module']['psToggleLabel'] = ['Button label', 'Visible text next to the magnifier. Empty: magnifier only ("Open search" is then for screen readers only).'];
$GLOBALS['TL_LANG']['tl_module']['psToggleCloseOutside'] = ['Close on click outside', 'Inline: closes the search bar and the results on a click outside or on the dimmed background. The search term is kept. Overlay: a click on the dimmed background closes the layer.'];
$GLOBALS['TL_LANG']['tl_module']['psShowImage'] = ['Show image', 'Show the image or file icon of the hits.'];
$GLOBALS['TL_LANG']['tl_module']['psImageSize'] = ['Image size', 'Empty: the image is output as before.'];
$GLOBALS['TL_LANG']['tl_module']['psResultText'] = ['Text of the hits', 'Which text is shown below the title. The excerpt shows where the search term was found; without a match it is the beginning of the description.'];
$GLOBALS['TL_LANG']['tl_module']['psResultTextOptions'] = ['summary' => 'Excerpt with search matches', 'description' => 'Description', 'both' => 'Description and excerpt', 'none' => 'No text'];
$GLOBALS['TL_LANG']['tl_module']['psSummaryLength'] = ['Excerpt length', 'Maximum number of characters (default: 250).'];
$GLOBALS['TL_LANG']['tl_module']['psShowDocType'] = ['Show file type', 'Show the file type of documents (e.g. PDF) next to the title.'];
$GLOBALS['TL_LANG']['tl_module']['psHideElements'] = ['Hide elements', 'These elements are not shown. "Load more" is always shown when there are more pages (page size: "Items per page").'];
$GLOBALS['TL_LANG']['tl_module']['psHideElementsOptions'] = ['url' => 'URL of the hits', 'status' => 'Number of results ("x results for …"; the screen reader announcement stays)', 'didYouMean' => '"Did you mean …"', 'categoryFilter' => 'Category filter', 'groupHeadings' => 'Category group headings (one continuous list)'];
$GLOBALS['TL_LANG']['tl_module']['psFunctions'] = ['Data sources', 'The AI decides per search query whether one of these data sources is queried; its results are shown in an own section. Needs the bluebot chat key (credentials), works without semantic search too. Search queries are sent to bluebot.'];
