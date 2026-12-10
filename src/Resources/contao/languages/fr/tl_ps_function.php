<?php

// Legends
$GLOBALS['TL_LANG']['tl_ps_function']['title_legend'] = 'Source de données';
$GLOBALS['TL_LANG']['tl_ps_function']['ai_legend'] = 'Description pour l’IA';
$GLOBALS['TL_LANG']['tl_ps_function']['request_legend'] = 'Requête';
$GLOBALS['TL_LANG']['tl_ps_function']['mapping_legend'] = 'Correspondance de la réponse (chemins JSON)';
$GLOBALS['TL_LANG']['tl_ps_function']['limit_legend'] = 'Limites et cache';
$GLOBALS['TL_LANG']['tl_ps_function']['test_legend'] = 'Test';

// Data source
$GLOBALS['TL_LANG']['tl_ps_function']['title'] = ['Titre', 'Nom dans l’administration.'];
$GLOBALS['TL_LANG']['tl_ps_function']['name'] = ['Nom de la fonction', 'Nom unique pour l’IA : minuscules, chiffres et « _ » uniquement, p. ex. find_products.'];
$GLOBALS['TL_LANG']['tl_ps_function']['heading'] = ['Titre sur le site', 'Titre de la section de résultats, p. ex. « Produits correspondants ». Vide = titre.'];
$GLOBALS['TL_LANG']['tl_ps_function']['published'] = ['Active', 'La source peut être sélectionnée dans les modules du site.'];

// Description for the AI
$GLOBALS['TL_LANG']['tl_ps_function']['description'] = ['Description pour l’IA', 'Que renvoie la source et quand l’utiliser ? Exemple : « Trouve des produits par catégorie, prix et taille. À utiliser pour les questions sur les produits, les prix ou la disponibilité. »'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameters'] = ['Paramètres', 'Valeurs que l’IA déduit de la recherche. Les espaces réservés comme {price_max} dans l’URL sont remplacés ; les autres paramètres sont envoyés en query string (GET) ou en corps JSON (POST).'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterName'] = ['Nom'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterType'] = ['Type'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterDescription'] = ['Description pour l’IA'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterOptions'] = ['Options (séparées par des virgules)'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterRequired'] = ['Obligatoire'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterTypes'] = [
    'string' => 'Texte',
    'integer' => 'Entier',
    'number' => 'Nombre',
    'boolean' => 'Oui/non',
    'date' => 'Date (AAAA-MM-JJ)',
    'enum' => 'Choix',
];

// Request
$GLOBALS['TL_LANG']['tl_ps_function']['method'] = ['Méthode', 'Requêtes en lecture seule : la source ne doit rien modifier (pas de commande, pas de panier).'];
$GLOBALS['TL_LANG']['tl_ps_function']['url'] = ['URL', 'URL https absolue de l’API ; espaces réservés uniquement dans le chemin et la requête, p. ex. https://api.example.org/products?max={price_max}.'];
$GLOBALS['TL_LANG']['tl_ps_function']['headers'] = ['En-têtes supplémentaires', 'En-têtes fixes de la requête. Pas de secrets – utilisez « Authentification ».'];
$GLOBALS['TL_LANG']['tl_ps_function']['headerName'] = ['Nom'];
$GLOBALS['TL_LANG']['tl_ps_function']['headerValue'] = ['Valeur'];
$GLOBALS['TL_LANG']['tl_ps_function']['authType'] = ['Authentification', 'Clé serveur fixe de l’API.'];
$GLOBALS['TL_LANG']['tl_ps_function']['authTypes'] = [
    'none' => 'Aucune',
    'header' => 'Clé API dans l’en-tête',
    'bearer' => 'Jeton Bearer',
    'query' => 'Clé API en paramètre de requête',
];
$GLOBALS['TL_LANG']['tl_ps_function']['authName'] = ['Nom de l’en-tête ou du paramètre', 'p. ex. X-Api-Key ou api_key.'];
$GLOBALS['TL_LANG']['tl_ps_function']['authSecret'] = ['Clé', 'Stockée chiffrée, jamais affichée dans le formulaire.'];

// Response mapping
$GLOBALS['TL_LANG']['tl_ps_function']['itemsPath'] = ['Chemin de la liste', 'p. ex. data.items ; vide = la réponse est elle-même la liste.'];
$GLOBALS['TL_LANG']['tl_ps_function']['titlePath'] = ['Titre', 'Chemin dans une entrée, par défaut : title.'];
$GLOBALS['TL_LANG']['tl_ps_function']['urlPath'] = ['URL', 'Chemin de la page de détail, par défaut : url.'];
$GLOBALS['TL_LANG']['tl_ps_function']['textPath'] = ['Texte', 'Description courte (facultatif).'];
$GLOBALS['TL_LANG']['tl_ps_function']['imagePath'] = ['Image', 'URL de l’image (facultatif, http/https uniquement).'];
$GLOBALS['TL_LANG']['tl_ps_function']['datePath'] = ['Date', 'Date ou heure (facultatif ; les valeurs ISO sont formatées).'];
$GLOBALS['TL_LANG']['tl_ps_function']['urlBase'] = ['URL de base', 'Pour les URL et images relatives de l’API (facultatif).'];

// Limits and cache
$GLOBALS['TL_LANG']['tl_ps_function']['maxItems'] = ['Entrées maximales', 'Nombre maximal de résultats affichés (valeur par défaut et plafond selon la configuration).'];
$GLOBALS['TL_LANG']['tl_ps_function']['timeout'] = ['Délai (secondes)', 'Au-delà, la section n’est pas affichée. Par défaut : 3.'];
$GLOBALS['TL_LANG']['tl_ps_function']['cacheTtl'] = ['Cache (secondes)', 'Durée pendant laquelle les requêtes identiques sont servies depuis le cache ; 0 = pas de cache.'];

// Test
$GLOBALS['TL_LANG']['tl_ps_function']['testQuery'] = ['Recherche de test', 'Pour « Tester » : l’IA décide comme dans la recherche si la source est appelée et avec quelles valeurs.'];
$GLOBALS['TL_LANG']['tl_ps_function']['testArguments'] = ['Paramètres de test (JSON)', 'Sans recherche de test : valeurs fixes, p. ex. {"price_max": 120}.'];

// Operations
$GLOBALS['TL_LANG']['tl_ps_function']['new'] = ['Nouvelle source', 'Créer une source de données'];
$GLOBALS['TL_LANG']['tl_ps_function']['edit'] = ['Modifier', 'Modifier la source ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['copy'] = ['Dupliquer', 'Dupliquer la source ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['test'] = ['Tester', 'Tester la source ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['toggle'] = ['Activer/désactiver', 'Activer/désactiver la source ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['delete'] = ['Supprimer', 'Supprimer la source ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['show'] = ['Détails', 'Afficher les détails de la source ID %s'];

// Messages
$GLOBALS['TL_LANG']['tl_ps_function']['nameInvalid'] = 'Uniquement minuscules, chiffres et « _ », en commençant par une lettre (pas « no_api_needed »).';
$GLOBALS['TL_LANG']['tl_ps_function']['nameExists'] = 'Ce nom est déjà utilisé par une autre source.';
$GLOBALS['TL_LANG']['tl_ps_function']['urlInvalid'] = 'Veuillez saisir une URL absolue (https://…) ; espaces réservés comme {price_max} uniquement dans le chemin et la requête.';
$GLOBALS['TL_LANG']['tl_ps_function']['parameterInvalid'] = 'Nom de paramètre invalide « %s » (lettres, chiffres et « _ »).';
$GLOBALS['TL_LANG']['tl_ps_function']['optionsMissing'] = 'Le paramètre « %s » de type « Choix » nécessite des options (séparées par des virgules).';
$GLOBALS['TL_LANG']['tl_ps_function']['placeholderMissing'] = 'L’URL utilise des espaces réservés sans paramètre : %s.';
$GLOBALS['TL_LANG']['tl_ps_function']['testArgumentsInvalid'] = 'Veuillez saisir les paramètres de test sous forme d’objet JSON, p. ex. {"price_max": 120}.';
$GLOBALS['TL_LANG']['tl_ps_function']['unpublished'] = 'inactive';
$GLOBALS['TL_LANG']['tl_ps_function']['testNotFound'] = 'Source de données introuvable.';
$GLOBALS['TL_LANG']['tl_ps_function']['testNoChatKey'] = 'La décision de l’IA nécessite la clé API « réponse IA » (identifiants).';
$GLOBALS['TL_LANG']['tl_ps_function']['testNoCall'] = 'L’IA n’appelle pas la source pour « %s » (%s).';
$GLOBALS['TL_LANG']['tl_ps_function']['testCall'] = 'L’IA appelle la source avec : %s';
$GLOBALS['TL_LANG']['tl_ps_function']['testArgumentsUsed'] = 'Paramètres de test : %s';
$GLOBALS['TL_LANG']['tl_ps_function']['testResult'] = '%d résultats en %d ms.';
$GLOBALS['TL_LANG']['tl_ps_function']['testEmpty'] = 'Veuillez saisir une recherche ou des paramètres de test et enregistrer la source.';
$GLOBALS['TL_LANG']['tl_ps_function']['column_title'] = 'Titre';
$GLOBALS['TL_LANG']['tl_ps_function']['column_url'] = 'URL';
$GLOBALS['TL_LANG']['tl_ps_function']['column_text'] = 'Texte';
$GLOBALS['TL_LANG']['tl_ps_function']['column_date'] = 'Date';
$GLOBALS['TL_LANG']['tl_ps_function']['column_image'] = 'Image';
