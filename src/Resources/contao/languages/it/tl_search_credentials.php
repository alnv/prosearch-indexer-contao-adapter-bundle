<?php

// Legends
$GLOBALS['TL_LANG']['tl_search_credentials']['search_proxy_legend'] = 'Server di ricerca';
$GLOBALS['TL_LANG']['tl_search_credentials']['tokens_legend'] = 'Licenza e token di accesso';
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddings_legend'] = 'Ricerca semantica e IA';
$GLOBALS['TL_LANG']['tl_search_credentials']['wallet_legend'] = 'Credito (cloud IA)';

// License
$GLOBALS['TL_LANG']['tl_search_credentials']['id'] = ['ID', 'ID univoco del record.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['tstamp'] = ['Data di modifica', 'Data e ora dell’ultima modifica.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['signature'] = ['Firma', 'Identificativo di questa installazione. Fa parte dei nomi degli indici e viene generato automaticamente.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['type'] = ['Pacchetto', 'Tipo di connessione.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['licence'] = ['Licenza', 'Connessione al server di ricerca con chiave di licenza.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['proxyUrl'] = ['URL del server di ricerca', 'URL di base senza /api/v1, ad es. https://search.example.org. Vuoto = valore predefinito configurato (PROSEARCH_PROXY_URL).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['proxyApiKey'] = ['Chiave API del server di ricerca', 'Facoltativa, se il server ne fornisce una (header X-Api-Key). Vuoto = PROSEARCH_PROXY_API_KEY.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['authToken'] = ['Token API', 'Token di accesso della chiave di licenza. Viene inviato insieme alla chiave e al dominio.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['keys'] = ['Chiavi di licenza', 'Chiave di licenza per dominio. Senza dominio corrispondente si usa la prima chiave.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['key'] = ['Chiave di licenza', 'Chiave di licenza.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['domain'] = ['Dominio', 'Dominio per cui vale la chiave (senza protocollo, ad es. www.example.org).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['singleDocument'] = ['Raccogliere tutti i documenti in un indice comune', 'Tutte le pagine di tutti i domini (anche esterni) finiscono nello stesso indice, così si può cercare in tutte indipendentemente dal dominio.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['analyzer'] = ['Analizzatore', 'Analizzatore dell’indice comune (solo con «Raccogliere tutti i documenti in un indice comune»).'];

// Search server detection (read-only, set automatically)
$GLOBALS['TL_LANG']['tl_search_credentials']['engineType'] = ['Server di ricerca', 'Rilevato automaticamente (OpenSearch/Elasticsearch).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineVersion'] = ['Versione', 'Versione del server di ricerca.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineChunks'] = ['Passaggi di testo', 'I passaggi di testo vengono trasferiti (OpenSearch 3 o successivo).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineVectors'] = ['Ricerca vettoriale', 'Plugin k-NN disponibile (necessario per la ricerca semantica).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineHybrid'] = ['Ricerca ibrida', 'Plugin k-NN e neural search disponibili (query ibrida full-text e significato).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineCheckedAt'] = ['Rilevato il', 'Data e ora dell’ultimo rilevamento.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineError'] = ['Errore di rilevamento', 'Messaggio di errore se il server di ricerca non è stato rilevato.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineConnection'] = ['Connessione rilevata', 'Connessione a cui si riferisce il risultato. Se cambia, il rilevamento viene ripetuto.'];

// Semantic search and AI (AI cloud)
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsStatus'] = ['Stato', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['wallet'] = ['Credito', 'Credito del cloud IA: saldo, ricariche e fatture'];
$GLOBALS['TL_LANG']['tl_search_credentials']['walletLink'] = ['Credito', 'Creare l’account del cloud IA, ricaricare il credito, vedere consumi e fatture.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['walletOpen'] = 'Ricarica credito';
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsEnabled'] = ['Attivare la ricerca semantica', 'I passaggi di testo vengono analizzati per significato tramite il cloud IA (trattamento nell’UE); ogni ricerca combina poi full-text e significato. Contenuti e ricerche vengono trasmessi: indicarlo nell’informativa sulla privacy e stipulare un accordo sul trattamento dei dati.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotUrl'] = ['URL del cloud IA', 'Vuoto = valore predefinito (BLUEBOT_API_URL). http è consentito solo per localhost.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingDimensions'] = ['Dimensioni', 'Lunghezza dei vettori (predefinito: 1024). Una modifica richiede la ricostruzione dell’indice (prosearch:index:rebuild).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotApiKey'] = ['Chiave API indicizzazione', 'Chiave con i permessi inference:embedding e billing:read (acquisto credito: billing:write, creazione di altre chiavi: keys:manage). Salvata cifrata; lasciare vuoto per mantenere la chiave salvata.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotSearchApiKey'] = ['Chiave API ricerca', 'Chiave separata (permesso inference:embedding) per le ricerche, così un’indicizzazione in corso non esaurisce il limite di richieste della ricerca. Salvata cifrata.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotChatApiKey'] = ['Chiave API risposta IA', 'Chiave separata (permesso inference:text) per le risposte dell’IA e le fonti di dati. Lasciare vuoto: viene creata automaticamente con la chiave di indicizzazione appena un modulo front end ne ha bisogno. Salvata cifrata.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['prosearch_wallet'] = ['Apri il credito', 'Credito'];

// Status of the semantic search
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsStatusLabels'] = [
    'off' => 'disattivata (solo ricerca full-text)',
    'auth' => 'in pausa: chiave API rifiutata',
    'credit' => 'in pausa: credito esaurito',
    'indexOnly' => 'indicizzazione attiva, ricerca per significato disattivata (manca la chiave di ricerca)',
    'active' => 'attiva',
    'state' => 'Stato',
    'model' => 'Vettori',
    'dimensions' => 'dimensioni',
    'engine' => 'Ricerca vettoriale (server)',
    'yesHybrid' => 'sì, ricerca ibrida disponibile',
    'noHybrid' => 'k-NN sì, ricerca ibrida no (aggiornare il server di ricerca)',
    'no' => 'no',
    'vectors' => 'Passaggi con vettore',
    'pending' => 'Documenti con vettori in sospeso',
    'dbUpdate' => 'Aggiornamento del database in sospeso',
    'message' => 'Ultimo errore',
    'module' => 'Apri statistiche e coda in «Analisi»',
];

// Messages
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotKeyInvalid'] = 'Non è una chiave API valida del cloud IA (sk_live_…).';
$GLOBALS['TL_LANG']['tl_search_credentials']['weightInvalid'] = 'Inserire un valore tra 0 e 1, ad es. 0.7.';
$GLOBALS['TL_LANG']['tl_search_credentials']['minScoreInvalid'] = 'Inserire un valore tra 0 e 1 (ad es. 0.2) o lasciare il campo vuoto.';

// Legacy fields (ProSearch < 4, direct connection to the cluster)
$GLOBALS['TL_LANG']['tl_search_credentials']['host'] = ['Host', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['port'] = ['Port', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['username'] = ['Nome utente', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['password'] = ['Password', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['cloudid'] = ['Cloud ID', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['cert'] = ['Percorso del certificato', ''];

// Operations
$GLOBALS['TL_LANG']['tl_search_credentials']['edit'] = ['Modifica', 'Modifica il record ID %s'];
$GLOBALS['TL_LANG']['tl_search_credentials']['delete'] = ['Elimina', 'Elimina il record ID %s'];
$GLOBALS['TL_LANG']['tl_search_credentials']['show'] = ['Dettagli', 'Mostra i dettagli del record ID %s'];
