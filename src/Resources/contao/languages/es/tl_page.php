<?php

// Legends
$GLOBALS['TL_LANG']['tl_page']['ps_search_legend'] = 'Ajustes de ProSearch';

// Fields
$GLOBALS['TL_LANG']['tl_page']['psAnalyzer'] = ['Analizador', 'Divide los textos de esta raíz en términos de búsqueda, p. ej. «standard» (palabras sin puntuación) o «contao» (solo separa por espacios). Se aplica al índice y, en consecuencia, a las búsquedas de todos los módulos. Surte efecto tras reconstruir el índice.'];
$GLOBALS['TL_LANG']['tl_page']['psAnalyzerRebuild'] = 'El analizador solo surte efecto tras reconstruir el índice: vendor/bin/contao-console prosearch:index:rebuild --root=%s --force. Hasta entonces la búsqueda usa el analizador anterior.';
$GLOBALS['TL_LANG']['tl_page']['psSearchCategory'] = ['Categoría', 'Categorías de esta página para la búsqueda, separadas por comas (p. ej. «page,servicio»). Se eliminan espacios, guiones, guiones bajos y puntos.'];
