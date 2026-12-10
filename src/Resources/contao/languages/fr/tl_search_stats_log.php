<?php

// Fields
$GLOBALS['TL_LANG']['tl_search_stats_log']['id'] = ['ID', 'Identifiant unique de l’entrée.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['tstamp'] = ['Date', 'Date et heure de la recherche. Pour les anciennes données importées, date de la dernière recherche de ce terme.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['keyword'] = ['Terme de recherche', 'Terme saisi.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['hits'] = ['Résultats', 'Nombre de résultats.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['clicks'] = ['Clics', 'Clics sur les résultats.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['urls'] = ['Pages consultées', 'Résultats cliqués après cette recherche.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['types'] = ['Contexte', 'Catégories de la recherche.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['source'] = ['Source', 'Page sur laquelle la recherche a été faite.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['mode'] = ['Mode de recherche', 'Hybride (texte intégral et sens), hybride avec requête en cache ou texte intégral en secours.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['legacy'] = ['Anciennes données', 'Importées des anciennes statistiques (tl_search_stats).'];

// Operations
$GLOBALS['TL_LANG']['tl_search_stats_log']['delete'] = ['Supprimer', 'Supprimer l’entrée ID %s'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['show'] = ['Détails', 'Afficher les détails de l’entrée ID %s'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['export_terms'] = ['Exporter les termes', 'Exporter les termes avec nombre, résultats et clics en CSV'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['export_log'] = ['Exporter le journal', 'Exporter toutes les entrées du journal en CSV'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['clear_log'] = ['Vider le journal', 'Supprimer toutes les entrées du journal'];

// Messages
$GLOBALS['TL_LANG']['tl_search_stats_log']['clearConfirm'] = 'Voulez-vous vraiment supprimer tout le journal des recherches, anciennes données comprises ? Cette action est irréversible.';
$GLOBALS['TL_LANG']['tl_search_stats_log']['cleared'] = 'Le journal des recherches a été vidé.';

// References
$GLOBALS['TL_LANG']['tl_search_stats_log']['modes'] = [
    '' => 'Texte intégral',
    'bm25' => 'Texte intégral',
    'hybrid' => 'Hybride',
    'hybrid_cached' => 'Hybride (cache)',
    'fallback' => 'Texte intégral (secours)',
];
$GLOBALS['TL_LANG']['tl_search_stats_log']['csv'] = [
    'date' => 'Date',
    'keyword' => 'Terme de recherche',
    'hits' => 'Résultats',
    'clicks' => 'Clics',
    'urls' => 'Pages consultées',
    'types' => 'Contexte',
    'source' => 'Source',
    'legacy' => 'Anciennes données',
    'searches' => 'Recherches',
    'avg_hits' => 'Résultats (moy.)',
    'zero' => 'Recherches sans résultat',
    'first' => 'Première recherche',
    'last' => 'Dernière recherche',
];
