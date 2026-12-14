<?php

// Search form and results
$GLOBALS['TL_LANG']['MSC']['didYouMeanLabel'] = 'Meinten Sie ';
$GLOBALS['TL_LANG']['MSC']['searchResultsForLabel'] = 'Ergebnisse für ';
$GLOBALS['TL_LANG']['MSC']['searchResultsCategoriesHeadline'] = 'Kategorien';
$GLOBALS['TL_LANG']['MSC']['noSearchResults'] = 'Zu Ihrer Suche wurden keine Ergebnisse gefunden.';
$GLOBALS['TL_LANG']['MSC']['searchResultsCloseButtonLabel'] = 'Schließen';
$GLOBALS['TL_LANG']['MSC']['searchResultsMoreButton'] = 'Weitere Ergebnisse laden';
$GLOBALS['TL_LANG']['MSC']['searchButtonLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchInputLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchOpenAiWaitingText'] = 'Einen Moment bitte – Ihre Anfrage wird bearbeitet.';

// Accessibility (screen reader texts)
$GLOBALS['TL_LANG']['MSC']['searchInputHiddenLabel'] = 'Suchbegriff';
$GLOBALS['TL_LANG']['MSC']['searchStatusLoading'] = 'Suche läuft …';
$GLOBALS['TL_LANG']['MSC']['searchStatusResults'] = '%s Ergebnisse für „%s“';
$GLOBALS['TL_LANG']['MSC']['searchStatusResult'] = '1 Ergebnis für „%s“';
$GLOBALS['TL_LANG']['MSC']['searchStatusNoResults'] = 'Keine Ergebnisse für „%s“';
$GLOBALS['TL_LANG']['MSC']['searchStatusSuggestions'] = '%s Vorschläge verfügbar. Mit den Pfeiltasten auswählen.';
$GLOBALS['TL_LANG']['MSC']['searchStatusSuggestion'] = '1 Vorschlag verfügbar. Mit den Pfeiltasten auswählen.';
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsLabel'] = 'Suchvorschläge';
$GLOBALS['TL_LANG']['MSC']['searchResultsListLabel'] = 'Suchergebnisse';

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
