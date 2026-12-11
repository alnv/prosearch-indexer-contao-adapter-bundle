<?php

// Back end messages (Helpers\Messages::get())

// Search server and license
$GLOBALS['TL_LANG']['ps_messages']['searchServerConnected'] = 'Conexión con el servidor de búsqueda %s establecida (%s %s).';
$GLOBALS['TL_LANG']['ps_messages']['searchServerBackendError'] = 'El servidor de búsqueda %s está disponible pero informa de un error.';
$GLOBALS['TL_LANG']['ps_messages']['searchServerUnreachable'] = 'Sin conexión con el servidor de búsqueda %s: %s';
$GLOBALS['TL_LANG']['ps_messages']['searchServerHttp'] = 'La URL del servidor de búsqueda usa http: la licencia y el token API se envían sin cifrar. Use https en producción.';
$GLOBALS['TL_LANG']['ps_messages']['licenseRejected'] = 'Licencia: %s';
$GLOBALS['TL_LANG']['ps_messages']['licenseInvalid'] = 'La licencia no es válida.';
$GLOBALS['TL_LANG']['ps_messages']['licenseUnverifiable'] = 'No se pudo comprobar la licencia de %s; el servidor de búsqueda %s no está disponible: %s';
$GLOBALS['TL_LANG']['ps_messages']['licenseInvalidDomain'] = 'La licencia de %s no es válida. %s';
$GLOBALS['TL_LANG']['ps_messages']['licenseBuy'] = 'Puede obtener una licencia en https://app.sineos.de.';
$GLOBALS['TL_LANG']['ps_messages']['engineDetected'] = 'Servidor de búsqueda: %s – fragmentos para la búsqueda semántica: %s.';
$GLOBALS['TL_LANG']['ps_messages']['engineUnknown'] = 'No se pudo detectar el servidor de búsqueda; no se transfieren fragmentos: %s';
$GLOBALS['TL_LANG']['ps_messages']['chunksYes'] = 'sí';
$GLOBALS['TL_LANG']['ps_messages']['chunksNo'] = 'no (requiere OpenSearch 3 o posterior)';

// AI cloud (semantic search, AI answer, credit)
$GLOBALS['TL_LANG']['ps_messages']['aiCloudConnected'] = 'Conexión con la nube de IA (%s) establecida: %d dimensiones, %s € netos por millón de tokens.';
$GLOBALS['TL_LANG']['ps_messages']['aiCloudUnreachable'] = 'Sin conexión con la nube de IA (%s): %s';
$GLOBALS['TL_LANG']['ps_messages']['aiCloudHttp'] = 'La URL de la nube de IA usa http: claves API, contenidos y búsquedas se envían sin cifrar. Use https en producción.';
$GLOBALS['TL_LANG']['ps_messages']['modelUnavailable'] = 'La nube de IA (%s) no ofrece el modelo configurado.';
$GLOBALS['TL_LANG']['ps_messages']['keyUnreadable'] = 'No se puede descifrar una clave API guardada (¿cambió PROSEARCH_SECRET_KEY o kernel.secret?). Vuelva a introducir las claves.';
$GLOBALS['TL_LANG']['ps_messages']['noIndexingKey'] = 'Búsqueda semántica: no hay ninguna clave API de indexación. Introduzca una clave o cree una cuenta y recargue saldo con «Recargar saldo» en la sección «Búsqueda semántica e IA».';
$GLOBALS['TL_LANG']['ps_messages']['noSearchKey'] = 'Búsqueda semántica: la búsqueda necesita una clave API propia (permiso inference:embedding). Sin ella se mantiene la búsqueda de texto completo. La clave se crea con «Recargar saldo» en la sección «Búsqueda semántica e IA».';
$GLOBALS['TL_LANG']['ps_messages']['sameKeys'] = 'Búsqueda semántica: indexación y búsqueda necesitan claves API distintas para que una indexación en curso no agote el límite de la búsqueda. Mientras tanto se mantiene el texto completo.';
$GLOBALS['TL_LANG']['ps_messages']['creditEmpty'] = 'El saldo se ha agotado. Los documentos se transfieren sin vectores hasta recargar saldo (sección «Búsqueda semántica e IA» → «Recargar saldo»).';
$GLOBALS['TL_LANG']['ps_messages']['creditAvailable'] = 'Saldo disponible: %s € netos.';
$GLOBALS['TL_LANG']['ps_messages']['noCredit'] = 'No hay saldo disponible.';
$GLOBALS['TL_LANG']['ps_messages']['scopesUnchecked'] = 'No se pudieron comprobar los permisos de las claves API: %s';
$GLOBALS['TL_LANG']['ps_messages']['indexingScopesMissing'] = 'A la clave API de indexación le faltan los permisos: %s.';
$GLOBALS['TL_LANG']['ps_messages']['noBillingWrite'] = 'La clave API de indexación no tiene el permiso billing:write: no se puede comprar con «Recargar saldo».';
$GLOBALS['TL_LANG']['ps_messages']['searchScopeMissing'] = 'A la clave API de búsqueda le falta el permiso inference:embedding.';
$GLOBALS['TL_LANG']['ps_messages']['searchScopesTooMany'] = 'La clave API de búsqueda tiene más permisos de los necesarios (%s). Recomendado: solo inference:embedding.';
$GLOBALS['TL_LANG']['ps_messages']['chatScopeMissing'] = 'A la clave API de respuesta de IA le falta el permiso inference:text.';
$GLOBALS['TL_LANG']['ps_messages']['chatScopesTooMany'] = 'La clave API de respuesta de IA tiene más permisos de los necesarios (%s). Recomendado: solo inference:text.';
$GLOBALS['TL_LANG']['ps_messages']['chatKeyMissing'] = 'Respuesta de IA: falta en las credenciales la clave API con el permiso inference:text.';
$GLOBALS['TL_LANG']['ps_messages']['chatKeyCreated'] = 'Respuesta de IA: se ha creado la clave API (permiso inference:text) y se ha guardado cifrada en las credenciales.';
$GLOBALS['TL_LANG']['ps_messages']['vectorsCatchUp'] = 'Búsqueda semántica: %d documentos se transfirieron sin vectores (p. ej. antes de guardar la clave API). Ahora se transfieren de nuevo con vectores; los fragmentos ya calculados no consumen saldo.';
$GLOBALS['TL_LANG']['ps_messages']['chatKeyFailed'] = 'Respuesta de IA: no se pudo crear la clave API (la clave de indexación necesita el permiso keys:manage). Introduzca en las credenciales una clave con el permiso inference:text. %s';
$GLOBALS['TL_LANG']['ps_messages']['semanticNotReady'] = 'Búsqueda semántica: aún no está configurada por completo en las credenciales (casilla, claves API de indexación y búsqueda). Mientras tanto el módulo solo busca en el texto completo.';
$GLOBALS['TL_LANG']['ps_messages']['purpose_indexing'] = 'la indexación';
$GLOBALS['TL_LANG']['ps_messages']['purpose_search'] = 'la búsqueda';
$GLOBALS['TL_LANG']['ps_messages']['keyRejected'] = 'La nube de IA rechaza la clave API para %s: %s';
$GLOBALS['TL_LANG']['ps_messages']['keyRejectedScope'] = 'La nube de IA rechaza la clave API para %s (falta el permiso %s): %s';
$GLOBALS['TL_LANG']['ps_messages']['noVectorSearch'] = 'El servidor de búsqueda no admite búsqueda vectorial (requiere OpenSearch 3 con el plugin k-NN). No se crean vectores.';
$GLOBALS['TL_LANG']['ps_messages']['noHybridSearch'] = 'El servidor de búsqueda no ofrece búsqueda híbrida (requiere el plugin neural search o una versión más reciente). Los fragmentos reciben vectores, pero la búsqueda sigue siendo de texto completo.';
$GLOBALS['TL_LANG']['ps_messages']['indexError'] = 'Índice %s: %s';
$GLOBALS['TL_LANG']['ps_messages']['vectorFieldMissing'] = 'Índice %s: el campo vectorial se añade en la próxima transferencia. Los documentos existentes reciben sus vectores con «prosearch:embeddings:backfill» (compruebe antes los costes con --dry-run).';

// Indexes
$GLOBALS['TL_LANG']['ps_messages']['indexEntryRemovedSoon'] = 'La entrada se eliminará del índice en la próxima transferencia.';
$GLOBALS['TL_LANG']['ps_messages']['indexChangesQueued'] = 'Los cambios se aplicarán al índice en la próxima transferencia (en un minuto como máximo).';
$GLOBALS['TL_LANG']['ps_messages']['indexRemoveFailed'] = 'La entrada %d aún no se ha podido eliminar del índice%s. Está marcada para eliminar y se quitará automáticamente cuando el servidor de búsqueda esté disponible.';
$GLOBALS['TL_LANG']['ps_messages']['documentNotFound'] = 'No se ha encontrado el documento.';
$GLOBALS['TL_LANG']['ps_messages']['documentTransferred'] = 'El documento se ha transferido al índice.';
$GLOBALS['TL_LANG']['ps_messages']['documentRemoved'] = 'El documento estaba marcado para eliminar y se ha quitado del índice.';
$GLOBALS['TL_LANG']['ps_messages']['documentQueued'] = 'El documento está en cola y se transferirá en la próxima ejecución.';
$GLOBALS['TL_LANG']['ps_messages']['errors'] = 'Errores: %s';

// Back end views
$GLOBALS['TL_LANG']['ps_messages']['analyticsTabs'] = 'Secciones del análisis';
$GLOBALS['TL_LANG']['ps_messages']['analyticsTab_search'] = 'Búsqueda e IA';
$GLOBALS['TL_LANG']['ps_messages']['analyticsTab_semantic'] = 'Búsqueda semántica';
$GLOBALS['TL_LANG']['ps_messages']['walletNeedsSemanticSearch'] = 'El saldo está disponible en cuanto se activa la búsqueda semántica en las credenciales.';
$GLOBALS['TL_LANG']['ps_messages']['noscript'] = 'Esta vista requiere JavaScript.';
