<?php

// Legends
$GLOBALS['TL_LANG']['tl_ps_function']['title_legend'] = 'Data source';
$GLOBALS['TL_LANG']['tl_ps_function']['ai_legend'] = 'Description for the AI';
$GLOBALS['TL_LANG']['tl_ps_function']['request_legend'] = 'Request';
$GLOBALS['TL_LANG']['tl_ps_function']['mapping_legend'] = 'Response mapping (JSON paths)';
$GLOBALS['TL_LANG']['tl_ps_function']['limit_legend'] = 'Limits and cache';
$GLOBALS['TL_LANG']['tl_ps_function']['test_legend'] = 'Test';

// Data source
$GLOBALS['TL_LANG']['tl_ps_function']['title'] = ['Title', 'Name in the back end.'];
$GLOBALS['TL_LANG']['tl_ps_function']['name'] = ['Function name', 'Unique name for the AI: lower-case letters, digits and “_” only, e.g. find_products.'];
$GLOBALS['TL_LANG']['tl_ps_function']['heading'] = ['Front end heading', 'Heading of the result section, e.g. “Matching products”. Empty = title.'];
$GLOBALS['TL_LANG']['tl_ps_function']['published'] = ['Active', 'The data source can be selected in front end modules.'];

// Description for the AI
$GLOBALS['TL_LANG']['tl_ps_function']['description'] = ['Description for the AI', 'What does the data source return and when should it be used? Example: “Finds products by category, price and size. Use it for questions about products, prices or availability.”'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameters'] = ['Parameters', 'Values the AI derives from the search query. Placeholders such as {price_max} in the URL are replaced; the other parameters are sent as query string (GET) or JSON body (POST).'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterName'] = ['Name'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterType'] = ['Type'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterDescription'] = ['Description for the AI'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterOptions'] = ['Options (comma-separated)'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterRequired'] = ['Required'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterTypes'] = [
    'string' => 'Text',
    'integer' => 'Integer',
    'number' => 'Number',
    'boolean' => 'Yes/no',
    'date' => 'Date (YYYY-MM-DD)',
    'enum' => 'Options',
];

// Request
$GLOBALS['TL_LANG']['tl_ps_function']['method'] = ['Method', 'Read-only requests only: the data source must not change anything (no order, no cart).'];
$GLOBALS['TL_LANG']['tl_ps_function']['url'] = ['URL', 'Absolute https URL of the API; placeholders only in path and query, e.g. https://api.example.org/products?max={price_max}.'];
$GLOBALS['TL_LANG']['tl_ps_function']['headers'] = ['Additional headers', 'Fixed request headers. No secrets – use “Authentication” for those.'];
$GLOBALS['TL_LANG']['tl_ps_function']['headerName'] = ['Name'];
$GLOBALS['TL_LANG']['tl_ps_function']['headerValue'] = ['Value'];
$GLOBALS['TL_LANG']['tl_ps_function']['authType'] = ['Authentication', 'Fixed server key of the API.'];
$GLOBALS['TL_LANG']['tl_ps_function']['authTypes'] = [
    'none' => 'None',
    'header' => 'API key header',
    'bearer' => 'Bearer token',
    'query' => 'API key query parameter',
];
$GLOBALS['TL_LANG']['tl_ps_function']['authName'] = ['Header or parameter name', 'e.g. X-Api-Key or api_key.'];
$GLOBALS['TL_LANG']['tl_ps_function']['authSecret'] = ['Key', 'Stored encrypted, never shown in the form.'];

// Response mapping
$GLOBALS['TL_LANG']['tl_ps_function']['itemsPath'] = ['Path of the result list', 'e.g. data.items; empty = the response itself is the list.'];
$GLOBALS['TL_LANG']['tl_ps_function']['titlePath'] = ['Title', 'Path inside an entry, default: title.'];
$GLOBALS['TL_LANG']['tl_ps_function']['urlPath'] = ['URL', 'Path of the detail page, default: url.'];
$GLOBALS['TL_LANG']['tl_ps_function']['textPath'] = ['Text', 'Short description (optional).'];
$GLOBALS['TL_LANG']['tl_ps_function']['imagePath'] = ['Image', 'Image URL (optional, http/https only).'];
$GLOBALS['TL_LANG']['tl_ps_function']['datePath'] = ['Date', 'Date or time (optional; ISO values are formatted).'];
$GLOBALS['TL_LANG']['tl_ps_function']['urlBase'] = ['Base URL', 'For relative URLs and images of the API (optional).'];

// Limits and cache
$GLOBALS['TL_LANG']['tl_ps_function']['maxItems'] = ['Maximum entries', 'At most this many results are shown (default and upper limit as configured).'];
$GLOBALS['TL_LANG']['tl_ps_function']['timeout'] = ['Timeout (seconds)', 'After that the section is skipped. Default: 3.'];
$GLOBALS['TL_LANG']['tl_ps_function']['cacheTtl'] = ['Cache (seconds)', 'Identical requests are answered from the cache for this long; 0 = no cache.'];

// Test
$GLOBALS['TL_LANG']['tl_ps_function']['testQuery'] = ['Test query', 'For “Test”: the AI decides as in the search whether and with which values the data source is called.'];
$GLOBALS['TL_LANG']['tl_ps_function']['testArguments'] = ['Test parameters (JSON)', 'Without test query: fixed values, e.g. {"price_max": 120}.'];

// Operations
$GLOBALS['TL_LANG']['tl_ps_function']['new'] = ['New data source', 'Create a data source'];
$GLOBALS['TL_LANG']['tl_ps_function']['edit'] = ['Edit', 'Edit data source ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['copy'] = ['Duplicate', 'Duplicate data source ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['test'] = ['Test', 'Test data source ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['toggle'] = ['Toggle', 'Activate/deactivate data source ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['delete'] = ['Delete', 'Delete data source ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['show'] = ['Details', 'Show the details of data source ID %s'];

// Messages
$GLOBALS['TL_LANG']['tl_ps_function']['nameInvalid'] = 'Only lower-case letters, digits and “_”, starting with a letter (not “no_api_needed”).';
$GLOBALS['TL_LANG']['tl_ps_function']['nameExists'] = 'This name is already used by another data source.';
$GLOBALS['TL_LANG']['tl_ps_function']['urlInvalid'] = 'Please enter an absolute URL (https://…); placeholders such as {price_max} only in path and query.';
$GLOBALS['TL_LANG']['tl_ps_function']['parameterInvalid'] = 'Invalid parameter name “%s” (letters, digits and “_”).';
$GLOBALS['TL_LANG']['tl_ps_function']['optionsMissing'] = 'The parameter “%s” of type “Options” needs options (comma-separated).';
$GLOBALS['TL_LANG']['tl_ps_function']['placeholderMissing'] = 'The URL uses placeholders without a parameter: %s.';
$GLOBALS['TL_LANG']['tl_ps_function']['testArgumentsInvalid'] = 'Please enter the test parameters as a JSON object, e.g. {"price_max": 120}.';
$GLOBALS['TL_LANG']['tl_ps_function']['unpublished'] = 'not active';
$GLOBALS['TL_LANG']['tl_ps_function']['testNotFound'] = 'Data source not found.';
$GLOBALS['TL_LANG']['tl_ps_function']['testNoChatKey'] = 'The AI decision needs the AI answer API key (credentials).';
$GLOBALS['TL_LANG']['tl_ps_function']['testNoCall'] = 'The AI does not call the data source for “%s” (%s).';
$GLOBALS['TL_LANG']['tl_ps_function']['testCall'] = 'The AI calls the data source with: %s';
$GLOBALS['TL_LANG']['tl_ps_function']['testArgumentsUsed'] = 'Test parameters: %s';
$GLOBALS['TL_LANG']['tl_ps_function']['testResult'] = '%d results in %d ms.';
$GLOBALS['TL_LANG']['tl_ps_function']['testEmpty'] = 'Please enter a test query or test parameters and save the data source.';
$GLOBALS['TL_LANG']['tl_ps_function']['column_title'] = 'Title';
$GLOBALS['TL_LANG']['tl_ps_function']['column_url'] = 'URL';
$GLOBALS['TL_LANG']['tl_ps_function']['column_text'] = 'Text';
$GLOBALS['TL_LANG']['tl_ps_function']['column_date'] = 'Date';
$GLOBALS['TL_LANG']['tl_ps_function']['column_image'] = 'Image';
