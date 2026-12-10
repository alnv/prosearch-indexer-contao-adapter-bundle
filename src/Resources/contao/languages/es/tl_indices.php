<?php

use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;

// Legends
$GLOBALS['TL_LANG']['tl_indices']['settings_legend'] = 'Ajustes';
$GLOBALS['TL_LANG']['tl_indices']['types_legend'] = 'Categorías';
$GLOBALS['TL_LANG']['tl_indices']['page_legend'] = 'Página';
$GLOBALS['TL_LANG']['tl_indices']['meta_legend'] = 'Metadatos';
$GLOBALS['TL_LANG']['tl_indices']['document_legend'] = 'Contenido indexado';
$GLOBALS['TL_LANG']['tl_indices']['protected_legend'] = 'Protección de acceso';

// Fields
$GLOBALS['TL_LANG']['tl_indices']['id'] = ['ID', 'ID única del registro; también es el ID del documento en el índice.'];
$GLOBALS['TL_LANG']['tl_indices']['tstamp'] = ['Fecha de modificación', 'Fecha y hora del último cambio del registro.'];
$GLOBALS['TL_LANG']['tl_indices']['settings'] = ['Ajustes de búsqueda', 'Define cómo se trata el documento en la próxima indexación.'];
$GLOBALS['TL_LANG']['tl_indices']['state'] = ['Estado', '«Activo»: el documento se puede encontrar. «Eliminado»: se quitará del índice en la próxima transferencia.'];
$GLOBALS['TL_LANG']['tl_indices']['types'] = ['Categorías', 'Categorías del documento. La búsqueda filtra y agrupa por ellas.'];
$GLOBALS['TL_LANG']['tl_indices']['domain'] = ['Dominio', 'Dominio bajo el que está disponible el documento. Determina la clave de licencia.'];
$GLOBALS['TL_LANG']['tl_indices']['url'] = ['URL', 'Dirección del documento. Cada URL aparece una sola vez.'];
$GLOBALS['TL_LANG']['tl_indices']['url_hash'] = ['Hash de la URL', 'SHA-1 de la URL (clave única, se asigna automáticamente).'];
$GLOBALS['TL_LANG']['tl_indices']['origin_url'] = ['URL original', 'Dirección donde se encontró el documento, p. ej. antes de una redirección.'];
$GLOBALS['TL_LANG']['tl_indices']['language'] = ['Idioma', 'Idioma del documento (p. ej. «es»). La búsqueda solo devuelve documentos en el idioma del módulo o de la página.'];
$GLOBALS['TL_LANG']['tl_indices']['pageId'] = ['Página', 'Página de Contao en la que se indexó el documento.'];
$GLOBALS['TL_LANG']['tl_indices']['rootId'] = ['Raíz del sitio', 'ID de la raíz del sitio. Determina el índice del documento.'];
$GLOBALS['TL_LANG']['tl_indices']['doc_type'] = ['Tipo de documento', '«page» para páginas, «file» o el tipo de archivo para documentos como PDF.'];
$GLOBALS['TL_LANG']['tl_indices']['title'] = ['Título', 'Título del resultado. Solo editable con «No actualizar título, descripción e imagen» o «Impedir la reindexación».'];
$GLOBALS['TL_LANG']['tl_indices']['description'] = ['Descripción', 'Entradilla del resultado. Solo editable con «No actualizar título, descripción e imagen» o «Impedir la reindexación».'];
$GLOBALS['TL_LANG']['tl_indices']['images'] = ['Imágenes de vista previa', 'Imágenes que se muestran en el resultado.'];
$GLOBALS['TL_LANG']['tl_indices']['text'] = ['Texto', 'Texto completo del documento.'];
$GLOBALS['TL_LANG']['tl_indices']['strong'] = ['Términos destacados', 'Términos en negrita (<strong>/<b>). Tienen más peso en la búsqueda.'];
$GLOBALS['TL_LANG']['tl_indices']['headings'] = ['Encabezados', 'Encabezados h1–h6 del documento. Tienen más peso en la búsqueda.'];
$GLOBALS['TL_LANG']['tl_indices']['protected'] = ['Proteger el documento', 'Mostrar el documento solo a los miembros conectados de los grupos seleccionados.'];
$GLOBALS['TL_LANG']['tl_indices']['groups'] = ['Grupos de miembros', 'Solo los miembros de estos grupos encuentran el documento.'];
$GLOBALS['TL_LANG']['tl_indices']['last_indexed'] = ['Última indexación', 'Fecha y hora de la última indexación del documento.'];
$GLOBALS['TL_LANG']['tl_indices']['checksum'] = ['Suma de control', 'Suma de control de metadatos y contenido. Si no cambia, el documento no se vuelve a transferir.'];
$GLOBALS['TL_LANG']['tl_indices']['content_hash'] = ['Hash del contenido', 'SHA-256 del texto. Si cambia, se recalculan los fragmentos.'];
$GLOBALS['TL_LANG']['tl_indices']['source_hash'] = ['Hash de origen', 'Hash del archivo de origen (p. ej. PDF). Si no cambia, no se vuelve a leer.'];
$GLOBALS['TL_LANG']['tl_indices']['chunk_count'] = ['Fragmentos de texto', 'Número de fragmentos para la búsqueda semántica y la respuesta de la IA.'];
$GLOBALS['TL_LANG']['tl_indices']['embedding_status'] = ['Vectores', 'Vectores de los fragmentos: transferidos o pendientes (p. ej. sin saldo; se completan automáticamente).'];
$GLOBALS['TL_LANG']['tl_indices']['revision'] = ['Revisión', 'Aumenta con cada cambio del contenido.'];
$GLOBALS['TL_LANG']['tl_indices']['synced_revision'] = ['Revisión transferida', 'Última revisión transferida al índice.'];
$GLOBALS['TL_LANG']['tl_indices']['sync_status'] = ['Índice de búsqueda', 'Estado en el índice: ✓ = transferido, «pendiente» = se transfiere en la próxima ejecución (normalmente en menos de un minuto), «fallido» = ver «Último error de transferencia».'];
$GLOBALS['TL_LANG']['tl_indices']['sync_attempts'] = ['Intentos de transferencia', 'Intentos fallidos desde la última transferencia correcta.'];
$GLOBALS['TL_LANG']['tl_indices']['sync_error'] = ['Último error de transferencia', 'Mensaje de error del último intento fallido.'];
$GLOBALS['TL_LANG']['tl_indices']['sync_next_at'] = ['Próximo intento', 'Momento más temprano de la próxima transferencia.'];
$GLOBALS['TL_LANG']['tl_indices']['sync_claim'] = ['Token de transferencia', 'Identificador de la ejecución que transfiere el registro.'];
$GLOBALS['TL_LANG']['tl_indices']['sync_claimed_until'] = ['Reservado hasta', 'Hasta entonces el registro está reservado para la transferencia en curso.'];
$GLOBALS['TL_LANG']['tl_indices']['synced_index'] = ['Índice', 'Nombre del índice al que se transfirió el documento por última vez.'];

// Virtual fields (indexed content, see IndicesListener)
$GLOBALS['TL_LANG']['tl_indices']['indices_text'] = ['Texto', 'Texto completo (página o PDF). Solo editable con «Impedir la reindexación».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_strong'] = ['Términos destacados', 'Términos en negrita. Solo editables con «Impedir la reindexación».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h1'] = ['Encabezados H1', 'Solo editable con «Impedir la reindexación».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h2'] = ['Encabezados H2', 'Solo editable con «Impedir la reindexación».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h3'] = ['Encabezados H3', 'Solo editable con «Impedir la reindexación».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h4'] = ['Encabezados H4', 'Solo editable con «Impedir la reindexación».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h5'] = ['Encabezados H5', 'Solo editable con «Impedir la reindexación».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h6'] = ['Encabezados H6', 'Solo editable con «Impedir la reindexación».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_document'] = ['Texto del PDF', 'Texto del documento PDF.'];

// Operations
$GLOBALS['TL_LANG']['tl_indices']['edit'] = ['Editar', 'Editar el registro ID %s'];
$GLOBALS['TL_LANG']['tl_indices']['delete'] = ['Eliminar', 'Eliminar el registro ID %s'];
$GLOBALS['TL_LANG']['tl_indices']['show'] = ['Detalles', 'Mostrar los detalles del registro ID %s'];
$GLOBALS['TL_LANG']['tl_indices']['reindex'] = ['Reindexar', 'Reindexar el registro ID %s'];

// References
$GLOBALS['TL_LANG']['tl_indices']['settings_options'] = [
    'preventIndexMetadata' => 'No actualizar título, descripción e imagen',
    'preventIndex' => 'Impedir la reindexación (contenido gestionado manualmente)',
    'doNotShow' => 'Ocultar en la búsqueda',
];
$GLOBALS['TL_LANG']['tl_indices']['states'][States::ACTIVE] = 'Activo';
$GLOBALS['TL_LANG']['tl_indices']['states'][States::DELETE] = 'Eliminado';
$GLOBALS['TL_LANG']['tl_indices']['sync_states'] = [
    'pending' => 'pendiente',
    'done' => 'transferido',
    'failed' => 'fallido',
];
$GLOBALS['TL_LANG']['tl_indices']['embedding_states'] = [
    '' => '–',
    'done' => 'Vectores transferidos',
    'pending' => 'Vectores pendientes',
];
