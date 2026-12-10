<?php

// Search form
$GLOBALS['TL_LANG']['MSC']['searchFormLabel'] = 'Ricerca nel sito';
$GLOBALS['TL_LANG']['MSC']['searchInputLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchInputLabelDefault'] = 'Termine di ricerca';
$GLOBALS['TL_LANG']['MSC']['searchButtonLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchSubmitLabel'] = 'Avvia la ricerca';
$GLOBALS['TL_LANG']['MSC']['searchHint'] = 'Inserire almeno %s caratteri.';
$GLOBALS['TL_LANG']['MSC']['searchToggleOpen'] = 'Apri la ricerca';
$GLOBALS['TL_LANG']['MSC']['searchToggleClose'] = 'Chiudi la ricerca';
$GLOBALS['TL_LANG']['MSC']['searchButtonIcon'] = '/bundles/alnvprosearchindexercontaoadapter/search-icon.svg';
$GLOBALS['TL_LANG']['MSC']['searchButtonLoadingIcon'] = '/system/themes/flexible/icons/loading.svg';

// Suggestions
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsLabel'] = 'Suggerimenti di ricerca';
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsCount'] = '%s suggerimenti disponibili. Usare le frecce per sceglierne uno e Invio per confermarlo.';
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsCountOne'] = '1 suggerimento disponibile. Usare la freccia giù per sceglierlo e Invio per confermarlo.';
$GLOBALS['TL_LANG']['MSC']['searchNoSuggestions'] = 'Nessun suggerimento.';

// Results
$GLOBALS['TL_LANG']['MSC']['searchResultsHeadline'] = 'Risultati della ricerca';
$GLOBALS['TL_LANG']['MSC']['searchResultsForLabel'] = 'Risultati per ';
$GLOBALS['TL_LANG']['MSC']['searchResultsCount'] = '%1$s risultati per «%2$s»';
$GLOBALS['TL_LANG']['MSC']['searchResultsCountOne'] = '1 risultato per «%2$s»';
$GLOBALS['TL_LANG']['MSC']['searchCategoryHits'] = '%s risultati';
$GLOBALS['TL_LANG']['MSC']['searchResultsCategoriesHeadline'] = 'Categorie';
$GLOBALS['TL_LANG']['MSC']['noSearchResults'] = 'Nessun risultato trovato.';
$GLOBALS['TL_LANG']['MSC']['didYouMeanLabel'] = 'Forse cercavi ';
$GLOBALS['TL_LANG']['MSC']['searchResultsMoreButton'] = 'Carica altri';
$GLOBALS['TL_LANG']['MSC']['searchResultsMoreLoaded'] = 'Caricati altri %s risultati.';
$GLOBALS['TL_LANG']['MSC']['searchResultsNoMore'] = 'Nessun altro risultato.';
$GLOBALS['TL_LANG']['MSC']['searchResultsLoading'] = 'Ricerca in corso …';
$GLOBALS['TL_LANG']['MSC']['searchResultsError'] = 'La ricerca non è al momento disponibile. Riprovare più tardi.';
$GLOBALS['TL_LANG']['MSC']['searchResultNewWindow'] = '(si apre in una nuova finestra)';
$GLOBALS['TL_LANG']['MSC']['searchResultsClose'] = 'Chiudi i risultati';
$GLOBALS['TL_LANG']['MSC']['searchResultsCloseButtonLabel'] = 'Chiudi';
$GLOBALS['TL_LANG']['MSC']['searchResultsClosed'] = 'Risultati chiusi.';

// AI answer
$GLOBALS['TL_LANG']['MSC']['searchAnswerHeading'] = 'Risposta dell’IA';
$GLOBALS['TL_LANG']['MSC']['searchAnswerLoading'] = 'Generazione della risposta …';
$GLOBALS['TL_LANG']['MSC']['searchAnswerReady'] = 'Risposta dell’IA disponibile sopra i risultati.';
$GLOBALS['TL_LANG']['MSC']['searchAnswerSources'] = 'Fonti';
$GLOBALS['TL_LANG']['MSC']['searchAnswerNotice'] = 'Generata da un’IA a partire dai risultati della ricerca. Verificare le fonti.';
$GLOBALS['TL_LANG']['MSC']['searchAnswerFeedback'] = 'La risposta è stata utile?';
$GLOBALS['TL_LANG']['MSC']['searchAnswerUp'] = 'Sì, utile';
$GLOBALS['TL_LANG']['MSC']['searchAnswerDown'] = 'No, non utile';
$GLOBALS['TL_LANG']['MSC']['searchAnswerThanks'] = 'Grazie per il feedback.';

// Data sources (function calling)
$GLOBALS['TL_LANG']['MSC']['searchFunctionsLoading'] = 'Caricamento di altri risultati …';
$GLOBALS['TL_LANG']['MSC']['searchFunctionsReady'] = 'Altri risultati da «%s» disponibili sopra i risultati.';
$GLOBALS['TL_LANG']['MSC']['searchFunctionsCount'] = '%s voci';

// Back end
$GLOBALS['TL_LANG']['MSC']['prosearchWalletNoLicence'] = 'Nessuna licenza attiva. Salvare prima le credenziali come licenza.';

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
