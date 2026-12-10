<?php

// Legends
$GLOBALS['TL_LANG']['tl_module']['search_legend'] = 'Paramètres de recherche';
$GLOBALS['TL_LANG']['tl_module']['toggle_legend'] = 'Bouton de recherche';
$GLOBALS['TL_LANG']['tl_module']['display_legend'] = 'Affichage des résultats';
$GLOBALS['TL_LANG']['tl_module']['ai_legend'] = 'Recherche sémantique et IA';
$GLOBALS['TL_LANG']['tl_module']['style_legend'] = 'Feuilles de style';

// Search
$GLOBALS['TL_LANG']['tl_module']['psLanguage'] = ['Langue (ISO 639)', 'Langue des documents recherchés, p. ex. « fr ». Elle doit correspondre à la langue définie dans l’arborescence du site. Vide = langue de la page actuelle.'];
$GLOBALS['TL_LANG']['tl_module']['psDomains'] = ['Domaines', 'Domaines recherchés. Séparez plusieurs domaines par des virgules.'];
$GLOBALS['TL_LANG']['tl_module']['psSearchCategories'] = ['Catégories', 'La recherche ne renvoie que les catégories sélectionnées, dans cet ordre. Aucune sélection = toutes les catégories.'];
$GLOBALS['TL_LANG']['tl_module']['psAutoCompletionType'] = ['Type de suggestions', '« Complétion de mots » propose des termes, « Résultats » affiche directement les pages correspondantes.'];
$GLOBALS['TL_LANG']['tl_module']['psReference'] = [];
$GLOBALS['TL_LANG']['tl_module']['psReference']['simple'] = ['Complétion de mots', 'Proposer des termes de recherche'];
$GLOBALS['TL_LANG']['tl_module']['psReference']['advanced'] = ['Résultats', 'Proposer directement les pages correspondantes'];
$GLOBALS['TL_LANG']['tl_module']['psOpenDocumentInBrowser'] = ['Ouvrir les documents dans le navigateur', 'Afficher les PDF et autres fichiers dans le navigateur au lieu de les télécharger.'];

// Search button
$GLOBALS['TL_LANG']['tl_module']['psSearchToggle'] = ['Afficher la barre de recherche après un clic sur le bouton', 'Le module n’affiche d’abord qu’un bouton de recherche (loupe) ; un clic ouvre la barre de recherche. Après une recherche, elle est déjà ouverte. Sans JavaScript, la barre est toujours visible.'];
$GLOBALS['TL_LANG']['tl_module']['psToggleStyle'] = ['Affichage', 'Façon dont la barre de recherche s’ouvre.'];
$GLOBALS['TL_LANG']['tl_module']['psToggleStyleOptions'] = [
    'inline' => 'En ligne (s’ouvre à côté ou sous le bouton, p. ex. dans l’en-tête)',
    'overlay' => 'Superposition (calque au-dessus de la page, plein écran sur mobile)',
];
$GLOBALS['TL_LANG']['tl_module']['psToggleLabel'] = ['Libellé du bouton', 'Texte visible à côté de la loupe. Vide = loupe seule (« Ouvrir la recherche » n’est alors lu que par les lecteurs d’écran).'];
$GLOBALS['TL_LANG']['tl_module']['psToggleCloseOutside'] = ['Fermer en cliquant à l’extérieur', 'En ligne : un clic à l’extérieur ou sur le fond assombri ferme la barre et les résultats ; le terme recherché est conservé. Superposition : un clic sur le fond assombri ferme le calque.'];

// Display of the results
$GLOBALS['TL_LANG']['tl_module']['psShowImage'] = ['Afficher l’image', 'Afficher l’image ou l’icône de fichier des résultats.'];
$GLOBALS['TL_LANG']['tl_module']['psImageSize'] = ['Taille de l’image', 'Vide = l’image est affichée dans sa taille d’origine.'];
$GLOBALS['TL_LANG']['tl_module']['psResultText'] = ['Texte des résultats', 'Texte sous le titre. L’extrait montre les passages contenant le terme ; sans correspondance, le début de la description.'];
$GLOBALS['TL_LANG']['tl_module']['psResultTextOptions'] = [
    'summary' => 'Extrait avec correspondances',
    'description' => 'Description',
    'both' => 'Description et extrait',
    'none' => 'Aucun texte',
];
$GLOBALS['TL_LANG']['tl_module']['psSummaryLength'] = ['Longueur de l’extrait', 'Nombre maximal de caractères (par défaut : 250).'];
$GLOBALS['TL_LANG']['tl_module']['psShowDocType'] = ['Afficher le type de fichier', 'Afficher le type de fichier des documents (p. ex. PDF) à côté du titre.'];
$GLOBALS['TL_LANG']['tl_module']['psHideElements'] = ['Masquer des éléments', 'Ces éléments ne sont pas affichés. « Afficher plus » apparaît toujours s’il y a d’autres résultats (nombre par page : « Éléments par page »).'];
$GLOBALS['TL_LANG']['tl_module']['psHideElementsOptions'] = [
    'url' => 'URL des résultats',
    'status' => 'Nombre de résultats (« x résultats pour … » ; l’annonce pour lecteurs d’écran est conservée)',
    'didYouMean' => '« Vouliez-vous dire … »',
    'categoryFilter' => 'Filtre par catégorie',
    'groupHeadings' => 'Titres des groupes de catégories (une seule liste continue)',
];
$GLOBALS['TL_LANG']['tl_module']['psResultsTemplate'] = ['Modèle des résultats', 'Modèle d’un résultat de recherche (par défaut : elasticsearch_result).'];
$GLOBALS['TL_LANG']['tl_module']['psPreventCssLoading'] = ['Ne pas charger les fichiers CSS', 'Ne pas inclure les feuilles de style fournies, p. ex. si le thème met lui-même en forme la recherche.'];

// Semantic search and AI
$GLOBALS['TL_LANG']['tl_module']['psSemanticSearch'] = ['Utiliser la recherche sémantique', 'Associe la recherche plein texte à une recherche par le sens (cloud IA, configuration sous « Identifiants »). Sans configuration, le module recherche uniquement dans le texte intégral. Les requêtes sont transmises au cloud IA.'];
$GLOBALS['TL_LANG']['tl_module']['psVectorWeight'] = ['Pondération de la recherche sémantique', 'Part de la recherche par le sens dans le score combiné (0–1). Vide = 0.7 par défaut, la recherche plein texte reçoit alors 0.3.'];
$GLOBALS['TL_LANG']['tl_module']['psMinScore'] = ['Score minimal (facultatif)', 'Les résultats sous ce score combiné (0–1) sont masqués, p. ex. 0.2. Vide = aucune limite.'];
$GLOBALS['TL_LANG']['tl_module']['psAiAnswer'] = ['Afficher la réponse de l’IA', 'Une réponse de l’IA fondée sur les passages trouvés apparaît au-dessus des résultats, avec sources et pouce levé/baissé. La requête et les passages sont transmis au cloud IA (traitement dans l’UE) – à mentionner dans la politique de confidentialité. Les coûts sont déduits du crédit.'];
$GLOBALS['TL_LANG']['tl_module']['psFunctions'] = ['Sources de données', 'Pour chaque recherche, l’IA décide si l’une de ces sources est interrogée ; ses résultats apparaissent dans une section distincte. Nécessite la clé « réponse IA » des identifiants, pas la recherche sémantique. Les requêtes sont transmises au cloud IA.'];
