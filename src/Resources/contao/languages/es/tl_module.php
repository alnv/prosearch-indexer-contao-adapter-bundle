<?php

// Legends
$GLOBALS['TL_LANG']['tl_module']['search_legend'] = 'Ajustes de búsqueda';
$GLOBALS['TL_LANG']['tl_module']['toggle_legend'] = 'Botón de búsqueda';
$GLOBALS['TL_LANG']['tl_module']['display_legend'] = 'Presentación de los resultados';
$GLOBALS['TL_LANG']['tl_module']['ai_legend'] = 'Búsqueda semántica e IA';
$GLOBALS['TL_LANG']['tl_module']['style_legend'] = 'Hojas de estilo';

// Search
$GLOBALS['TL_LANG']['tl_module']['psLanguage'] = ['Idioma (ISO 639)', 'Idioma de los documentos buscados, p. ej. «es». Debe coincidir con el idioma de la estructura del sitio. Vacío = idioma de la página actual.'];
$GLOBALS['TL_LANG']['tl_module']['psDomains'] = ['Dominios', 'Dominios en los que se busca. Separe varios dominios con comas.'];
$GLOBALS['TL_LANG']['tl_module']['psSearchCategories'] = ['Categorías', 'La búsqueda solo devuelve las categorías seleccionadas, en este orden. Sin selección = todas las categorías.'];
$GLOBALS['TL_LANG']['tl_module']['psAutoCompletionType'] = ['Tipo de sugerencias', '«Completar palabras» sugiere términos, «Resultados» muestra directamente las páginas adecuadas.'];
$GLOBALS['TL_LANG']['tl_module']['psReference'] = [];
$GLOBALS['TL_LANG']['tl_module']['psReference']['simple'] = ['Completar palabras', 'Sugerir términos de búsqueda'];
$GLOBALS['TL_LANG']['tl_module']['psReference']['advanced'] = ['Resultados', 'Sugerir directamente las páginas adecuadas'];
$GLOBALS['TL_LANG']['tl_module']['psOpenDocumentInBrowser'] = ['Abrir documentos en el navegador', 'Mostrar los PDF y otros archivos en el navegador en lugar de descargarlos.'];

// Search button
$GLOBALS['TL_LANG']['tl_module']['psSearchToggle'] = ['Mostrar la barra de búsqueda tras pulsar el botón', 'El módulo muestra primero solo un botón de búsqueda (lupa); al pulsarlo se abre la barra de búsqueda. Tras una búsqueda ya está abierta. Sin JavaScript la barra siempre es visible.'];
$GLOBALS['TL_LANG']['tl_module']['psToggleStyle'] = ['Presentación', 'Cómo se abre la barra de búsqueda.'];
$GLOBALS['TL_LANG']['tl_module']['psToggleStyleOptions'] = [
    'inline' => 'En línea (se abre junto o debajo del botón, p. ej. en la cabecera)',
    'overlay' => 'Superpuesta (capa sobre la página, a pantalla completa en el móvil)',
];
$GLOBALS['TL_LANG']['tl_module']['psToggleLabel'] = ['Texto del botón', 'Texto visible junto a la lupa. Vacío = solo la lupa («Abrir la búsqueda» queda solo para lectores de pantalla).'];
$GLOBALS['TL_LANG']['tl_module']['psToggleCloseOutside'] = ['Cerrar al pulsar fuera', 'En línea: un clic fuera o sobre el fondo oscurecido cierra la barra y los resultados; el término se conserva. Superpuesta: un clic sobre el fondo oscurecido cierra la capa.'];

// Display of the results
$GLOBALS['TL_LANG']['tl_module']['psShowImage'] = ['Mostrar imagen', 'Mostrar la imagen o el icono de archivo de los resultados.'];
$GLOBALS['TL_LANG']['tl_module']['psImageSize'] = ['Tamaño de imagen', 'Vacío = la imagen se muestra en su tamaño original.'];
$GLOBALS['TL_LANG']['tl_module']['psResultText'] = ['Texto de los resultados', 'Texto bajo el título. El extracto muestra dónde aparece el término; sin coincidencia, el inicio de la descripción.'];
$GLOBALS['TL_LANG']['tl_module']['psResultTextOptions'] = [
    'summary' => 'Extracto con coincidencias',
    'description' => 'Descripción',
    'both' => 'Descripción y extracto',
    'none' => 'Sin texto',
];
$GLOBALS['TL_LANG']['tl_module']['psSummaryLength'] = ['Longitud del extracto', 'Número máximo de caracteres (por defecto: 250).'];
$GLOBALS['TL_LANG']['tl_module']['psShowDocType'] = ['Mostrar tipo de archivo', 'Mostrar el tipo de archivo de los documentos (p. ej. PDF) junto al título.'];
$GLOBALS['TL_LANG']['tl_module']['psHideElements'] = ['Ocultar elementos', 'Estos elementos no se muestran. «Cargar más» aparece siempre que haya más resultados (cantidad por página: «Elementos por página»).'];
$GLOBALS['TL_LANG']['tl_module']['psHideElementsOptions'] = [
    'url' => 'URL de los resultados',
    'status' => 'Número de resultados («x resultados para …»; el aviso para lectores de pantalla se mantiene)',
    'didYouMean' => '«¿Quiso decir …?»',
    'categoryFilter' => 'Filtro por categoría',
    'groupHeadings' => 'Títulos de grupo de las categorías (una lista continua)',
];
$GLOBALS['TL_LANG']['tl_module']['psResultsTemplate'] = ['Plantilla de resultados', 'Plantilla de un resultado de búsqueda (por defecto: elasticsearch_result).'];
$GLOBALS['TL_LANG']['tl_module']['psPreventCssLoading'] = ['No cargar archivos CSS', 'No incluir las hojas de estilo incluidas, p. ej. si el tema ya da estilo a la búsqueda.'];

// Semantic search and AI
$GLOBALS['TL_LANG']['tl_module']['psSemanticSearch'] = ['Usar la búsqueda semántica', 'Combina la búsqueda de texto completo con una búsqueda por significado (nube de IA, configuración en «Credenciales»). Sin configurar, el módulo solo busca en el texto completo. Las búsquedas se envían a la nube de IA.'];
$GLOBALS['TL_LANG']['tl_module']['psVectorWeight'] = ['Peso de la búsqueda semántica', 'Proporción de la búsqueda por significado en la puntuación combinada (0–1). Vacío = 0.7 por defecto; el texto completo recibe 0.3.'];
$GLOBALS['TL_LANG']['tl_module']['psMinScore'] = ['Puntuación mínima (opcional)', 'Se ocultan los resultados por debajo de esta puntuación combinada (0–1), p. ej. 0.2. Vacío = sin límite.'];
$GLOBALS['TL_LANG']['tl_module']['psAiAnswer'] = ['Mostrar respuesta de la IA', 'Encima de los resultados aparece una respuesta de la IA basada en los fragmentos encontrados, con fuentes y pulgar arriba/abajo. La búsqueda y los fragmentos se envían a la nube de IA (tratamiento en la UE); menciónelo en la política de privacidad. Los costes se descuentan del saldo.'];
$GLOBALS['TL_LANG']['tl_module']['psFunctions'] = ['Fuentes de datos', 'En cada búsqueda la IA decide si consulta una de estas fuentes; sus resultados aparecen en una sección propia. Requiere la clave de respuesta de IA de las credenciales, no la búsqueda semántica. Las búsquedas se envían a la nube de IA.'];
