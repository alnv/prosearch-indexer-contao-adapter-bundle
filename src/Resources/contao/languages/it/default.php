<?php

// Search form and results
$GLOBALS['TL_LANG']['MSC']['didYouMeanLabel'] = 'Forse cercavi ';
$GLOBALS['TL_LANG']['MSC']['searchResultsForLabel'] = 'Risultati per ';
$GLOBALS['TL_LANG']['MSC']['searchResultsCategoriesHeadline'] = 'Categorie';
$GLOBALS['TL_LANG']['MSC']['noSearchResults'] = 'La ricerca non ha prodotto alcun risultato.';
$GLOBALS['TL_LANG']['MSC']['searchResultsCloseButtonLabel'] = 'Chiudi';
$GLOBALS['TL_LANG']['MSC']['searchResultsMoreButton'] = 'Carica altri risultati';
$GLOBALS['TL_LANG']['MSC']['searchButtonLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchInputLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchOpenAiWaitingText'] = 'Un momento, per favore: stiamo elaborando la sua richiesta.';

// Accessibility (screen reader texts)
$GLOBALS['TL_LANG']['MSC']['searchInputHiddenLabel'] = 'Termine di ricerca';
$GLOBALS['TL_LANG']['MSC']['searchStatusLoading'] = 'Ricerca in corso…';
$GLOBALS['TL_LANG']['MSC']['searchStatusResults'] = '%s risultati per «%s»';
$GLOBALS['TL_LANG']['MSC']['searchStatusResult'] = '1 risultato per «%s»';
$GLOBALS['TL_LANG']['MSC']['searchStatusNoResults'] = 'Nessun risultato per «%s»';
$GLOBALS['TL_LANG']['MSC']['searchStatusSuggestions'] = '%s suggerimenti disponibili. Utilizzare i tasti freccia per selezionarne uno.';
$GLOBALS['TL_LANG']['MSC']['searchStatusSuggestion'] = '1 suggerimento disponibile. Utilizzare i tasti freccia per selezionarlo.';
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsLabel'] = 'Suggerimenti di ricerca';
$GLOBALS['TL_LANG']['MSC']['searchResultsListLabel'] = 'Risultati della ricerca';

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
