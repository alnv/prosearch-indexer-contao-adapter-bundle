<?php

// Legends
$GLOBALS['TL_LANG']['tl_search_credentials']['search_proxy_legend'] = 'Serveur de recherche';
$GLOBALS['TL_LANG']['tl_search_credentials']['tokens_legend'] = 'Licence et jetons d’accès';
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddings_legend'] = 'Recherche sémantique et IA';
$GLOBALS['TL_LANG']['tl_search_credentials']['wallet_legend'] = 'Crédit (cloud IA)';

// License
$GLOBALS['TL_LANG']['tl_search_credentials']['id'] = ['ID', 'Identifiant unique de l’enregistrement.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['tstamp'] = ['Date de modification', 'Date et heure de la dernière modification.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['signature'] = ['Signature', 'Identifiant de cette installation. Il fait partie des noms d’index et est généré automatiquement.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['type'] = ['Offre', 'Type de connexion.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['licence'] = ['Licence', 'Connexion au serveur de recherche avec une clé de licence.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['proxyUrl'] = ['URL du serveur de recherche', 'URL de base sans /api/v1, p. ex. https://search.example.org. Vide = valeur par défaut configurée (PROSEARCH_PROXY_URL).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['proxyApiKey'] = ['Clé API du serveur de recherche', 'Facultatif, si le serveur en fournit une (en-tête X-Api-Key). Vide = PROSEARCH_PROXY_API_KEY.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['authToken'] = ['Jeton API', 'Jeton d’accès de la clé de licence. Il est transmis avec la clé et le domaine.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['keys'] = ['Clés de licence', 'Clé de licence par domaine. Sans domaine correspondant, la première clé est utilisée.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['key'] = ['Clé de licence', 'Clé de licence.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['domain'] = ['Domaine', 'Domaine pour lequel la clé est valable (sans protocole, p. ex. www.example.org).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['singleDocument'] = ['Regrouper tous les documents dans un index commun', 'Toutes les pages de tous les domaines (y compris externes) sont stockées dans le même index, ce qui permet de rechercher dans toutes les pages quel que soit le domaine.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['analyzer'] = ['Analyseur', 'Analyseur de l’index commun (uniquement avec « Regrouper tous les documents dans un index commun »).'];

// Search server detection (read-only, set automatically)
$GLOBALS['TL_LANG']['tl_search_credentials']['engineType'] = ['Serveur de recherche', 'Détecté automatiquement (OpenSearch/Elasticsearch).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineVersion'] = ['Version', 'Version du serveur de recherche.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineChunks'] = ['Passages de texte', 'Les passages de texte sont transférés (OpenSearch 3 ou plus récent).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineVectors'] = ['Recherche vectorielle', 'Plugin k-NN disponible (requis pour la recherche sémantique).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineHybrid'] = ['Recherche hybride', 'Plugins k-NN et neural search disponibles (requête hybride texte intégral et sens).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineCheckedAt'] = ['Détecté le', 'Date et heure de la dernière détection.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineError'] = ['Erreur de détection', 'Message d’erreur si le serveur de recherche n’a pas pu être détecté.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineConnection'] = ['Connexion détectée', 'Connexion à laquelle s’applique le résultat. Si elle change, une nouvelle détection a lieu.'];

// Semantic search and AI (AI cloud)
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsStatus'] = ['État', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['wallet'] = ['Crédit', 'Crédit du cloud IA : solde, recharges et factures'];
$GLOBALS['TL_LANG']['tl_search_credentials']['walletLink'] = ['Crédit', 'Créer le compte du cloud IA, recharger le crédit, consulter la consommation et les factures.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['walletOpen'] = 'Recharger le crédit';
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsEnabled'] = ['Activer la recherche sémantique', 'Les passages de texte sont analysés selon leur sens via le cloud IA (traitement dans l’UE) ; chaque recherche combine alors texte intégral et sens. Les contenus des pages et les requêtes sont transmis – à mentionner dans la politique de confidentialité, avec un contrat de sous-traitance.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotUrl'] = ['URL du cloud IA', 'Vide = valeur par défaut (BLUEBOT_API_URL). http n’est autorisé que pour localhost.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingDimensions'] = ['Dimensions', 'Longueur des vecteurs (par défaut : 1024). Toute modification nécessite une reconstruction de l’index (prosearch:index:rebuild).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotApiKey'] = ['Clé API d’indexation', 'Clé avec les droits inference:embedding et billing:read (achat de crédit : billing:write, création d’autres clés : keys:manage). Stockée chiffrée ; laisser vide pour conserver la clé enregistrée.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotSearchApiKey'] = ['Clé API de recherche', 'Clé distincte (droit inference:embedding) pour les recherches, afin qu’une indexation en cours n’épuise pas la limite de requêtes de la recherche. Stockée chiffrée.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotChatApiKey'] = ['Clé API réponse IA', 'Clé distincte (droit inference:text) pour les réponses de l’IA et les sources de données. Laisser vide : elle est créée automatiquement avec la clé d’indexation dès qu’un module frontal en a besoin. Stockée chiffrée.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['prosearch_wallet'] = ['Ouvrir le crédit', 'Crédit'];

// Status of the semantic search
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsStatusLabels'] = [
    'off' => 'désactivée (recherche plein texte uniquement)',
    'auth' => 'en pause : clé API refusée',
    'credit' => 'en pause : crédit épuisé',
    'indexOnly' => 'indexation active, recherche par le sens désactivée (clé de recherche manquante)',
    'active' => 'active',
    'state' => 'État',
    'model' => 'Vecteurs',
    'dimensions' => 'dimensions',
    'engine' => 'Recherche vectorielle (serveur)',
    'yesHybrid' => 'oui, recherche hybride disponible',
    'noHybrid' => 'k-NN oui, recherche hybride non (mettre à jour le serveur de recherche)',
    'no' => 'non',
    'vectors' => 'Passages avec vecteur',
    'pending' => 'Documents avec vecteurs en attente',
    'dbUpdate' => 'Mise à jour de la base de données en attente',
    'message' => 'Dernière erreur',
    'module' => 'Ouvrir les statistiques et la file d’attente sous « Analyse »',
];

// Messages
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotKeyInvalid'] = 'Ce n’est pas une clé API valide du cloud IA (sk_live_…).';
$GLOBALS['TL_LANG']['tl_search_credentials']['weightInvalid'] = 'Veuillez saisir une valeur entre 0 et 1, p. ex. 0.7.';
$GLOBALS['TL_LANG']['tl_search_credentials']['minScoreInvalid'] = 'Veuillez saisir une valeur entre 0 et 1 (p. ex. 0.2) ou laisser le champ vide.';

// Legacy fields (ProSearch < 4, direct connection to the cluster)
$GLOBALS['TL_LANG']['tl_search_credentials']['host'] = ['Host', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['port'] = ['Port', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['username'] = ['Nom d’utilisateur', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['password'] = ['Mot de passe', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['cloudid'] = ['Cloud ID', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['cert'] = ['Chemin du certificat', ''];

// Operations
$GLOBALS['TL_LANG']['tl_search_credentials']['edit'] = ['Modifier', 'Modifier l’enregistrement ID %s'];
$GLOBALS['TL_LANG']['tl_search_credentials']['delete'] = ['Supprimer', 'Supprimer l’enregistrement ID %s'];
$GLOBALS['TL_LANG']['tl_search_credentials']['show'] = ['Détails', 'Afficher les détails de l’enregistrement ID %s'];
