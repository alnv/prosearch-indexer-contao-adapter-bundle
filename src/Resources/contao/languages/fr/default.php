<?php

// Search form
$GLOBALS['TL_LANG']['MSC']['searchFormLabel'] = 'Recherche sur le site';
$GLOBALS['TL_LANG']['MSC']['searchInputLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchInputLabelDefault'] = 'Terme de recherche';
$GLOBALS['TL_LANG']['MSC']['searchButtonLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchSubmitLabel'] = 'Lancer la recherche';
$GLOBALS['TL_LANG']['MSC']['searchHint'] = 'Veuillez saisir au moins %s caractères.';
$GLOBALS['TL_LANG']['MSC']['searchToggleOpen'] = 'Ouvrir la recherche';
$GLOBALS['TL_LANG']['MSC']['searchToggleClose'] = 'Fermer la recherche';
$GLOBALS['TL_LANG']['MSC']['searchButtonIcon'] = '/bundles/alnvprosearchindexercontaoadapter/search-icon.svg';
$GLOBALS['TL_LANG']['MSC']['searchButtonLoadingIcon'] = '/system/themes/flexible/icons/loading.svg';

// Suggestions
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsLabel'] = 'Suggestions de recherche';
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsCount'] = '%s suggestions disponibles. Utilisez les flèches pour en choisir une et Entrée pour la valider.';
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsCountOne'] = '1 suggestion disponible. Utilisez la flèche vers le bas pour la choisir et Entrée pour la valider.';
$GLOBALS['TL_LANG']['MSC']['searchNoSuggestions'] = 'Aucune suggestion.';

// Results
$GLOBALS['TL_LANG']['MSC']['searchResultsHeadline'] = 'Résultats de recherche';
$GLOBALS['TL_LANG']['MSC']['searchResultsForLabel'] = 'Résultats pour ';
$GLOBALS['TL_LANG']['MSC']['searchResultsCount'] = '%1$s résultats pour « %2$s »';
$GLOBALS['TL_LANG']['MSC']['searchResultsCountOne'] = '1 résultat pour « %2$s »';
$GLOBALS['TL_LANG']['MSC']['searchCategoryHits'] = '%s résultats';
$GLOBALS['TL_LANG']['MSC']['searchResultsCategoriesHeadline'] = 'Catégories';
$GLOBALS['TL_LANG']['MSC']['noSearchResults'] = 'Aucun résultat trouvé.';
$GLOBALS['TL_LANG']['MSC']['didYouMeanLabel'] = 'Vouliez-vous dire ';
$GLOBALS['TL_LANG']['MSC']['searchResultsMoreButton'] = 'Afficher plus';
$GLOBALS['TL_LANG']['MSC']['searchResultsMoreLoaded'] = '%s résultats supplémentaires chargés.';
$GLOBALS['TL_LANG']['MSC']['searchResultsNoMore'] = 'Aucun autre résultat.';
$GLOBALS['TL_LANG']['MSC']['searchResultsLoading'] = 'Recherche en cours …';
$GLOBALS['TL_LANG']['MSC']['searchResultsError'] = 'La recherche est momentanément indisponible. Veuillez réessayer plus tard.';
$GLOBALS['TL_LANG']['MSC']['searchResultNewWindow'] = '(s’ouvre dans une nouvelle fenêtre)';
$GLOBALS['TL_LANG']['MSC']['searchResultsClose'] = 'Fermer les résultats';
$GLOBALS['TL_LANG']['MSC']['searchResultsCloseButtonLabel'] = 'Fermer';
$GLOBALS['TL_LANG']['MSC']['searchResultsClosed'] = 'Résultats fermés.';

// AI answer
$GLOBALS['TL_LANG']['MSC']['searchAnswerHeading'] = 'Réponse de l’IA';
$GLOBALS['TL_LANG']['MSC']['searchAnswerLoading'] = 'Rédaction de la réponse …';
$GLOBALS['TL_LANG']['MSC']['searchAnswerReady'] = 'Réponse de l’IA disponible au-dessus des résultats.';
$GLOBALS['TL_LANG']['MSC']['searchAnswerSources'] = 'Sources';
$GLOBALS['TL_LANG']['MSC']['searchAnswerNotice'] = 'Générée par une IA à partir des résultats de recherche. Veuillez vérifier les sources.';
$GLOBALS['TL_LANG']['MSC']['searchAnswerFeedback'] = 'Cette réponse vous a-t-elle été utile ?';
$GLOBALS['TL_LANG']['MSC']['searchAnswerUp'] = 'Oui, utile';
$GLOBALS['TL_LANG']['MSC']['searchAnswerDown'] = 'Non, pas utile';
$GLOBALS['TL_LANG']['MSC']['searchAnswerThanks'] = 'Merci pour votre avis.';

// Data sources (function calling)
$GLOBALS['TL_LANG']['MSC']['searchFunctionsLoading'] = 'Chargement d’autres résultats …';
$GLOBALS['TL_LANG']['MSC']['searchFunctionsReady'] = 'Autres résultats de « %s » disponibles au-dessus des résultats.';
$GLOBALS['TL_LANG']['MSC']['searchFunctionsCount'] = '%s entrées';

// Back end
$GLOBALS['TL_LANG']['MSC']['prosearchWalletNoLicence'] = 'Aucune licence active n’est enregistrée. Veuillez d’abord enregistrer les identifiants en tant que licence.';

// Analyzer names (technical, the same in all languages)
$GLOBALS['TL_LANG']['MSC']['psAnalyzer'] = [
    'contao' => 'whitespace',
    'german' => 'lowercase//german_stopwords//german_stemmer',
    'english' => 'lowercase//english_stopwords//english_stemmer',
    'standard' => 'ProSearch//Standard',
    'lowercase' => 'ProSearch//lowercase',
    'whitespace' => 'ProSearch//Whitespace',
    'keyword' => 'ProSearch//Keyword',
    'stop' => 'ProSearch//Stop',
    'simple' => 'ProSearch//Simple',
    'french' => 'lowercase//french_stopwords//french_stemmer',
];
