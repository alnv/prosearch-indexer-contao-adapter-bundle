<?php

use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;

$GLOBALS['TL_LANG']['tl_indices']['types_legend'] = 'Tipos de contenido';
$GLOBALS['TL_LANG']['tl_indices']['meta_legend'] = 'Metadatos';
$GLOBALS['TL_LANG']['tl_indices']['page_legend'] = 'Página';
$GLOBALS['TL_LANG']['tl_indices']['settings_legend'] = 'Ajustes';
$GLOBALS['TL_LANG']['tl_indices']['document_legend'] = 'Contenido indexado';
$GLOBALS['TL_LANG']['tl_indices']['protected_legend'] = 'Protección de acceso';

$GLOBALS['TL_LANG']['tl_indices']['types'] = ['Tipos de contenido', 'Los tipos de contenido a los que pertenece este documento.'];
$GLOBALS['TL_LANG']['tl_indices']['title'] = ['Título', 'El título que se muestra en los resultados de búsqueda.'];
$GLOBALS['TL_LANG']['tl_indices']['description'] = ['Descripción', 'La descripción que se muestra en los resultados de búsqueda.'];
$GLOBALS['TL_LANG']['tl_indices']['url'] = ['URL', 'La dirección de la página indexada.'];
$GLOBALS['TL_LANG']['tl_indices']['domain'] = ['Dominio', ''];
$GLOBALS['TL_LANG']['tl_indices']['images'] = ['Imágenes de vista previa', ''];
$GLOBALS['TL_LANG']['tl_indices']['document'] = ['Datos', ''];
$GLOBALS['TL_LANG']['tl_indices']['last_indexed'] = ['Última indexación', ''];
$GLOBALS['TL_LANG']['tl_indices']['state'] = ['Estado', ''];
$GLOBALS['TL_LANG']['tl_indices']['language'] = ['Idioma', ''];
$GLOBALS['TL_LANG']['tl_indices']['doc_type'] = ['Tipo de documento', ''];
$GLOBALS['TL_LANG']['tl_indices']['origin_url'] = ['URL original', ''];
$GLOBALS['TL_LANG']['tl_indices']['pageId'] = ['Página', ''];
$GLOBALS['TL_LANG']['tl_indices']['protected'] = ['Proteger documento', 'Mostrar el documento en la búsqueda solo a determinados grupos de miembros.'];
$GLOBALS['TL_LANG']['tl_indices']['groups'] = ['Grupos de miembros permitidos', 'Solo los miembros de estos grupos encuentran el documento en la búsqueda.'];
$GLOBALS['TL_LANG']['tl_indices']['vector_files'] = ['Crear archivo vectorial', ''];
$GLOBALS['TL_LANG']['tl_indices']['reindex'] = ['Volver a indexar la página', ''];
$GLOBALS['TL_LANG']['tl_indices']['settings'] = ['Ajustes de búsqueda', 'Defina cómo se indexa este documento y cómo se muestra en la búsqueda.'];

$GLOBALS['TL_LANG']['tl_indices']['indices_text'] = ['Texto', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_strong'] = ['Texto destacado', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h1'] = ['Encabezado H1', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h2'] = ['Encabezado H2', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h3'] = ['Encabezado H3', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h4'] = ['Encabezado H4', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h5'] = ['Encabezado H5', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h6'] = ['Encabezado H6', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_document'] = ['Texto del PDF', ''];

$GLOBALS['TL_LANG']['tl_indices']['settings_options'] = [
    'preventIndexMetadata' => 'No sobrescribir título, descripción e imagen en la próxima indexación',
    'preventIndex' => 'No volver a indexar',
    'doNotShow' => 'Ocultar en la búsqueda'
];

$GLOBALS['TL_LANG']['tl_indices']['states'][States::ACTIVE] = 'Activo';
$GLOBALS['TL_LANG']['tl_indices']['states'][States::DELETE] = 'Eliminado';
