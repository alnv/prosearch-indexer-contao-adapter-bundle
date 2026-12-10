<?php

// Fields
$GLOBALS['TL_LANG']['tl_search_stats_log']['id'] = ['ID', 'ID univoco della voce.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['tstamp'] = ['Data', 'Data e ora della ricerca. Per i dati storici importati, data dell’ultima ricerca di questo termine.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['keyword'] = ['Termine di ricerca', 'Termine inserito.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['hits'] = ['Risultati', 'Numero di risultati.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['clicks'] = ['Clic', 'Clic sui risultati.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['urls'] = ['Pagine visitate', 'Risultati cliccati dopo questa ricerca.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['types'] = ['Contesto', 'Categorie della ricerca.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['source'] = ['Origine', 'Pagina in cui è stata fatta la ricerca.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['mode'] = ['Modalità di ricerca', 'Ibrida (full-text e significato), ibrida con query in cache o full-text come ripiego.'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['legacy'] = ['Dati storici', 'Importati dalle statistiche precedenti (tl_search_stats).'];

// Operations
$GLOBALS['TL_LANG']['tl_search_stats_log']['delete'] = ['Elimina', 'Elimina la voce ID %s'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['show'] = ['Dettagli', 'Mostra i dettagli della voce ID %s'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['export_terms'] = ['Esporta termini', 'Esporta i termini con numero, risultati e clic in CSV'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['export_log'] = ['Esporta registro', 'Esporta tutte le voci del registro in CSV'];
$GLOBALS['TL_LANG']['tl_search_stats_log']['clear_log'] = ['Svuota registro', 'Elimina tutte le voci del registro'];

// Messages
$GLOBALS['TL_LANG']['tl_search_stats_log']['clearConfirm'] = 'Eliminare l’intero registro delle ricerche, inclusi i dati storici? L’operazione non può essere annullata.';
$GLOBALS['TL_LANG']['tl_search_stats_log']['cleared'] = 'Il registro delle ricerche è stato svuotato.';

// References
$GLOBALS['TL_LANG']['tl_search_stats_log']['modes'] = [
    '' => 'Full-text',
    'bm25' => 'Full-text',
    'hybrid' => 'Ibrida',
    'hybrid_cached' => 'Ibrida (cache)',
    'fallback' => 'Full-text (ripiego)',
];
$GLOBALS['TL_LANG']['tl_search_stats_log']['csv'] = [
    'date' => 'Data',
    'keyword' => 'Termine di ricerca',
    'hits' => 'Risultati',
    'clicks' => 'Clic',
    'urls' => 'Pagine visitate',
    'types' => 'Contesto',
    'source' => 'Origine',
    'legacy' => 'Dati storici',
    'searches' => 'Ricerche',
    'avg_hits' => 'Risultati (media)',
    'zero' => 'Ricerche senza risultati',
    'first' => 'Prima ricerca',
    'last' => 'Ultima ricerca',
];
