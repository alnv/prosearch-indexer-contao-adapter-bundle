<?php

$GLOBALS['TL_LANG']['tl_module']['search_legend'] = 'Ajustes de búsqueda';
$GLOBALS['TL_LANG']['tl_module']['style_legend'] = 'Apariencia';
$GLOBALS['TL_LANG']['tl_module']['open_ai_legend'] = 'Ajustes de OpenAI';

$GLOBALS['TL_LANG']['tl_module']['psSearchCategories'] = ['Categorías', 'La búsqueda solo devuelve resultados de las categorías seleccionadas. Sin selección se busca en todas las categorías.'];
$GLOBALS['TL_LANG']['tl_module']['psAutoCompletionType'] = ['Tipo de sugerencias', 'Define si mientras se escribe se sugieren palabras o directamente resultados de búsqueda.'];
$GLOBALS['TL_LANG']['tl_module']['psResultsTemplate'] = ['Plantilla de resultado', 'La plantilla con la que se muestra cada resultado de búsqueda.'];
$GLOBALS['TL_LANG']['tl_module']['psAnalyzer'] = ['Analizador de búsqueda', 'El analizador con el que se procesa la consulta.'];
$GLOBALS['TL_LANG']['tl_module']['psOpenDocumentInBrowser'] = ['Abrir documentos en el navegador', 'Los archivos como los PDF se muestran en el navegador en lugar de descargarse.'];
$GLOBALS['TL_LANG']['tl_module']['psDomains'] = ['Dominios', 'Los dominios en los que se busca. Separe varios dominios con comas.'];
$GLOBALS['TL_LANG']['tl_module']['psUseRichSnippets'] = ['Usar rich snippets', 'Mostrar datos estructurados (p. ej. FAQ) en los resultados de búsqueda.'];
$GLOBALS['TL_LANG']['tl_module']['psLanguage'] = ['Idioma (ISO 639)', 'El idioma en el que se busca. Debe coincidir con el idioma de la página raíz en la estructura del sitio.'];
$GLOBALS['TL_LANG']['tl_module']['psPreventCssLoading'] = ['No cargar archivos CSS', 'No incluir las hojas de estilo suministradas, p. ej. si el tema trae sus propios estilos.'];

$GLOBALS['TL_LANG']['tl_module']['psOpenAssistant'] = ['Asistente', 'Asegúrese de que el asistente utiliza un vector store con los documentos de Elasticsearch.'];
$GLOBALS['TL_LANG']['tl_module']['psUseOpenAi'] = ['Usar OpenAI', 'Si Elasticsearch no devuelve resultados adecuados, OpenAI responde a la consulta.'];
$GLOBALS['TL_LANG']['tl_module']['psOpenAiRelevance'] = ['Umbral de relevancia', 'OpenAI interviene a partir de esta puntuación de relevancia. Con el valor 40, por ejemplo, se usa OpenAI cuando los resultados de Elasticsearch tienen una puntuación de 40 o menos. Así, OpenAI solo se usa con resultados poco relevantes.'];

$GLOBALS['TL_LANG']['tl_module']['psReference'] = [];
$GLOBALS['TL_LANG']['tl_module']['psReference']['simple'] = ['Autocompletado de palabras', ''];
$GLOBALS['TL_LANG']['tl_module']['psReference']['advanced'] = ['Resultados de búsqueda', ''];
