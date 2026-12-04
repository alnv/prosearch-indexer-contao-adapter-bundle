<?php

// Search form and results
$GLOBALS['TL_LANG']['MSC']['didYouMeanLabel'] = 'Vouliez-vous dire ';
$GLOBALS['TL_LANG']['MSC']['searchResultsForLabel'] = 'Résultats pour ';
$GLOBALS['TL_LANG']['MSC']['searchResultsCategoriesHeadline'] = 'Catégories';
$GLOBALS['TL_LANG']['MSC']['noSearchResults'] = 'Votre recherche n’a donné aucun résultat.';
$GLOBALS['TL_LANG']['MSC']['searchResultsCloseButtonLabel'] = 'Fermer';
$GLOBALS['TL_LANG']['MSC']['searchResultsMoreButton'] = 'Afficher plus de résultats';
$GLOBALS['TL_LANG']['MSC']['searchButtonLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchInputLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchOpenAiWaitingText'] = 'Un instant, s’il vous plaît – votre demande est en cours de traitement.';

// Accessibility (screen reader texts)
$GLOBALS['TL_LANG']['MSC']['searchInputHiddenLabel'] = 'Terme de recherche';
$GLOBALS['TL_LANG']['MSC']['searchStatusLoading'] = 'Recherche en cours…';
$GLOBALS['TL_LANG']['MSC']['searchStatusResults'] = '%s résultats pour « %s »';
$GLOBALS['TL_LANG']['MSC']['searchStatusResult'] = '1 résultat pour « %s »';
$GLOBALS['TL_LANG']['MSC']['searchStatusNoResults'] = 'Aucun résultat pour « %s »';
$GLOBALS['TL_LANG']['MSC']['searchStatusSuggestions'] = '%s suggestions disponibles. Utilisez les touches fléchées pour en choisir une.';
$GLOBALS['TL_LANG']['MSC']['searchStatusSuggestion'] = '1 suggestion disponible. Utilisez les touches fléchées pour la choisir.';
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsLabel'] = 'Suggestions de recherche';
$GLOBALS['TL_LANG']['MSC']['searchResultsListLabel'] = 'Résultats de recherche';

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
