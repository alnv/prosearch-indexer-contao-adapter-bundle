<?php

// Back end messages (Helpers\Messages::get())

// Search server and license
$GLOBALS['TL_LANG']['ps_messages']['searchServerConnected'] = 'Connected to the search server %s (%s %s).';
$GLOBALS['TL_LANG']['ps_messages']['searchServerBackendError'] = 'The search server %s is reachable but reports an error.';
$GLOBALS['TL_LANG']['ps_messages']['searchServerUnreachable'] = 'No connection to the search server %s: %s';
$GLOBALS['TL_LANG']['ps_messages']['searchServerHttp'] = 'The search server URL uses http: license and API token are sent unencrypted. Please use https in production.';
$GLOBALS['TL_LANG']['ps_messages']['licenseRejected'] = 'License: %s';
$GLOBALS['TL_LANG']['ps_messages']['licenseInvalid'] = 'The license is invalid.';
$GLOBALS['TL_LANG']['ps_messages']['licenseUnverifiable'] = 'The license for %s could not be checked, the search server %s is not reachable: %s';
$GLOBALS['TL_LANG']['ps_messages']['licenseInvalidDomain'] = 'The license for %s is invalid. %s';
$GLOBALS['TL_LANG']['ps_messages']['licenseBuy'] = 'You can get a license at https://app.sineos.de.';
$GLOBALS['TL_LANG']['ps_messages']['engineDetected'] = 'Search server: %s – text passages for the semantic search: %s.';
$GLOBALS['TL_LANG']['ps_messages']['engineUnknown'] = 'The search server could not be detected, text passages are not transferred: %s';
$GLOBALS['TL_LANG']['ps_messages']['chunksYes'] = 'yes';
$GLOBALS['TL_LANG']['ps_messages']['chunksNo'] = 'no (OpenSearch 3 or newer required)';

// AI cloud (semantic search, AI answer, credit)
$GLOBALS['TL_LANG']['ps_messages']['aiCloudConnected'] = 'Connected to the AI cloud (%s): %d dimensions, %s € net per 1M tokens.';
$GLOBALS['TL_LANG']['ps_messages']['aiCloudUnreachable'] = 'No connection to the AI cloud (%s): %s';
$GLOBALS['TL_LANG']['ps_messages']['aiCloudHttp'] = 'The AI cloud URL uses http: API keys, page contents and search queries are sent unencrypted. Please use https in production.';
$GLOBALS['TL_LANG']['ps_messages']['modelUnavailable'] = 'The AI cloud (%s) does not offer the configured model.';
$GLOBALS['TL_LANG']['ps_messages']['keyUnreadable'] = 'A stored API key cannot be decrypted (PROSEARCH_SECRET_KEY or kernel.secret changed?). Please enter the keys again.';
$GLOBALS['TL_LANG']['ps_messages']['noIndexingKey'] = 'Semantic search: no indexing API key is stored. Please enter a key or create an account and top up credit via “Top up credit” in the section “Semantic search and AI”.';
$GLOBALS['TL_LANG']['ps_messages']['noSearchKey'] = 'Semantic search: the search needs a separate API key (scope inference:embedding). Without it the search stays full text only. The key can be created via “Top up credit” in the section “Semantic search and AI”.';
$GLOBALS['TL_LANG']['ps_messages']['sameKeys'] = 'Semantic search: indexing and search need separate API keys, so that a running indexing does not use up the rate limit of the search. Until then the search stays full text only.';
$GLOBALS['TL_LANG']['ps_messages']['creditEmpty'] = 'The credit is used up. Documents are transferred without vectors until the credit is topped up (section “Semantic search and AI” → “Top up credit”).';
$GLOBALS['TL_LANG']['ps_messages']['creditAvailable'] = 'Available credit: %s € net.';
$GLOBALS['TL_LANG']['ps_messages']['noCredit'] = 'No credit available.';
$GLOBALS['TL_LANG']['ps_messages']['scopesUnchecked'] = 'The scopes of the API keys could not be checked: %s';
$GLOBALS['TL_LANG']['ps_messages']['indexingScopesMissing'] = 'The indexing API key lacks the scopes: %s.';
$GLOBALS['TL_LANG']['ps_messages']['noBillingWrite'] = 'The indexing API key has no billing:write scope: no credit can be bought via “Top up credit”.';
$GLOBALS['TL_LANG']['ps_messages']['searchScopeMissing'] = 'The search API key lacks the scope inference:embedding.';
$GLOBALS['TL_LANG']['ps_messages']['searchScopesTooMany'] = 'The search API key has more scopes than needed (%s). Recommended: inference:embedding only.';
$GLOBALS['TL_LANG']['ps_messages']['chatScopeMissing'] = 'The AI answer API key lacks the scope inference:text.';
$GLOBALS['TL_LANG']['ps_messages']['chatScopesTooMany'] = 'The AI answer API key has more scopes than needed (%s). Recommended: inference:text only.';
$GLOBALS['TL_LANG']['ps_messages']['chatKeyMissing'] = 'AI answer: the credentials lack the API key with the scope inference:text.';
$GLOBALS['TL_LANG']['ps_messages']['chatKeyCreated'] = 'AI answer: the API key (scope inference:text) was created and stored encrypted in the credentials.';
$GLOBALS['TL_LANG']['ps_messages']['vectorsCatchUp'] = 'Semantic search: %d documents were transferred without vectors (e.g. before the API key was stored). They are now transferred again with vectors; passages already computed cost no credit.';
$GLOBALS['TL_LANG']['ps_messages']['chatKeyFailed'] = 'AI answer: the API key could not be created (the indexing key needs the scope keys:manage). Please enter a key with the scope inference:text in the credentials. %s';
$GLOBALS['TL_LANG']['ps_messages']['semanticNotReady'] = 'Semantic search: it is not fully set up in the credentials yet (checkbox, API keys for indexing and search). Until then the module searches the full text only.';
$GLOBALS['TL_LANG']['ps_messages']['purpose_indexing'] = 'indexing';
$GLOBALS['TL_LANG']['ps_messages']['purpose_search'] = 'search';
$GLOBALS['TL_LANG']['ps_messages']['keyRejected'] = 'The AI cloud rejects the API key for %s: %s';
$GLOBALS['TL_LANG']['ps_messages']['keyRejectedScope'] = 'The AI cloud rejects the API key for %s (missing scope %s): %s';
$GLOBALS['TL_LANG']['ps_messages']['noVectorSearch'] = 'The search server does not support vector search (OpenSearch 3 with the k-NN plugin required). No vectors are created.';
$GLOBALS['TL_LANG']['ps_messages']['noHybridSearch'] = 'The search server reports no hybrid search (neural search plugin or a newer version required). The text passages get vectors, but the search stays full text only.';
$GLOBALS['TL_LANG']['ps_messages']['indexError'] = 'Index %s: %s';
$GLOBALS['TL_LANG']['ps_messages']['vectorFieldMissing'] = 'Index %s: the vector field is added with the next transfer. Existing documents get their vectors with “prosearch:embeddings:backfill” (check the costs with --dry-run first).';

// Indexes
$GLOBALS['TL_LANG']['ps_messages']['indexEntryRemovedSoon'] = 'The entry is removed from the search index with the next transfer.';
$GLOBALS['TL_LANG']['ps_messages']['indexChangesQueued'] = 'The changes are applied to the search index with the next transfer (within a minute at the latest).';
$GLOBALS['TL_LANG']['ps_messages']['indexRemoveFailed'] = 'Entry %d could not be removed from the search index yet%s. It is marked for deletion and removed automatically as soon as the search server is reachable.';
$GLOBALS['TL_LANG']['ps_messages']['documentNotFound'] = 'The document was not found.';
$GLOBALS['TL_LANG']['ps_messages']['documentTransferred'] = 'The document was transferred to the search index.';
$GLOBALS['TL_LANG']['ps_messages']['documentRemoved'] = 'The document was marked for deletion and has been removed from the search index.';
$GLOBALS['TL_LANG']['ps_messages']['documentQueued'] = 'The document is queued and will be transferred with the next run.';
$GLOBALS['TL_LANG']['ps_messages']['errors'] = 'Errors: %s';

// Back end views
$GLOBALS['TL_LANG']['ps_messages']['analyticsTabs'] = 'Sections of the analytics';
$GLOBALS['TL_LANG']['ps_messages']['analyticsTab_search'] = 'Search and AI';
$GLOBALS['TL_LANG']['ps_messages']['analyticsTab_semantic'] = 'Semantic search';
$GLOBALS['TL_LANG']['ps_messages']['walletNeedsSemanticSearch'] = 'The credit is available once the semantic search is enabled in the credentials.';
$GLOBALS['TL_LANG']['ps_messages']['noscript'] = 'This view requires JavaScript.';
