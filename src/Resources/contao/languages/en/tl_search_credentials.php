<?php

// Legends
$GLOBALS['TL_LANG']['tl_search_credentials']['search_proxy_legend'] = 'Search server';
$GLOBALS['TL_LANG']['tl_search_credentials']['tokens_legend'] = 'License and access tokens';
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddings_legend'] = 'Semantic search and AI';
$GLOBALS['TL_LANG']['tl_search_credentials']['wallet_legend'] = 'Credit (AI cloud)';

// License
$GLOBALS['TL_LANG']['tl_search_credentials']['id'] = ['ID', 'Unique ID of the record.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['tstamp'] = ['Revision date', 'Date and time of the last change.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['signature'] = ['Signature', 'Identifier of this installation. It is part of the index names and generated automatically.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['type'] = ['Package', 'Type of connection.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['licence'] = ['License', 'Connection to the search server with a license key.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['proxyUrl'] = ['Search server URL', 'Base URL without /api/v1, e.g. https://search.example.org. Empty = configured default (PROSEARCH_PROXY_URL).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['proxyApiKey'] = ['Search server API key', 'Optional, if the server issues one (header X-Api-Key). Empty = PROSEARCH_PROXY_API_KEY.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['authToken'] = ['API token', 'Access token of the license key. It is sent together with the key and the domain.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['keys'] = ['License keys', 'License key per domain. Without a matching domain the first key is used.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['key'] = ['License key', 'License key.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['domain'] = ['Domain', 'Domain the key is valid for (without protocol, e.g. www.example.org).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['singleDocument'] = ['Collect all documents in one shared index', 'All pages of all domains (including external ones) are stored in the same index, so all pages can be searched regardless of the domain.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['analyzer'] = ['Analyzer', 'Analyzer of the shared index (only with “Collect all documents in one shared index”).'];

// Search server detection (read-only, set automatically)
$GLOBALS['TL_LANG']['tl_search_credentials']['engineType'] = ['Search server', 'Detected automatically (OpenSearch/Elasticsearch).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineVersion'] = ['Version', 'Version of the search server.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineChunks'] = ['Text passages', 'Text passages are transferred (OpenSearch 3 or newer).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineVectors'] = ['Vector search', 'k-NN plugin available (required for the semantic search).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineHybrid'] = ['Hybrid search', 'k-NN and neural search plugins available (hybrid query of full text and meaning).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineCheckedAt'] = ['Detected at', 'Date and time of the last detection.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineError'] = ['Detection error', 'Error message if the search server could not be detected.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineConnection'] = ['Detected connection', 'Connection the result applies to. If it changes, the server is detected again.'];

// Semantic search and AI (AI cloud)
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsStatus'] = ['Status', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['wallet'] = ['Credit', 'Credit of the AI cloud: balance, top-ups and invoices'];
$GLOBALS['TL_LANG']['tl_search_credentials']['walletLink'] = ['Credit', 'Create the AI cloud account, top up credit, view usage and invoices.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['walletOpen'] = 'Top up credit';
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsEnabled'] = ['Enable semantic search', 'Text passages are analysed for their meaning via the AI cloud (processed in the EU); every search then combines full text and meaning. Page contents and search queries are transferred for this – please mention it in the privacy policy and sign a data processing agreement.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotUrl'] = ['AI cloud URL', 'Empty = default (BLUEBOT_API_URL). http is only allowed for localhost.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingDimensions'] = ['Dimensions', 'Length of the vectors (default: 1024). A change requires an index rebuild (prosearch:index:rebuild).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotApiKey'] = ['Indexing API key', 'Key with the scopes inference:embedding and billing:read (buying credit: billing:write, creating further keys: keys:manage). Stored encrypted; leave empty to keep the stored key.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotSearchApiKey'] = ['Search API key', 'Separate key (scope inference:embedding) for search queries, so that a running indexing never uses up the rate limit of the search. Stored encrypted.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotChatApiKey'] = ['AI answer API key', 'Separate key (scope inference:text) for AI answers and data sources. Leave empty: it is created automatically with the indexing key as soon as a front end module needs it. Stored encrypted.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['prosearch_wallet'] = ['Open credit', 'Credit'];

// Status of the semantic search
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsStatusLabels'] = [
    'off' => 'off (full-text search only)',
    'auth' => 'paused: API key rejected',
    'credit' => 'paused: no credit',
    'indexOnly' => 'indexing active, search by meaning off (search key missing)',
    'active' => 'active',
    'state' => 'Status',
    'model' => 'Vectors',
    'dimensions' => 'dimensions',
    'engine' => 'Vector search (search server)',
    'yesHybrid' => 'yes, hybrid search available',
    'noHybrid' => 'k-NN yes, hybrid search no (update the search server)',
    'no' => 'no',
    'vectors' => 'Text passages with vector',
    'pending' => 'Documents with pending vectors',
    'dbUpdate' => 'Database update pending',
    'message' => 'Last error',
    'module' => 'Open statistics and queue under “Analytics”',
];

// Messages
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotKeyInvalid'] = 'This is not a valid AI cloud API key (sk_live_…).';
$GLOBALS['TL_LANG']['tl_search_credentials']['weightInvalid'] = 'Please enter a value between 0 and 1, e.g. 0.7.';
$GLOBALS['TL_LANG']['tl_search_credentials']['minScoreInvalid'] = 'Please enter a value between 0 and 1 (e.g. 0.2) or leave the field empty.';

// Legacy fields (ProSearch < 4, direct connection to the cluster)
$GLOBALS['TL_LANG']['tl_search_credentials']['host'] = ['Host', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['port'] = ['Port', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['username'] = ['Username', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['password'] = ['Password', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['cloudid'] = ['Cloud ID', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['cert'] = ['Certificate path', ''];

// Operations
$GLOBALS['TL_LANG']['tl_search_credentials']['edit'] = ['Edit', 'Edit record ID %s'];
$GLOBALS['TL_LANG']['tl_search_credentials']['delete'] = ['Delete', 'Delete record ID %s'];
$GLOBALS['TL_LANG']['tl_search_credentials']['show'] = ['Details', 'Show the details of record ID %s'];
