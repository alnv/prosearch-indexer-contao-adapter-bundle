<?php

$GLOBALS['TL_LANG']['tl_module']['search_legend'] = 'Paramètres de recherche';
$GLOBALS['TL_LANG']['tl_module']['style_legend'] = 'Apparence';
$GLOBALS['TL_LANG']['tl_module']['open_ai_legend'] = 'Paramètres OpenAI';

$GLOBALS['TL_LANG']['tl_module']['psSearchCategories'] = ['Catégories', 'La recherche ne renvoie que des résultats des catégories sélectionnées. Sans sélection, toutes les catégories sont parcourues.'];
$GLOBALS['TL_LANG']['tl_module']['psAutoCompletionType'] = ['Type de suggestions', 'Définit si des complétions de mots ou des résultats de recherche sont proposés pendant la saisie.'];
$GLOBALS['TL_LANG']['tl_module']['psResultsTemplate'] = ['Template de résultat', 'Le template utilisé pour afficher un résultat de recherche.'];
$GLOBALS['TL_LANG']['tl_module']['psAnalyzer'] = ['Analyseur de recherche', 'L’analyseur utilisé pour traiter la requête.'];
$GLOBALS['TL_LANG']['tl_module']['psOpenDocumentInBrowser'] = ['Ouvrir les documents dans le navigateur', 'Les fichiers comme les PDF sont affichés dans le navigateur au lieu d’être téléchargés.'];
$GLOBALS['TL_LANG']['tl_module']['psDomains'] = ['Domaines', 'Les domaines à parcourir. Séparez plusieurs domaines par des virgules.'];
$GLOBALS['TL_LANG']['tl_module']['psUseRichSnippets'] = ['Utiliser les rich snippets', 'Afficher des données structurées (p. ex. FAQ) dans les résultats de recherche.'];
$GLOBALS['TL_LANG']['tl_module']['psLanguage'] = ['Langue (ISO 639)', 'La langue de recherche. Elle doit correspondre à la langue de la racine du site dans l’arborescence.'];
$GLOBALS['TL_LANG']['tl_module']['psPreventCssLoading'] = ['Ne pas charger de fichiers CSS', 'Ne pas intégrer les feuilles de style fournies, p. ex. si le thème apporte ses propres styles.'];

$GLOBALS['TL_LANG']['tl_module']['psOpenAssistant'] = ['Assistant', 'Assurez-vous que l’assistant utilise un vector store contenant les documents Elasticsearch.'];
$GLOBALS['TL_LANG']['tl_module']['psUseOpenAi'] = ['Utiliser OpenAI', 'Si Elasticsearch ne renvoie pas de résultats pertinents, OpenAI répond à la requête.'];
$GLOBALS['TL_LANG']['tl_module']['psOpenAiRelevance'] = ['Seuil de pertinence', 'OpenAI intervient à partir de ce score de pertinence. Avec la valeur 40, par exemple, OpenAI est utilisé lorsque les résultats d’Elasticsearch ont un score de 40 ou moins. OpenAI n’est ainsi sollicité que pour des résultats peu pertinents.'];

$GLOBALS['TL_LANG']['tl_module']['psReference'] = [];
$GLOBALS['TL_LANG']['tl_module']['psReference']['simple'] = ['Complétion de mots', ''];
$GLOBALS['TL_LANG']['tl_module']['psReference']['advanced'] = ['Résultats de recherche', ''];
