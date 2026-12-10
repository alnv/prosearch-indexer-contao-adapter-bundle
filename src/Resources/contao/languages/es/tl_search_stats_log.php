<?php

// Fields
$GLOBALS['TL_LANG']['tl_search_stats_log']['id'] = ['ID', 'ID única de la entrada.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['tstamp'] = ['Fecha', 'Fecha y hora de la búsqueda. En datos antiguos importados, fecha de la última búsqueda de este término.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['keyword'] = ['Término de búsqueda', 'Término introducido.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['hits'] = ['Resultados', 'Número de resultados.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['clicks'] = ['Clics', 'Clics en los resultados.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['urls'] = ['Páginas visitadas', 'Resultados en los que se hizo clic tras esta búsqueda.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['types'] = ['Contexto', 'Categorías de la búsqueda.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['source'] = ['Origen', 'Página en la que se buscó.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['mode'] = ['Modo de búsqueda', 'Híbrido (texto completo y significado), híbrido con consulta en caché o texto completo como respaldo.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['legacy'] = ['Datos antiguos', 'Importados de las estadísticas anteriores (tl_search_stats).'];

// Operations
$GLOBALS['TL_LANG']['tl_search_stats_log']['delete'] = ['Eliminar', 'Eliminar la entrada ID %s'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['show'] = ['Detalles', 'Mostrar los detalles de la entrada ID %s'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['export_terms'] = ['Exportar términos', 'Exportar los términos con número, resultados y clics como CSV'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['export_log'] = ['Exportar registro', 'Exportar todas las entradas del registro como CSV'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['clear_log'] = ['Vaciar registro', 'Eliminar todas las entradas del registro'];

// Messages
$GLOBALS['TL_LANG']['tl_search_stats_log']['clearConfirm'] = '¿Desea eliminar todo el registro de búsquedas, incluidos los datos antiguos? No se puede deshacer.';
$GLOBALS['TL_LANG']['tl_search_stats_log']['cleared'] = 'Se ha vaciado el registro de búsquedas.';

// References
$GLOBALS['TL_LANG']['tl_search_stats_log']['modes'] = [
    '' => 'Texto completo',
    'bm25' => 'Texto completo',
    'hybrid' => 'Híbrido',
    'hybrid_cached' => 'Híbrido (caché)',
    'fallback' => 'Texto completo (respaldo)',
];
$GLOBALS['TL_LANG']['tl_search_stats_log']['csv'] = [
    'date' => 'Fecha',
    'keyword' => 'Término de búsqueda',
    'hits' => 'Resultados',
    'clicks' => 'Clics',
    'urls' => 'Páginas visitadas',
    'types' => 'Contexto',
    'source' => 'Origen',
    'legacy' => 'Datos antiguos',
    'searches' => 'Búsquedas',
    'avg_hits' => 'Resultados (media)',
    'zero' => 'Búsquedas sin resultados',
    'first' => 'Primera búsqueda',
    'last' => 'Última búsqueda',
];
