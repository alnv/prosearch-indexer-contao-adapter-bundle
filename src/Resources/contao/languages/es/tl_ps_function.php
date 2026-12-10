<?php

// Legends
$GLOBALS['TL_LANG']['tl_ps_function']['title_legend'] = 'Fuente de datos';
$GLOBALS['TL_LANG']['tl_ps_function']['ai_legend'] = 'Descripción para la IA';
$GLOBALS['TL_LANG']['tl_ps_function']['request_legend'] = 'Petición';
$GLOBALS['TL_LANG']['tl_ps_function']['mapping_legend'] = 'Asignación de la respuesta (rutas JSON)';
$GLOBALS['TL_LANG']['tl_ps_function']['limit_legend'] = 'Límites y caché';
$GLOBALS['TL_LANG']['tl_ps_function']['test_legend'] = 'Prueba';

// Data source
$GLOBALS['TL_LANG']['tl_ps_function']['title'] = ['Título', 'Nombre en el back end.'];
$GLOBALS['TL_LANG']['tl_ps_function']['name'] = ['Nombre de la función', 'Nombre único para la IA: solo minúsculas, cifras y «_», p. ej. find_products.'];
$GLOBALS['TL_LANG']['tl_ps_function']['heading'] = ['Título en el front end', 'Título de la sección de resultados, p. ej. «Productos adecuados». Vacío = título.'];
$GLOBALS['TL_LANG']['tl_ps_function']['published'] = ['Activa', 'La fuente se puede seleccionar en los módulos del front end.'];

// Description for the AI
$GLOBALS['TL_LANG']['tl_ps_function']['description'] = ['Descripción para la IA', '¿Qué devuelve la fuente y cuándo debe usarse? Ejemplo: «Busca productos por categoría, precio y talla. Usar para preguntas sobre productos, precios o disponibilidad.»'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameters'] = ['Parámetros', 'Valores que la IA deduce de la búsqueda. Los marcadores como {price_max} en la URL se sustituyen; el resto se envía como query string (GET) o cuerpo JSON (POST).'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterName'] = ['Nombre'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterType'] = ['Tipo'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterDescription'] = ['Descripción para la IA'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterOptions'] = ['Opciones (separadas por comas)'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterRequired'] = ['Obligatorio'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterTypes'] = [
    'string' => 'Texto',
    'integer' => 'Entero',
    'number' => 'Número',
    'boolean' => 'Sí/no',
    'date' => 'Fecha (AAAA-MM-DD)',
    'enum' => 'Opciones',
];

// Request
$GLOBALS['TL_LANG']['tl_ps_function']['method'] = ['Método', 'Solo peticiones de lectura: la fuente no debe modificar nada (sin pedidos ni carrito).'];
$GLOBALS['TL_LANG']['tl_ps_function']['url'] = ['URL', 'URL https absoluta de la API; marcadores solo en la ruta y la consulta, p. ej. https://api.example.org/products?max={price_max}.'];
$GLOBALS['TL_LANG']['tl_ps_function']['headers'] = ['Cabeceras adicionales', 'Cabeceras fijas de la petición. Sin secretos: para ello use «Autenticación».'];
$GLOBALS['TL_LANG']['tl_ps_function']['headerName'] = ['Nombre'];
$GLOBALS['TL_LANG']['tl_ps_function']['headerValue'] = ['Valor'];
$GLOBALS['TL_LANG']['tl_ps_function']['authType'] = ['Autenticación', 'Clave de servidor fija de la API.'];
$GLOBALS['TL_LANG']['tl_ps_function']['authTypes'] = [
    'none' => 'Ninguna',
    'header' => 'Clave API en la cabecera',
    'bearer' => 'Token Bearer',
    'query' => 'Clave API como parámetro de consulta',
];
$GLOBALS['TL_LANG']['tl_ps_function']['authName'] = ['Nombre de la cabecera o parámetro', 'p. ej. X-Api-Key o api_key.'];
$GLOBALS['TL_LANG']['tl_ps_function']['authSecret'] = ['Clave', 'Se guarda cifrada y nunca se muestra en el formulario.'];

// Response mapping
$GLOBALS['TL_LANG']['tl_ps_function']['itemsPath'] = ['Ruta de la lista', 'p. ej. data.items; vacío = la respuesta es la propia lista.'];
$GLOBALS['TL_LANG']['tl_ps_function']['titlePath'] = ['Título', 'Ruta dentro de una entrada, por defecto: title.'];
$GLOBALS['TL_LANG']['tl_ps_function']['urlPath'] = ['URL', 'Ruta de la página de detalle, por defecto: url.'];
$GLOBALS['TL_LANG']['tl_ps_function']['textPath'] = ['Texto', 'Descripción breve (opcional).'];
$GLOBALS['TL_LANG']['tl_ps_function']['imagePath'] = ['Imagen', 'URL de la imagen (opcional, solo http/https).'];
$GLOBALS['TL_LANG']['tl_ps_function']['datePath'] = ['Fecha', 'Fecha u hora (opcional; los valores ISO se formatean).'];
$GLOBALS['TL_LANG']['tl_ps_function']['urlBase'] = ['URL base', 'Para URL e imágenes relativas de la API (opcional).'];

// Limits and cache
$GLOBALS['TL_LANG']['tl_ps_function']['maxItems'] = ['Entradas máximas', 'Número máximo de resultados que se muestran (valor por defecto y límite según la configuración).'];
$GLOBALS['TL_LANG']['tl_ps_function']['timeout'] = ['Tiempo límite (segundos)', 'Después la sección se omite. Por defecto: 3.'];
$GLOBALS['TL_LANG']['tl_ps_function']['cacheTtl'] = ['Caché (segundos)', 'Durante este tiempo las peticiones iguales se responden desde la caché; 0 = sin caché.'];

// Test
$GLOBALS['TL_LANG']['tl_ps_function']['testQuery'] = ['Búsqueda de prueba', 'Para «Probar»: la IA decide como en la búsqueda si llama a la fuente y con qué valores.'];
$GLOBALS['TL_LANG']['tl_ps_function']['testArguments'] = ['Parámetros de prueba (JSON)', 'Sin búsqueda de prueba: valores fijos, p. ej. {"price_max": 120}.'];

// Operations
$GLOBALS['TL_LANG']['tl_ps_function']['new'] = ['Nueva fuente', 'Crear una fuente de datos'];
$GLOBALS['TL_LANG']['tl_ps_function']['edit'] = ['Editar', 'Editar la fuente ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['copy'] = ['Duplicar', 'Duplicar la fuente ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['test'] = ['Probar', 'Probar la fuente ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['toggle'] = ['Activar/desactivar', 'Activar/desactivar la fuente ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['delete'] = ['Eliminar', 'Eliminar la fuente ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['show'] = ['Detalles', 'Mostrar los detalles de la fuente ID %s'];

// Messages
$GLOBALS['TL_LANG']['tl_ps_function']['nameInvalid'] = 'Solo minúsculas, cifras y «_», empezando por una letra (no «no_api_needed»).';
$GLOBALS['TL_LANG']['tl_ps_function']['nameExists'] = 'Este nombre ya lo usa otra fuente.';
$GLOBALS['TL_LANG']['tl_ps_function']['urlInvalid'] = 'Introduzca una URL absoluta (https://…); marcadores como {price_max} solo en la ruta y la consulta.';
$GLOBALS['TL_LANG']['tl_ps_function']['parameterInvalid'] = 'Nombre de parámetro no válido «%s» (letras, cifras y «_»).';
$GLOBALS['TL_LANG']['tl_ps_function']['optionsMissing'] = 'El parámetro «%s» de tipo «Opciones» necesita opciones (separadas por comas).';
$GLOBALS['TL_LANG']['tl_ps_function']['placeholderMissing'] = 'La URL usa marcadores sin parámetro: %s.';
$GLOBALS['TL_LANG']['tl_ps_function']['testArgumentsInvalid'] = 'Introduzca los parámetros de prueba como objeto JSON, p. ej. {"price_max": 120}.';
$GLOBALS['TL_LANG']['tl_ps_function']['unpublished'] = 'inactiva';
$GLOBALS['TL_LANG']['tl_ps_function']['testNotFound'] = 'No se ha encontrado la fuente de datos.';
$GLOBALS['TL_LANG']['tl_ps_function']['testNoChatKey'] = 'La decisión de la IA necesita la clave API de respuesta de IA (credenciales).';
$GLOBALS['TL_LANG']['tl_ps_function']['testNoCall'] = 'La IA no llama a la fuente para «%s» (%s).';
$GLOBALS['TL_LANG']['tl_ps_function']['testCall'] = 'La IA llama a la fuente con: %s';
$GLOBALS['TL_LANG']['tl_ps_function']['testArgumentsUsed'] = 'Parámetros de prueba: %s';
$GLOBALS['TL_LANG']['tl_ps_function']['testResult'] = '%d resultados en %d ms.';
$GLOBALS['TL_LANG']['tl_ps_function']['testEmpty'] = 'Introduzca una búsqueda o parámetros de prueba y guarde la fuente.';
$GLOBALS['TL_LANG']['tl_ps_function']['column_title'] = 'Título';
$GLOBALS['TL_LANG']['tl_ps_function']['column_url'] = 'URL';
$GLOBALS['TL_LANG']['tl_ps_function']['column_text'] = 'Texto';
$GLOBALS['TL_LANG']['tl_ps_function']['column_date'] = 'Fecha';
$GLOBALS['TL_LANG']['tl_ps_function']['column_image'] = 'Imagen';
