<?php

use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;

// Legends
$GLOBALS['TL_LANG']['tl_indices']['settings_legend'] = 'Impostazioni';
$GLOBALS['TL_LANG']['tl_indices']['types_legend'] = 'Categorie';
$GLOBALS['TL_LANG']['tl_indices']['page_legend'] = 'Pagina';
$GLOBALS['TL_LANG']['tl_indices']['meta_legend'] = 'Metadati';
$GLOBALS['TL_LANG']['tl_indices']['document_legend'] = 'Contenuto indicizzato';
$GLOBALS['TL_LANG']['tl_indices']['protected_legend'] = 'Protezione dell’accesso';

// Fields
$GLOBALS['TL_LANG']['tl_indices']['id'] = ['ID', 'ID univoco del record; è anche l’ID del documento nell’indice.'];
$GLOBALS['TL_LANG']['tl_indices']['tstamp'] = ['Data di modifica', 'Data e ora dell’ultima modifica del record.'];
$GLOBALS['TL_LANG']['tl_indices']['settings'] = ['Impostazioni di ricerca', 'Definisce come viene trattato il documento alla prossima indicizzazione.'];
$GLOBALS['TL_LANG']['tl_indices']['state'] = ['Stato', '«Attivo»: il documento è ricercabile. «Eliminato»: verrà rimosso dall’indice al prossimo trasferimento.'];
$GLOBALS['TL_LANG']['tl_indices']['types'] = ['Categorie', 'Categorie del documento. La ricerca filtra e raggruppa in base a esse.'];
$GLOBALS['TL_LANG']['tl_indices']['domain'] = ['Dominio', 'Dominio con cui il documento è raggiungibile. Determina la chiave di licenza.'];
$GLOBALS['TL_LANG']['tl_indices']['url'] = ['URL', 'Indirizzo del documento. Ogni URL compare una sola volta.'];
$GLOBALS['TL_LANG']['tl_indices']['url_hash'] = ['Hash dell’URL', 'SHA-1 dell’URL (chiave univoca, impostata automaticamente).'];
$GLOBALS['TL_LANG']['tl_indices']['origin_url'] = ['URL originale', 'Indirizzo in cui è stato trovato il documento, ad es. prima di un reindirizzamento.'];
$GLOBALS['TL_LANG']['tl_indices']['language'] = ['Lingua', 'Lingua del documento (ad es. «it»). La ricerca restituisce solo documenti nella lingua del modulo o della pagina.'];
$GLOBALS['TL_LANG']['tl_indices']['pageId'] = ['Pagina', 'Pagina Contao su cui è stato indicizzato il documento.'];
$GLOBALS['TL_LANG']['tl_indices']['rootId'] = ['Radice del sito', 'ID della radice del sito. Determina l’indice del documento.'];
$GLOBALS['TL_LANG']['tl_indices']['doc_type'] = ['Tipo di documento', '«page» per le pagine, «file» o il tipo di file per documenti come i PDF.'];
$GLOBALS['TL_LANG']['tl_indices']['title'] = ['Titolo', 'Titolo del risultato. Modificabile solo con «Non aggiornare titolo, descrizione e immagine» o «Impedire la reindicizzazione».'];
$GLOBALS['TL_LANG']['tl_indices']['description'] = ['Descrizione', 'Anteprima del risultato. Modificabile solo con «Non aggiornare titolo, descrizione e immagine» o «Impedire la reindicizzazione».'];
$GLOBALS['TL_LANG']['tl_indices']['images'] = ['Immagini di anteprima', 'Immagini mostrate nel risultato.'];
$GLOBALS['TL_LANG']['tl_indices']['text'] = ['Testo', 'Testo completo del documento.'];
$GLOBALS['TL_LANG']['tl_indices']['strong'] = ['Termini evidenziati', 'Termini in grassetto (<strong>/<b>). Hanno più peso nella ricerca.'];
$GLOBALS['TL_LANG']['tl_indices']['headings'] = ['Titoli', 'Titoli h1–h6 del documento. Hanno più peso nella ricerca.'];
$GLOBALS['TL_LANG']['tl_indices']['protected'] = ['Proteggere il documento', 'Mostrare il documento solo ai membri connessi dei gruppi selezionati.'];
$GLOBALS['TL_LANG']['tl_indices']['groups'] = ['Gruppi di membri', 'Solo i membri di questi gruppi trovano il documento.'];
$GLOBALS['TL_LANG']['tl_indices']['last_indexed'] = ['Ultima indicizzazione', 'Data e ora dell’ultima indicizzazione del documento.'];
$GLOBALS['TL_LANG']['tl_indices']['checksum'] = ['Checksum', 'Checksum di metadati e contenuto. Se non cambia, il documento non viene ritrasferito.'];
$GLOBALS['TL_LANG']['tl_indices']['content_hash'] = ['Hash del contenuto', 'SHA-256 del testo. Se cambia, i passaggi vengono ricalcolati.'];
$GLOBALS['TL_LANG']['tl_indices']['source_hash'] = ['Hash della fonte', 'Hash del file sorgente (ad es. PDF). Se è invariato, non viene riletto.'];
$GLOBALS['TL_LANG']['tl_indices']['chunk_count'] = ['Passaggi di testo', 'Numero di passaggi per la ricerca semantica e la risposta dell’IA.'];
$GLOBALS['TL_LANG']['tl_indices']['embedding_status'] = ['Vettori', 'Vettori dei passaggi: trasferiti o in sospeso (ad es. senza credito; recuperati automaticamente).'];
$GLOBALS['TL_LANG']['tl_indices']['revision'] = ['Revisione', 'Aumenta a ogni modifica del contenuto.'];
$GLOBALS['TL_LANG']['tl_indices']['synced_revision'] = ['Revisione trasferita', 'Ultima revisione trasferita nell’indice.'];
$GLOBALS['TL_LANG']['tl_indices']['sync_status'] = ['Indice di ricerca', 'Stato nell’indice: ✓ = trasferito, «in sospeso» = trasferito alla prossima esecuzione (di solito entro un minuto), «non riuscito» = vedere «Ultimo errore di trasferimento».'];
$GLOBALS['TL_LANG']['tl_indices']['sync_attempts'] = ['Tentativi di trasferimento', 'Tentativi falliti dall’ultimo trasferimento riuscito.'];
$GLOBALS['TL_LANG']['tl_indices']['sync_error'] = ['Ultimo errore di trasferimento', 'Messaggio di errore dell’ultimo tentativo fallito.'];
$GLOBALS['TL_LANG']['tl_indices']['sync_next_at'] = ['Prossimo tentativo', 'Momento più vicino del prossimo trasferimento.'];
$GLOBALS['TL_LANG']['tl_indices']['sync_claim'] = ['Token di trasferimento', 'Identificativo dell’esecuzione che sta trasferendo il record.'];
$GLOBALS['TL_LANG']['tl_indices']['sync_claimed_until'] = ['Riservato fino al', 'Fino ad allora il record è riservato al trasferimento in corso.'];
$GLOBALS['TL_LANG']['tl_indices']['synced_index'] = ['Indice', 'Nome dell’indice in cui il documento è stato trasferito per ultimo.'];

// Virtual fields (indexed content, see IndicesListener)
$GLOBALS['TL_LANG']['tl_indices']['indices_text'] = ['Testo', 'Testo completo (pagina o PDF). Modificabile solo con «Impedire la reindicizzazione».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_strong'] = ['Termini evidenziati', 'Termini in grassetto. Modificabili solo con «Impedire la reindicizzazione».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h1'] = ['Titoli H1', 'Modificabile solo con «Impedire la reindicizzazione».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h2'] = ['Titoli H2', 'Modificabile solo con «Impedire la reindicizzazione».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h3'] = ['Titoli H3', 'Modificabile solo con «Impedire la reindicizzazione».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h4'] = ['Titoli H4', 'Modificabile solo con «Impedire la reindicizzazione».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h5'] = ['Titoli H5', 'Modificabile solo con «Impedire la reindicizzazione».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h6'] = ['Titoli H6', 'Modificabile solo con «Impedire la reindicizzazione».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_document'] = ['Testo del PDF', 'Testo del documento PDF.'];

// Operations
$GLOBALS['TL_LANG']['tl_indices']['edit'] = ['Modifica', 'Modifica il record ID %s'];
$GLOBALS['TL_LANG']['tl_indices']['delete'] = ['Elimina', 'Elimina il record ID %s'];
$GLOBALS['TL_LANG']['tl_indices']['show'] = ['Dettagli', 'Mostra i dettagli del record ID %s'];
$GLOBALS['TL_LANG']['tl_indices']['reindex'] = ['Reindicizza', 'Reindicizza il record ID %s'];

// References
$GLOBALS['TL_LANG']['tl_indices']['settings_options'] = [
    'preventIndexMetadata' => 'Non aggiornare titolo, descrizione e immagine',
    'preventIndex' => 'Impedire la reindicizzazione (contenuto gestito manualmente)',
    'doNotShow' => 'Nascondere nella ricerca',
];
$GLOBALS['TL_LANG']['tl_indices']['states'][States::ACTIVE] = 'Attivo';
$GLOBALS['TL_LANG']['tl_indices']['states'][States::DELETE] = 'Eliminato';
$GLOBALS['TL_LANG']['tl_indices']['sync_states'] = [
    'pending' => 'in sospeso',
    'done' => 'trasferito',
    'failed' => 'non riuscito',
];
$GLOBALS['TL_LANG']['tl_indices']['embedding_states'] = [
    '' => '–',
    'done' => 'Vettori trasferiti',
    'pending' => 'Vettori in sospeso',
];
