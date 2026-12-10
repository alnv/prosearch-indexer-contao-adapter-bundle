<?php

// Legends
$GLOBALS['TL_LANG']['tl_ps_function']['title_legend'] = 'Fonte di dati';
$GLOBALS['TL_LANG']['tl_ps_function']['ai_legend'] = 'Descrizione per l’IA';
$GLOBALS['TL_LANG']['tl_ps_function']['request_legend'] = 'Richiesta';
$GLOBALS['TL_LANG']['tl_ps_function']['mapping_legend'] = 'Mappatura della risposta (percorsi JSON)';
$GLOBALS['TL_LANG']['tl_ps_function']['limit_legend'] = 'Limiti e cache';
$GLOBALS['TL_LANG']['tl_ps_function']['test_legend'] = 'Test';

// Data source
$GLOBALS['TL_LANG']['tl_ps_function']['title'] = ['Titolo', 'Nome nel back end.'];
$GLOBALS['TL_LANG']['tl_ps_function']['name'] = ['Nome della funzione', 'Nome univoco per l’IA: solo minuscole, cifre e «_», ad es. find_products.'];
$GLOBALS['TL_LANG']['tl_ps_function']['heading'] = ['Titolo nel front end', 'Titolo della sezione dei risultati, ad es. «Prodotti adatti». Vuoto = titolo.'];
$GLOBALS['TL_LANG']['tl_ps_function']['published'] = ['Attiva', 'La fonte può essere selezionata nei moduli front end.'];

// Description for the AI
$GLOBALS['TL_LANG']['tl_ps_function']['description'] = ['Descrizione per l’IA', 'Cosa restituisce la fonte e quando va usata? Esempio: «Trova prodotti per categoria, prezzo e taglia. Da usare per domande su prodotti, prezzi o disponibilità.»'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameters'] = ['Parametri', 'Valori che l’IA ricava dalla ricerca. I segnaposto come {price_max} nell’URL vengono sostituiti; gli altri parametri vengono inviati come query string (GET) o corpo JSON (POST).'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterName'] = ['Nome'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterType'] = ['Tipo'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterDescription'] = ['Descrizione per l’IA'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterOptions'] = ['Opzioni (separate da virgole)'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterRequired'] = ['Obbligatorio'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterTypes'] = [
    'string' => 'Testo',
    'integer' => 'Intero',
    'number' => 'Numero',
    'boolean' => 'Sì/no',
    'date' => 'Data (AAAA-MM-GG)',
    'enum' => 'Opzioni',
];

// Request
$GLOBALS['TL_LANG']['tl_ps_function']['method'] = ['Metodo', 'Solo richieste in lettura: la fonte non deve modificare nulla (niente ordini né carrello).'];
$GLOBALS['TL_LANG']['tl_ps_function']['url'] = ['URL', 'URL https assoluto dell’API; segnaposto solo nel percorso e nella query, ad es. https://api.example.org/products?max={price_max}.'];
$GLOBALS['TL_LANG']['tl_ps_function']['headers'] = ['Header aggiuntivi', 'Header fissi della richiesta. Niente segreti: per quelli usare «Autenticazione».'];
$GLOBALS['TL_LANG']['tl_ps_function']['headerName'] = ['Nome'];
$GLOBALS['TL_LANG']['tl_ps_function']['headerValue'] = ['Valore'];
$GLOBALS['TL_LANG']['tl_ps_function']['authType'] = ['Autenticazione', 'Chiave server fissa dell’API.'];
$GLOBALS['TL_LANG']['tl_ps_function']['authTypes'] = [
    'none' => 'Nessuna',
    'header' => 'Chiave API nell’header',
    'bearer' => 'Token Bearer',
    'query' => 'Chiave API come parametro di query',
];
$GLOBALS['TL_LANG']['tl_ps_function']['authName'] = ['Nome dell’header o del parametro', 'ad es. X-Api-Key o api_key.'];
$GLOBALS['TL_LANG']['tl_ps_function']['authSecret'] = ['Chiave', 'Salvata cifrata, mai mostrata nel modulo.'];

// Response mapping
$GLOBALS['TL_LANG']['tl_ps_function']['itemsPath'] = ['Percorso dell’elenco', 'ad es. data.items; vuoto = la risposta è l’elenco stesso.'];
$GLOBALS['TL_LANG']['tl_ps_function']['titlePath'] = ['Titolo', 'Percorso all’interno di una voce, predefinito: title.'];
$GLOBALS['TL_LANG']['tl_ps_function']['urlPath'] = ['URL', 'Percorso della pagina di dettaglio, predefinito: url.'];
$GLOBALS['TL_LANG']['tl_ps_function']['textPath'] = ['Testo', 'Breve descrizione (facoltativa).'];
$GLOBALS['TL_LANG']['tl_ps_function']['imagePath'] = ['Immagine', 'URL dell’immagine (facoltativo, solo http/https).'];
$GLOBALS['TL_LANG']['tl_ps_function']['datePath'] = ['Data', 'Data o ora (facoltativo; i valori ISO vengono formattati).'];
$GLOBALS['TL_LANG']['tl_ps_function']['urlBase'] = ['URL di base', 'Per URL e immagini relative dell’API (facoltativo).'];

// Limits and cache
$GLOBALS['TL_LANG']['tl_ps_function']['maxItems'] = ['Voci massime', 'Numero massimo di risultati mostrati (predefinito e limite secondo la configurazione).'];
$GLOBALS['TL_LANG']['tl_ps_function']['timeout'] = ['Timeout (secondi)', 'Dopo la sezione viene omessa. Predefinito: 3.'];
$GLOBALS['TL_LANG']['tl_ps_function']['cacheTtl'] = ['Cache (secondi)', 'Per questo tempo le richieste uguali vengono servite dalla cache; 0 = nessuna cache.'];

// Test
$GLOBALS['TL_LANG']['tl_ps_function']['testQuery'] = ['Ricerca di prova', 'Per «Testa»: l’IA decide come nella ricerca se e con quali valori chiamare la fonte.'];
$GLOBALS['TL_LANG']['tl_ps_function']['testArguments'] = ['Parametri di prova (JSON)', 'Senza ricerca di prova: valori fissi, ad es. {"price_max": 120}.'];

// Operations
$GLOBALS['TL_LANG']['tl_ps_function']['new'] = ['Nuova fonte', 'Crea una fonte di dati'];
$GLOBALS['TL_LANG']['tl_ps_function']['edit'] = ['Modifica', 'Modifica la fonte ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['copy'] = ['Duplica', 'Duplica la fonte ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['test'] = ['Testa', 'Testa la fonte ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['toggle'] = ['Attiva/disattiva', 'Attiva/disattiva la fonte ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['delete'] = ['Elimina', 'Elimina la fonte ID %s'];
$GLOBALS['TL_LANG']['tl_ps_function']['show'] = ['Dettagli', 'Mostra i dettagli della fonte ID %s'];

// Messages
$GLOBALS['TL_LANG']['tl_ps_function']['nameInvalid'] = 'Solo minuscole, cifre e «_», iniziando con una lettera (non «no_api_needed»).';
$GLOBALS['TL_LANG']['tl_ps_function']['nameExists'] = 'Questo nome è già usato da un’altra fonte.';
$GLOBALS['TL_LANG']['tl_ps_function']['urlInvalid'] = 'Inserire un URL assoluto (https://…); segnaposto come {price_max} solo nel percorso e nella query.';
$GLOBALS['TL_LANG']['tl_ps_function']['parameterInvalid'] = 'Nome di parametro non valido «%s» (lettere, cifre e «_»).';
$GLOBALS['TL_LANG']['tl_ps_function']['optionsMissing'] = 'Il parametro «%s» di tipo «Opzioni» richiede delle opzioni (separate da virgole).';
$GLOBALS['TL_LANG']['tl_ps_function']['placeholderMissing'] = 'L’URL usa segnaposto senza parametro: %s.';
$GLOBALS['TL_LANG']['tl_ps_function']['testArgumentsInvalid'] = 'Inserire i parametri di prova come oggetto JSON, ad es. {"price_max": 120}.';
$GLOBALS['TL_LANG']['tl_ps_function']['unpublished'] = 'non attiva';
$GLOBALS['TL_LANG']['tl_ps_function']['testNotFound'] = 'Fonte di dati non trovata.';
$GLOBALS['TL_LANG']['tl_ps_function']['testNoChatKey'] = 'La decisione dell’IA richiede la chiave API «risposta IA» (credenziali).';
$GLOBALS['TL_LANG']['tl_ps_function']['testNoCall'] = 'L’IA non chiama la fonte per «%s» (%s).';
$GLOBALS['TL_LANG']['tl_ps_function']['testCall'] = 'L’IA chiama la fonte con: %s';
$GLOBALS['TL_LANG']['tl_ps_function']['testArgumentsUsed'] = 'Parametri di prova: %s';
$GLOBALS['TL_LANG']['tl_ps_function']['testResult'] = '%d risultati in %d ms.';
$GLOBALS['TL_LANG']['tl_ps_function']['testEmpty'] = 'Inserire una ricerca o parametri di prova e salvare la fonte.';
$GLOBALS['TL_LANG']['tl_ps_function']['column_title'] = 'Titolo';
$GLOBALS['TL_LANG']['tl_ps_function']['column_url'] = 'URL';
$GLOBALS['TL_LANG']['tl_ps_function']['column_text'] = 'Testo';
$GLOBALS['TL_LANG']['tl_ps_function']['column_date'] = 'Data';
$GLOBALS['TL_LANG']['tl_ps_function']['column_image'] = 'Immagine';
