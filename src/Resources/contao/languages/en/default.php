<?php

// Search form and results
$GLOBALS['TL_LANG']['MSC']['didYouMeanLabel'] = 'Did you mean ';
$GLOBALS['TL_LANG']['MSC']['searchResultsForLabel'] = 'Results for ';
$GLOBALS['TL_LANG']['MSC']['searchResultsCategoriesHeadline'] = 'Categories';
$GLOBALS['TL_LANG']['MSC']['noSearchResults'] = 'Your search did not return any results.';
$GLOBALS['TL_LANG']['MSC']['searchResultsCloseButtonLabel'] = 'Close';
$GLOBALS['TL_LANG']['MSC']['searchResultsMoreButton'] = 'Load more results';
$GLOBALS['TL_LANG']['MSC']['searchButtonLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchInputLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchOpenAiWaitingText'] = 'One moment, please – we are processing your request.';

// Accessibility (screen reader texts)
$GLOBALS['TL_LANG']['MSC']['searchInputHiddenLabel'] = 'Search term';
$GLOBALS['TL_LANG']['MSC']['searchStatusLoading'] = 'Searching …';
$GLOBALS['TL_LANG']['MSC']['searchStatusResults'] = '%s results for “%s”';
$GLOBALS['TL_LANG']['MSC']['searchStatusResult'] = '1 result for “%s”';
$GLOBALS['TL_LANG']['MSC']['searchStatusNoResults'] = 'No results for “%s”';
$GLOBALS['TL_LANG']['MSC']['searchStatusSuggestions'] = '%s suggestions available. Use the arrow keys to select one.';
$GLOBALS['TL_LANG']['MSC']['searchStatusSuggestion'] = '1 suggestion available. Use the arrow keys to select it.';
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsLabel'] = 'Search suggestions';
$GLOBALS['TL_LANG']['MSC']['searchResultsListLabel'] = 'Search results';

$GLOBALS['TL_LANG']['MSC']['searchButtonIcon'] = '/bundles/alnvprosearchindexercontaoadapter/search-icon.svg';
$GLOBALS['TL_LANG']['MSC']['searchButtonLoadingIcon'] = '/system/themes/flexible/icons/loading.svg';

// Analyzer options (technical names, identical in all languages)
$GLOBALS['TL_LANG']['MSC']['psAnalyzer'] = [
    'contao' => 'whitespace',
    'german' => 'lowercase//german_stopwords//german_stemmer',
    'english' => 'lowercase//english_stopwords//english_stemmer',
    'standard' => 'Elasticsearch//Standard',
    'lowercase' => 'Elasticsearch//lowercase',
    'whitespace' => 'Elasticsearch//Whitespace',
    'keyword' => 'Elasticsearch//Keyword',
    'stop' => 'Elasticsearch//Stop',
    'simple' => 'Elasticsearch//Simple',
    'french' => 'lowercase//french_stopwords//french_stemmer'
];
