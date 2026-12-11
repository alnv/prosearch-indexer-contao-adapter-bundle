<?php

// Legends
$GLOBALS['TL_LANG']['tl_search_credentials']['search_proxy_legend'] = 'Servidor de búsqueda';
$GLOBALS['TL_LANG']['tl_search_credentials']['tokens_legend'] = 'Licencia y tokens de acceso';
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddings_legend'] = 'Búsqueda semántica e IA';
$GLOBALS['TL_LANG']['tl_search_credentials']['wallet_legend'] = 'Saldo (nube de IA)';

// License
$GLOBALS['TL_LANG']['tl_search_credentials']['id'] = ['ID', 'ID única del registro.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['tstamp'] = ['Fecha de modificación', 'Fecha y hora del último cambio.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['signature'] = ['Firma', 'Identificador de esta instalación. Forma parte de los nombres de índice y se genera automáticamente.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['type'] = ['Paquete', 'Tipo de conexión.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['licence'] = ['Licencia', 'Conexión con el servidor de búsqueda mediante clave de licencia.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['proxyUrl'] = ['URL del servidor de búsqueda', 'URL base sin /api/v1, p. ej. https://search.example.org. Vacío = valor configurado por defecto (PROSEARCH_PROXY_URL).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['proxyApiKey'] = ['Clave API del servidor de búsqueda', 'Opcional, si el servidor la proporciona (cabecera X-Api-Key). Vacío = PROSEARCH_PROXY_API_KEY.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['authToken'] = ['Token API', 'Token de acceso de la clave de licencia. Se envía junto con la clave y el dominio.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['keys'] = ['Claves de licencia', 'Clave de licencia por dominio. Sin dominio coincidente se usa la primera clave.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['key'] = ['Clave de licencia', 'Clave de licencia.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['domain'] = ['Dominio', 'Dominio para el que vale la clave (sin protocolo, p. ej. www.example.org).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['singleDocument'] = ['Reunir todos los documentos en un índice común', 'Todas las páginas de todos los dominios (también externas) se guardan en el mismo índice, de modo que se puede buscar en todas sin importar el dominio.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['analyzer'] = ['Analizador', 'Analizador del índice común (solo con «Reunir todos los documentos en un índice común»).'];

// Search server detection (read-only, set automatically)
$GLOBALS['TL_LANG']['tl_search_credentials']['engineType'] = ['Servidor de búsqueda', 'Detectado automáticamente (OpenSearch/Elasticsearch).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineVersion'] = ['Versión', 'Versión del servidor de búsqueda.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineChunks'] = ['Fragmentos de texto', 'Se transfieren fragmentos de texto (OpenSearch 3 o posterior).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineVectors'] = ['Búsqueda vectorial', 'Plugin k-NN disponible (necesario para la búsqueda semántica).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineHybrid'] = ['Búsqueda híbrida', 'Plugins k-NN y neural search disponibles (consulta híbrida de texto completo y significado).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineCheckedAt'] = ['Detectado el', 'Fecha y hora de la última detección.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineError'] = ['Error de detección', 'Mensaje de error si no se pudo detectar el servidor de búsqueda.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineConnection'] = ['Conexión detectada', 'Conexión a la que se aplica el resultado. Si cambia, se vuelve a detectar.'];

// Semantic search and AI (AI cloud)
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsStatus'] = ['Estado', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['wallet'] = ['Saldo', 'Saldo de la nube de IA: estado, recargas y facturas'];
$GLOBALS['TL_LANG']['tl_search_credentials']['walletLink'] = ['Saldo', 'Crear la cuenta de la nube de IA, recargar saldo, ver el consumo y las facturas.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['walletOpen'] = 'Recargar saldo';
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsEnabled'] = ['Activar la búsqueda semántica', 'Los fragmentos de texto se analizan por su significado mediante la nube de IA (tratamiento en la UE); cada búsqueda combina entonces texto completo y significado. Se transfieren contenidos y búsquedas: menciónelo en la política de privacidad y firme un contrato de encargo de tratamiento.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotUrl'] = ['URL de la nube de IA', 'Vacío = valor por defecto (BLUEBOT_API_URL). http solo se permite para localhost.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingDimensions'] = ['Dimensiones', 'Longitud de los vectores (por defecto: 1024). Un cambio requiere reconstruir el índice (prosearch:index:rebuild).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotApiKey'] = ['Clave API de indexación', 'Clave con los permisos inference:embedding y billing:read (comprar saldo: billing:write, crear más claves: keys:manage). Se guarda cifrada; déjelo vacío para conservar la clave guardada.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotSearchApiKey'] = ['Clave API de búsqueda', 'Clave propia (permiso inference:embedding) para las búsquedas, para que una indexación en curso no agote el límite de peticiones de la búsqueda. Se guarda cifrada.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotChatApiKey'] = ['Clave API respuesta IA', 'Clave propia (permiso inference:text) para respuestas de IA y fuentes de datos. Déjelo vacío: se crea automáticamente con la clave de indexación en cuanto un módulo del front end la necesite. Se guarda cifrada.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['prosearch_wallet'] = ['Abrir el saldo', 'Saldo'];

// Status of the semantic search
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsStatusLabels'] = [
    'off' => 'desactivada (solo texto completo)',
    'auth' => 'en pausa: clave API rechazada',
    'credit' => 'en pausa: sin saldo',
    'indexOnly' => 'indexación activa, búsqueda por significado desactivada (falta la clave de búsqueda)',
    'active' => 'activa',
    'state' => 'Estado',
    'model' => 'Vectores',
    'dimensions' => 'dimensiones',
    'engine' => 'Búsqueda vectorial (servidor)',
    'yesHybrid' => 'sí, búsqueda híbrida disponible',
    'noHybrid' => 'k-NN sí, búsqueda híbrida no (actualice el servidor de búsqueda)',
    'no' => 'no',
    'vectors' => 'Fragmentos con vector',
    'pending' => 'Documentos con vectores pendientes',
    'dbUpdate' => 'Actualización de la base de datos pendiente',
    'message' => 'Último error',
    'module' => 'Abrir estadísticas y cola en «Análisis»',
];

// Messages
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotKeyInvalid'] = 'No es una clave API válida de la nube de IA (sk_live_…).';
$GLOBALS['TL_LANG']['tl_search_credentials']['weightInvalid'] = 'Introduzca un valor entre 0 y 1, p. ej. 0.7.';
$GLOBALS['TL_LANG']['tl_search_credentials']['minScoreInvalid'] = 'Introduzca un valor entre 0 y 1 (p. ej. 0.2) o deje el campo vacío.';

// Legacy fields (ProSearch < 4, direct connection to the cluster)
$GLOBALS['TL_LANG']['tl_search_credentials']['host'] = ['Host', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['port'] = ['Port', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['username'] = ['Usuario', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['password'] = ['Contraseña', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['cloudid'] = ['Cloud ID', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['cert'] = ['Ruta del certificado', ''];

// Operations
$GLOBALS['TL_LANG']['tl_search_credentials']['edit'] = ['Editar', 'Editar el registro ID %s'];
$GLOBALS['TL_LANG']['tl_search_credentials']['delete'] = ['Eliminar', 'Eliminar el registro ID %s'];
$GLOBALS['TL_LANG']['tl_search_credentials']['show'] = ['Detalles', 'Mostrar los detalles del registro ID %s'];
