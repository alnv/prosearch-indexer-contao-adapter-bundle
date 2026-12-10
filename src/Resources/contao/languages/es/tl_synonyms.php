<?php

// Fields
$GLOBALS['TL_LANG']['tl_synonyms']['id'] = ['ID', 'ID única del registro.'];
$GLOBALS['TL_LANG']['tl_synonyms']['tstamp'] = ['Fecha de modificación', 'Fecha y hora del último cambio.'];
$GLOBALS['TL_LANG']['tl_synonyms']['keyword'] = ['Término objetivo', 'Término que se busca además, p. ej. el nombre de una prestación («ingreso mínimo vital»).'];
$GLOBALS['TL_LANG']['tl_synonyms']['synonyms'] = ['Sinónimos', 'Términos que buscan además el término objetivo, uno por línea (p. ej. «IMV»). Solo cuentan palabras o grupos de palabras completos; no importa mayúsculas o minúsculas. Se sigue buscando el término introducido. Evite términos muy generales como «solicitud».'];
$GLOBALS['TL_LANG']['tl_synonyms']['disable'] = ['Desactivar', 'No usar temporalmente esta entrada.'];

// Operations
$GLOBALS['TL_LANG']['tl_synonyms']['edit'] = ['Editar', 'Editar el sinónimo ID %s'];
$GLOBALS['TL_LANG']['tl_synonyms']['copy'] = ['Duplicar', 'Duplicar el sinónimo ID %s'];
$GLOBALS['TL_LANG']['tl_synonyms']['delete'] = ['Eliminar', 'Eliminar el sinónimo ID %s'];
$GLOBALS['TL_LANG']['tl_synonyms']['show'] = ['Detalles', 'Mostrar los detalles del sinónimo ID %s'];

// Messages
$GLOBALS['TL_LANG']['tl_synonyms']['sharedTerms'] = 'Estos términos también aparecen en otras entradas activas y llevan por tanto a varios términos objetivo: %s';
$GLOBALS['TL_LANG']['tl_synonyms']['noTerms'] = 'Introduzca al menos un término distinto del término objetivo.';
$GLOBALS['TL_LANG']['tl_synonyms']['disabledLabel'] = 'desactivado';
