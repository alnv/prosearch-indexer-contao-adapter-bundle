<?php

// Search form
$GLOBALS['TL_LANG']['MSC']['searchFormLabel'] = 'Búsqueda en el sitio';
$GLOBALS['TL_LANG']['MSC']['searchInputLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchInputLabelDefault'] = 'Término de búsqueda';
$GLOBALS['TL_LANG']['MSC']['searchButtonLabel'] = '';
$GLOBALS['TL_LANG']['MSC']['searchSubmitLabel'] = 'Buscar';
$GLOBALS['TL_LANG']['MSC']['searchHint'] = 'Introduzca al menos %s caracteres.';
$GLOBALS['TL_LANG']['MSC']['searchToggleOpen'] = 'Abrir la búsqueda';
$GLOBALS['TL_LANG']['MSC']['searchToggleClose'] = 'Cerrar la búsqueda';
$GLOBALS['TL_LANG']['MSC']['searchButtonIcon'] = '/bundles/alnvprosearchindexercontaoadapter/search-icon.svg';
$GLOBALS['TL_LANG']['MSC']['searchButtonLoadingIcon'] = '/system/themes/flexible/icons/loading.svg';

// Suggestions
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsLabel'] = 'Sugerencias de búsqueda';
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsCount'] = '%s sugerencias disponibles. Use las flechas para elegir una y pulse Intro para aplicarla.';
$GLOBALS['TL_LANG']['MSC']['searchSuggestionsCountOne'] = '1 sugerencia disponible. Use la flecha hacia abajo para elegirla y pulse Intro para aplicarla.';
$GLOBALS['TL_LANG']['MSC']['searchNoSuggestions'] = 'No hay sugerencias.';

// Results
$GLOBALS['TL_LANG']['MSC']['searchResultsHeadline'] = 'Resultados de búsqueda';
$GLOBALS['TL_LANG']['MSC']['searchResultsForLabel'] = 'Resultados para ';
$GLOBALS['TL_LANG']['MSC']['searchResultsCount'] = '%1$s resultados para «%2$s»';
$GLOBALS['TL_LANG']['MSC']['searchResultsCountOne'] = '1 resultado para «%2$s»';
$GLOBALS['TL_LANG']['MSC']['searchCategoryHits'] = '%s resultados';
$GLOBALS['TL_LANG']['MSC']['searchResultsCategoriesHeadline'] = 'Categorías';
$GLOBALS['TL_LANG']['MSC']['noSearchResults'] = 'No se han encontrado resultados.';
$GLOBALS['TL_LANG']['MSC']['didYouMeanLabel'] = '¿Quiso decir ';
$GLOBALS['TL_LANG']['MSC']['searchResultsMoreButton'] = 'Cargar más';
$GLOBALS['TL_LANG']['MSC']['searchResultsMoreLoaded'] = '%s resultados más cargados.';
$GLOBALS['TL_LANG']['MSC']['searchResultsNoMore'] = 'No hay más resultados.';
$GLOBALS['TL_LANG']['MSC']['searchResultsLoading'] = 'Buscando …';
$GLOBALS['TL_LANG']['MSC']['searchResultsError'] = 'La búsqueda no está disponible en este momento. Inténtelo de nuevo más tarde.';
$GLOBALS['TL_LANG']['MSC']['searchResultNewWindow'] = '(se abre en una ventana nueva)';
$GLOBALS['TL_LANG']['MSC']['searchResultsClose'] = 'Cerrar los resultados';
$GLOBALS['TL_LANG']['MSC']['searchResultsCloseButtonLabel'] = 'Cerrar';
$GLOBALS['TL_LANG']['MSC']['searchResultsClosed'] = 'Resultados cerrados.';

// AI answer
$GLOBALS['TL_LANG']['MSC']['searchAnswerHeading'] = 'Respuesta de la IA';
$GLOBALS['TL_LANG']['MSC']['searchAnswerLoading'] = 'Generando la respuesta …';
$GLOBALS['TL_LANG']['MSC']['searchAnswerReady'] = 'Respuesta de la IA disponible encima de los resultados.';
$GLOBALS['TL_LANG']['MSC']['searchAnswerSources'] = 'Fuentes';
$GLOBALS['TL_LANG']['MSC']['searchAnswerNotice'] = 'Generada por una IA a partir de los resultados de búsqueda. Compruebe las fuentes.';
$GLOBALS['TL_LANG']['MSC']['searchAnswerFeedback'] = '¿Le ha resultado útil la respuesta?';
$GLOBALS['TL_LANG']['MSC']['searchAnswerUp'] = 'Sí, útil';
$GLOBALS['TL_LANG']['MSC']['searchAnswerDown'] = 'No, no es útil';
$GLOBALS['TL_LANG']['MSC']['searchAnswerThanks'] = 'Gracias por su opinión.';

// Data sources (function calling)
$GLOBALS['TL_LANG']['MSC']['searchFunctionsLoading'] = 'Cargando más resultados …';
$GLOBALS['TL_LANG']['MSC']['searchFunctionsReady'] = 'Más resultados de «%s» disponibles encima de los resultados.';
$GLOBALS['TL_LANG']['MSC']['searchFunctionsCount'] = '%s entradas';

// Back end
$GLOBALS['TL_LANG']['MSC']['prosearchWalletNoLicence'] = 'No hay ninguna licencia activa. Guarde primero las credenciales como licencia.';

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
