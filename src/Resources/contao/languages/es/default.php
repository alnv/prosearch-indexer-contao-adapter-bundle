<?php

// Search form and results
$GLOBALS['TL_LANG']['MSC']['didYouMeanLabel'] = '¿Quiso decir ';
$GLOBALS['TL_LANG']['MSC']['searchResultsForLabel'] = 'Resultados para ';
$GLOBALS['TL_LANG']['MSC']['searchResultsCategoriesHeadline'] = 'Categorías';
$GLOBALS['TL_LANG']['MSC']['noSearchResults'] = 'Su búsqueda no ha producido ningún resultado.';
$GLOBALS['TL_LANG']['MSC']['searchResultsCloseButtonLabel'] = 'Cerrar';
$GLOBALS['TL_LANG']['MSC']['searchResultsMoreButton'] = 'Cargar más resultados';
$GLOBALS['TL_LANG']['MSC']['searchButtonLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchInputLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchOpenAiWaitingText'] = 'Un momento, por favor: estamos procesando su solicitud.';

// Accessibility (screen reader texts)
$GLOBALS['TL_LANG']['MSC']['searchInputHiddenLabel'] = 'Término de búsqueda';
$GLOBALS['TL_LANG']['MSC']['searchStatusLoading'] = 'Buscando…';
$GLOBALS['TL_LANG']['MSC']['searchStatusResults'] = '%s resultados para «%s»';
$GLOBALS['TL_LANG']['MSC']['searchStatusResult'] = '1 resultado para «%s»';
$GLOBALS['TL_LANG']['MSC']['searchStatusNoResults'] = 'No hay resultados para «%s»';
$GLOBALS['TL_LANG']['MSC']['searchStatusSuggestions'] = '%s sugerencias disponibles. Use las teclas de flecha para seleccionar una.';
$GLOBALS['TL_LANG']['MSC']['searchStatusSuggestion'] = '1 sugerencia disponible. Use las teclas de flecha para seleccionarla.';
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsLabel'] = 'Sugerencias de búsqueda';
$GLOBALS['TL_LANG']['MSC']['searchResultsListLabel'] = 'Resultados de búsqueda';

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
