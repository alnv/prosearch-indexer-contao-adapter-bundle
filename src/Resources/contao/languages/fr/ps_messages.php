<?php

// Back end messages (Helpers\Messages::get())

// Search server and license
$GLOBALS['TL_LANG']['ps_messages']['searchServerConnected'] = 'Connexion au serveur de recherche %s établie (%s %s).';
$GLOBALS['TL_LANG']['ps_messages']['searchServerBackendError'] = 'Le serveur de recherche %s est joignable mais signale une erreur.';
$GLOBALS['TL_LANG']['ps_messages']['searchServerUnreachable'] = 'Aucune connexion au serveur de recherche %s : %s';
$GLOBALS['TL_LANG']['ps_messages']['searchServerHttp'] = 'L’URL du serveur de recherche utilise http : la licence et le jeton API sont transmis en clair. Utilisez https en production.';
$GLOBALS['TL_LANG']['ps_messages']['licenseRejected'] = 'Licence : %s';
$GLOBALS['TL_LANG']['ps_messages']['licenseInvalid'] = 'La licence n’est pas valide.';
$GLOBALS['TL_LANG']['ps_messages']['licenseUnverifiable'] = 'La licence pour %s n’a pas pu être vérifiée, le serveur de recherche %s est injoignable : %s';
$GLOBALS['TL_LANG']['ps_messages']['licenseInvalidDomain'] = 'La licence pour %s n’est pas valide. %s';
$GLOBALS['TL_LANG']['ps_messages']['licenseBuy'] = 'Vous pouvez obtenir une licence sur https://app.sineos.de.';
$GLOBALS['TL_LANG']['ps_messages']['engineDetected'] = 'Serveur de recherche : %s – passages pour la recherche sémantique : %s.';
$GLOBALS['TL_LANG']['ps_messages']['engineUnknown'] = 'Le serveur de recherche n’a pas pu être détecté, les passages ne sont pas transférés : %s';
$GLOBALS['TL_LANG']['ps_messages']['chunksYes'] = 'oui';
$GLOBALS['TL_LANG']['ps_messages']['chunksNo'] = 'non (OpenSearch 3 ou plus récent requis)';

// AI cloud (semantic search, AI answer, credit)
$GLOBALS['TL_LANG']['ps_messages']['aiCloudConnected'] = 'Connexion au cloud IA (%s) établie : %d dimensions, %s € HT par million de jetons.';
$GLOBALS['TL_LANG']['ps_messages']['aiCloudUnreachable'] = 'Aucune connexion au cloud IA (%s) : %s';
$GLOBALS['TL_LANG']['ps_messages']['aiCloudHttp'] = 'L’URL du cloud IA utilise http : clés API, contenus et requêtes sont transmis en clair. Utilisez https en production.';
$GLOBALS['TL_LANG']['ps_messages']['modelUnavailable'] = 'Le cloud IA (%s) ne propose pas le modèle configuré.';
$GLOBALS['TL_LANG']['ps_messages']['keyUnreadable'] = 'Une clé API enregistrée ne peut pas être déchiffrée (PROSEARCH_SECRET_KEY ou kernel.secret modifié ?). Veuillez ressaisir les clés.';
$GLOBALS['TL_LANG']['ps_messages']['noIndexingKey'] = 'Recherche sémantique : aucune clé API d’indexation n’est enregistrée. Saisissez une clé ou créez un compte et rechargez du crédit via « Recharger le crédit » dans la section « Recherche sémantique et IA ».';
$GLOBALS['TL_LANG']['ps_messages']['noSearchKey'] = 'Recherche sémantique : la recherche nécessite une clé API distincte (droit inference:embedding). Sans elle, seule la recherche plein texte est utilisée. La clé peut être créée via « Recharger le crédit » dans la section « Recherche sémantique et IA ».';
$GLOBALS['TL_LANG']['ps_messages']['sameKeys'] = 'Recherche sémantique : l’indexation et la recherche nécessitent des clés API distinctes, afin qu’une indexation en cours n’épuise pas la limite de la recherche. D’ici là, seule la recherche plein texte est utilisée.';
$GLOBALS['TL_LANG']['ps_messages']['creditEmpty'] = 'Le crédit est épuisé. Les documents sont transférés sans vecteurs jusqu’à la recharge du crédit (section « Recherche sémantique et IA » → « Recharger le crédit »).';
$GLOBALS['TL_LANG']['ps_messages']['creditAvailable'] = 'Crédit disponible : %s € HT.';
$GLOBALS['TL_LANG']['ps_messages']['noCredit'] = 'Aucun crédit disponible.';
$GLOBALS['TL_LANG']['ps_messages']['scopesUnchecked'] = 'Les droits des clés API n’ont pas pu être vérifiés : %s';
$GLOBALS['TL_LANG']['ps_messages']['indexingScopesMissing'] = 'Il manque à la clé API d’indexation les droits : %s.';
$GLOBALS['TL_LANG']['ps_messages']['noBillingWrite'] = 'La clé API d’indexation n’a pas le droit billing:write : aucun achat n’est possible via « Recharger le crédit ».';
$GLOBALS['TL_LANG']['ps_messages']['searchScopeMissing'] = 'Il manque à la clé API de recherche le droit inference:embedding.';
$GLOBALS['TL_LANG']['ps_messages']['searchScopesTooMany'] = 'La clé API de recherche a plus de droits que nécessaire (%s). Recommandé : uniquement inference:embedding.';
$GLOBALS['TL_LANG']['ps_messages']['chatScopeMissing'] = 'Il manque à la clé API « réponse IA » le droit inference:text.';
$GLOBALS['TL_LANG']['ps_messages']['chatScopesTooMany'] = 'La clé API « réponse IA » a plus de droits que nécessaire (%s). Recommandé : uniquement inference:text.';
$GLOBALS['TL_LANG']['ps_messages']['chatKeyMissing'] = 'Réponse IA : la clé API avec le droit inference:text manque dans les identifiants.';
$GLOBALS['TL_LANG']['ps_messages']['chatKeyCreated'] = 'Réponse IA : la clé API (droit inference:text) a été créée et enregistrée chiffrée dans les identifiants.';
$GLOBALS['TL_LANG']['ps_messages']['vectorsCatchUp'] = 'Recherche sémantique : %d documents ont été transférés sans vecteurs (p. ex. avant l’enregistrement de la clé API). Ils sont maintenant transférés à nouveau avec vecteurs ; les passages déjà calculés ne consomment pas de crédit.';
$GLOBALS['TL_LANG']['ps_messages']['chatKeyFailed'] = 'Réponse IA : la clé API n’a pas pu être créée (la clé d’indexation nécessite le droit keys:manage). Saisissez une clé avec le droit inference:text dans les identifiants. %s';
$GLOBALS['TL_LANG']['ps_messages']['semanticNotReady'] = 'Recherche sémantique : elle n’est pas encore entièrement configurée dans les identifiants (case à cocher, clés API d’indexation et de recherche). D’ici là, le module recherche uniquement en plein texte.';
$GLOBALS['TL_LANG']['ps_messages']['purpose_indexing'] = 'l’indexation';
$GLOBALS['TL_LANG']['ps_messages']['purpose_search'] = 'la recherche';
$GLOBALS['TL_LANG']['ps_messages']['keyRejected'] = 'Le cloud IA refuse la clé API pour %s : %s';
$GLOBALS['TL_LANG']['ps_messages']['keyRejectedScope'] = 'Le cloud IA refuse la clé API pour %s (droit manquant %s) : %s';
$GLOBALS['TL_LANG']['ps_messages']['noVectorSearch'] = 'Le serveur de recherche ne prend pas en charge la recherche vectorielle (OpenSearch 3 avec plugin k-NN requis). Aucun vecteur n’est créé.';
$GLOBALS['TL_LANG']['ps_messages']['noHybridSearch'] = 'Le serveur de recherche n’indique pas de recherche hybride (plugin neural search ou version plus récente requis). Les passages reçoivent des vecteurs, mais la recherche reste en plein texte.';
$GLOBALS['TL_LANG']['ps_messages']['indexError'] = 'Index %s : %s';
$GLOBALS['TL_LANG']['ps_messages']['vectorFieldMissing'] = 'Index %s : le champ vectoriel sera ajouté au prochain transfert. Les documents existants reçoivent leurs vecteurs avec « prosearch:embeddings:backfill » (vérifiez d’abord les coûts avec --dry-run).';

// Indexes
$GLOBALS['TL_LANG']['ps_messages']['indexEntryRemovedSoon'] = 'L’entrée sera retirée de l’index au prochain transfert.';
$GLOBALS['TL_LANG']['ps_messages']['indexChangesQueued'] = 'Les modifications seront reprises dans l’index au prochain transfert (au plus tard dans une minute).';
$GLOBALS['TL_LANG']['ps_messages']['indexRemoveFailed'] = 'L’entrée %d n’a pas encore pu être retirée de l’index%s. Elle est marquée pour suppression et sera retirée automatiquement dès que le serveur de recherche sera joignable.';
$GLOBALS['TL_LANG']['ps_messages']['documentNotFound'] = 'Le document est introuvable.';
$GLOBALS['TL_LANG']['ps_messages']['documentTransferred'] = 'Le document a été transféré dans l’index.';
$GLOBALS['TL_LANG']['ps_messages']['documentRemoved'] = 'Le document était marqué pour suppression et a été retiré de l’index.';
$GLOBALS['TL_LANG']['ps_messages']['documentQueued'] = 'Le document est en file d’attente et sera transféré au prochain passage.';
$GLOBALS['TL_LANG']['ps_messages']['errors'] = 'Erreurs : %s';

// Back end views
$GLOBALS['TL_LANG']['ps_messages']['analyticsTabs'] = 'Sections de l’analyse';
$GLOBALS['TL_LANG']['ps_messages']['analyticsTab_search'] = 'Recherche et IA';
$GLOBALS['TL_LANG']['ps_messages']['analyticsTab_semantic'] = 'Recherche sémantique';
$GLOBALS['TL_LANG']['ps_messages']['walletNeedsSemanticSearch'] = 'Le crédit est disponible dès que la recherche sémantique est activée dans les identifiants.';
$GLOBALS['TL_LANG']['ps_messages']['noscript'] = 'Cette vue nécessite JavaScript.';
