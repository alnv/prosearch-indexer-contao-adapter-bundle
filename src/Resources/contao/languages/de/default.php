<?php

// Search form
$GLOBALS['TL_LANG']['MSC']['searchFormLabel'] = 'Website-Suche';
$GLOBALS['TL_LANG']['MSC']['searchInputLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchInputLabelDefault'] = 'Suchbegriff';
$GLOBALS['TL_LANG']['MSC']['searchButtonLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchSubmitLabel'] = 'Suche starten';
$GLOBALS['TL_LANG']['MSC']['searchHint'] = 'Bitte mindestens %s Zeichen eingeben.';
$GLOBALS['TL_LANG']['MSC']['searchToggleOpen'] = 'Suche öffnen';
$GLOBALS['TL_LANG']['MSC']['searchToggleClose'] = 'Suche schließen';
$GLOBALS['TL_LANG']['MSC']['searchButtonIcon'] = '/bundles/alnvprosearchindexercontaoadapter/search-icon.svg';
$GLOBALS['TL_LANG']['MSC']['searchButtonLoadingIcon'] = '/system/themes/flexible/icons/loading.svg';

// Suggestions
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsLabel'] = 'Suchvorschläge';
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsCount'] = '%s Vorschläge verfügbar. Mit den Pfeiltasten auswählen und mit Enter übernehmen.';
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsCountOne'] = '1 Vorschlag verfügbar. Mit der Pfeiltaste nach unten auswählen und mit Enter übernehmen.';
$GLOBALS['TL_LANG']['MSC']['searchNoSuggestions'] = 'Keine Vorschläge.';

// Results
$GLOBALS['TL_LANG']['MSC']['searchResultsHeadline'] = 'Suchergebnisse';
$GLOBALS['TL_LANG']['MSC']['searchResultsForLabel'] = 'Ergebnisse für ';
$GLOBALS['TL_LANG']['MSC']['searchResultsCount'] = '%1$s Ergebnisse für „%2$s“';
$GLOBALS['TL_LANG']['MSC']['searchResultsCountOne'] = '1 Ergebnis für „%2$s“';
$GLOBALS['TL_LANG']['MSC']['searchCategoryHits'] = '%s Ergebnisse';
$GLOBALS['TL_LANG']['MSC']['searchResultsCategoriesHeadline'] = 'Kategorien';
$GLOBALS['TL_LANG']['MSC']['noSearchResults'] = 'Keine Suchergebnisse gefunden.';
$GLOBALS['TL_LANG']['MSC']['didYouMeanLabel'] = 'Meinten Sie ';
$GLOBALS['TL_LANG']['MSC']['searchResultsMoreButton'] = 'Mehr laden';
$GLOBALS['TL_LANG']['MSC']['searchResultsMoreLoaded'] = '%s weitere Ergebnisse geladen.';
$GLOBALS['TL_LANG']['MSC']['searchResultsNoMore'] = 'Keine weiteren Ergebnisse.';
$GLOBALS['TL_LANG']['MSC']['searchResultsLoading'] = 'Suche läuft …';
$GLOBALS['TL_LANG']['MSC']['searchResultsError'] = 'Die Suche ist gerade nicht verfügbar. Bitte versuchen Sie es später noch einmal.';
$GLOBALS['TL_LANG']['MSC']['searchResultNewWindow'] = '(öffnet in neuem Fenster)';
$GLOBALS['TL_LANG']['MSC']['searchResultsClose'] = 'Suchergebnisse schließen';
$GLOBALS['TL_LANG']['MSC']['searchResultsCloseButtonLabel'] = 'Schließen';
$GLOBALS['TL_LANG']['MSC']['searchResultsClosed'] = 'Suchergebnisse geschlossen.';

// AI answer
$GLOBALS['TL_LANG']['MSC']['searchAnswerHeading'] = 'KI-Antwort';
$GLOBALS['TL_LANG']['MSC']['searchAnswerLoading'] = 'Antwort wird erstellt …';
$GLOBALS['TL_LANG']['MSC']['searchAnswerReady'] = 'KI-Antwort über den Suchergebnissen verfügbar.';
$GLOBALS['TL_LANG']['MSC']['searchAnswerSources'] = 'Quellen';
$GLOBALS['TL_LANG']['MSC']['searchAnswerNotice'] = 'Von einer KI aus den Suchergebnissen erstellt. Bitte prüfen Sie die Quellen.';
$GLOBALS['TL_LANG']['MSC']['searchAnswerFeedback'] = 'War die Antwort hilfreich?';
$GLOBALS['TL_LANG']['MSC']['searchAnswerUp'] = 'Ja, hilfreich';
$GLOBALS['TL_LANG']['MSC']['searchAnswerDown'] = 'Nein, nicht hilfreich';
$GLOBALS['TL_LANG']['MSC']['searchAnswerThanks'] = 'Vielen Dank für Ihr Feedback.';

// Data sources (function calling)
$GLOBALS['TL_LANG']['MSC']['searchFunctionsLoading'] = 'Weitere Ergebnisse werden geladen …';
$GLOBALS['TL_LANG']['MSC']['searchFunctionsReady'] = 'Weitere Ergebnisse aus „%s“ über den Suchergebnissen verfügbar.';
$GLOBALS['TL_LANG']['MSC']['searchFunctionsCount'] = '%s Einträge';

// Back end
$GLOBALS['TL_LANG']['MSC']['prosearchWalletNoLicence'] = 'Es ist keine aktive Lizenz hinterlegt. Bitte speichern Sie zuerst die Zugangsdaten als Lizenz.';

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
