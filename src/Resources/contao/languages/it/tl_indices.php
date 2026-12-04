<?php

use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;

$GLOBALS['TL_LANG']['tl_indices']['types_legend'] = 'Tipi di contenuto';
$GLOBALS['TL_LANG']['tl_indices']['meta_legend'] = 'Metadati';
$GLOBALS['TL_LANG']['tl_indices']['page_legend'] = 'Pagina';
$GLOBALS['TL_LANG']['tl_indices']['settings_legend'] = 'Impostazioni';
$GLOBALS['TL_LANG']['tl_indices']['document_legend'] = 'Contenuto indicizzato';
$GLOBALS['TL_LANG']['tl_indices']['protected_legend'] = 'Protezione dell’accesso';

$GLOBALS['TL_LANG']['tl_indices']['types'] = ['Tipi di contenuto', 'I tipi di contenuto a cui appartiene questo documento.'];
$GLOBALS['TL_LANG']['tl_indices']['title'] = ['Titolo', 'Il titolo mostrato nei risultati della ricerca.'];
$GLOBALS['TL_LANG']['tl_indices']['description'] = ['Descrizione', 'La descrizione mostrata nei risultati della ricerca.'];
$GLOBALS['TL_LANG']['tl_indices']['url'] = ['URL', 'L’indirizzo della pagina indicizzata.'];
$GLOBALS['TL_LANG']['tl_indices']['domain'] = ['Dominio', ''];
$GLOBALS['TL_LANG']['tl_indices']['images'] = ['Immagini di anteprima', ''];
$GLOBALS['TL_LANG']['tl_indices']['document'] = ['Dati', ''];
$GLOBALS['TL_LANG']['tl_indices']['last_indexed'] = ['Ultima indicizzazione', ''];
$GLOBALS['TL_LANG']['tl_indices']['state'] = ['Stato', ''];
$GLOBALS['TL_LANG']['tl_indices']['language'] = ['Lingua', ''];
$GLOBALS['TL_LANG']['tl_indices']['doc_type'] = ['Tipo di documento', ''];
$GLOBALS['TL_LANG']['tl_indices']['origin_url'] = ['URL originale', ''];
$GLOBALS['TL_LANG']['tl_indices']['pageId'] = ['Pagina', ''];
$GLOBALS['TL_LANG']['tl_indices']['protected'] = ['Proteggi documento', 'Mostrare il documento nella ricerca solo a determinati gruppi di membri.'];
$GLOBALS['TL_LANG']['tl_indices']['groups'] = ['Gruppi di membri autorizzati', 'Solo i membri di questi gruppi trovano il documento nella ricerca.'];
$GLOBALS['TL_LANG']['tl_indices']['vector_files'] = ['Crea file vettoriale', ''];
$GLOBALS['TL_LANG']['tl_indices']['reindex'] = ['Reindicizza la pagina', ''];
$GLOBALS['TL_LANG']['tl_indices']['settings'] = ['Impostazioni di ricerca', 'Definire come questo documento viene indicizzato e mostrato nella ricerca.'];

$GLOBALS['TL_LANG']['tl_indices']['indices_text'] = ['Testo', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_strong'] = ['Testo evidenziato', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h1'] = ['Titolo H1', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h2'] = ['Titolo H2', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h3'] = ['Titolo H3', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h4'] = ['Titolo H4', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h5'] = ['Titolo H5', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h6'] = ['Titolo H6', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_document'] = ['Testo del PDF', ''];

$GLOBALS['TL_LANG']['tl_indices']['settings_options'] = [
    'preventIndexMetadata' => 'Non sovrascrivere titolo, descrizione e immagine alla prossima indicizzazione',
    'preventIndex' => 'Non reindicizzare',
    'doNotShow' => 'Nascondi nella ricerca'
];

$GLOBALS['TL_LANG']['tl_indices']['states'][States::ACTIVE] = 'Attivo';
$GLOBALS['TL_LANG']['tl_indices']['states'][States::DELETE] = 'Eliminato';
