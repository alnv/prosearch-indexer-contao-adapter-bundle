<?php

// Legends
$GLOBALS['TL_LANG']['tl_module']['search_legend'] = 'Impostazioni di ricerca';
$GLOBALS['TL_LANG']['tl_module']['toggle_legend'] = 'Pulsante di ricerca';
$GLOBALS['TL_LANG']['tl_module']['display_legend'] = 'Visualizzazione dei risultati';
$GLOBALS['TL_LANG']['tl_module']['ai_legend'] = 'Ricerca semantica e IA';
$GLOBALS['TL_LANG']['tl_module']['style_legend'] = 'Fogli di stile';

// Search
$GLOBALS['TL_LANG']['tl_module']['psLanguage'] = ['Lingua (ISO 639)', 'Lingua dei documenti cercati, ad es. «it». Deve corrispondere alla lingua impostata nella struttura del sito. Vuoto = lingua della pagina corrente.'];
$GLOBALS['TL_LANG']['tl_module']['psDomains'] = ['Domini', 'Domini in cui cercare. Separare più domini con virgole.'];
$GLOBALS['TL_LANG']['tl_module']['psSearchCategories'] = ['Categorie', 'La ricerca restituisce solo le categorie selezionate, in quest’ordine. Nessuna selezione = tutte le categorie.'];
$GLOBALS['TL_LANG']['tl_module']['psAutoCompletionType'] = ['Tipo di suggerimenti', '«Completamento parole» suggerisce termini, «Risultati» mostra direttamente le pagine pertinenti.'];
$GLOBALS['TL_LANG']['tl_module']['psReference'] = [];
$GLOBALS['TL_LANG']['tl_module']['psReference']['simple'] = ['Completamento parole', 'Suggerire termini di ricerca'];
$GLOBALS['TL_LANG']['tl_module']['psReference']['advanced'] = ['Risultati', 'Suggerire direttamente le pagine pertinenti'];
$GLOBALS['TL_LANG']['tl_module']['psOpenDocumentInBrowser'] = ['Aprire i documenti nel browser', 'Mostrare PDF e altri file nel browser invece di scaricarli.'];

// Search button
$GLOBALS['TL_LANG']['tl_module']['psSearchToggle'] = ['Mostrare la barra di ricerca dopo un clic sul pulsante', 'Il modulo mostra prima solo un pulsante di ricerca (lente); un clic apre la barra di ricerca. Dopo una ricerca è già aperta. Senza JavaScript la barra è sempre visibile.'];
$GLOBALS['TL_LANG']['tl_module']['psToggleStyle'] = ['Visualizzazione', 'Come si apre la barra di ricerca.'];
$GLOBALS['TL_LANG']['tl_module']['psToggleStyleOptions'] = [
    'inline' => 'In linea (si apre accanto o sotto il pulsante, ad es. nell’intestazione)',
    'overlay' => 'Sovrapposta (livello sopra la pagina, a schermo intero su mobile)',
];
$GLOBALS['TL_LANG']['tl_module']['psToggleLabel'] = ['Testo del pulsante', 'Testo visibile accanto alla lente. Vuoto = solo la lente («Apri la ricerca» resta solo per gli screen reader).'];
$GLOBALS['TL_LANG']['tl_module']['psToggleCloseOutside'] = ['Chiudere con un clic all’esterno', 'In linea: un clic all’esterno o sullo sfondo oscurato chiude la barra e i risultati; il termine resta. Sovrapposta: un clic sullo sfondo oscurato chiude il livello.'];

// Display of the results
$GLOBALS['TL_LANG']['tl_module']['psShowImage'] = ['Mostrare l’immagine', 'Mostrare l’immagine o l’icona del file dei risultati.'];
$GLOBALS['TL_LANG']['tl_module']['psImageSize'] = ['Dimensione immagine', 'Vuoto = l’immagine viene mostrata nella dimensione originale.'];
$GLOBALS['TL_LANG']['tl_module']['psResultText'] = ['Testo dei risultati', 'Testo sotto il titolo. L’estratto mostra dove compare il termine; senza corrispondenza, l’inizio della descrizione.'];
$GLOBALS['TL_LANG']['tl_module']['psResultTextOptions'] = [
    'summary' => 'Estratto con corrispondenze',
    'description' => 'Descrizione',
    'both' => 'Descrizione ed estratto',
    'none' => 'Nessun testo',
];
$GLOBALS['TL_LANG']['tl_module']['psSummaryLength'] = ['Lunghezza dell’estratto', 'Numero massimo di caratteri (predefinito: 250).'];
$GLOBALS['TL_LANG']['tl_module']['psShowDocType'] = ['Mostrare il tipo di file', 'Mostrare il tipo di file dei documenti (ad es. PDF) accanto al titolo.'];
$GLOBALS['TL_LANG']['tl_module']['psHideElements'] = ['Nascondere elementi', 'Questi elementi non vengono mostrati. «Carica altri» compare sempre se ci sono altri risultati (numero per pagina: «Elementi per pagina»).'];
$GLOBALS['TL_LANG']['tl_module']['psHideElementsOptions'] = [
    'url' => 'URL dei risultati',
    'status' => 'Numero di risultati («x risultati per …»; l’annuncio per gli screen reader resta)',
    'didYouMean' => '«Forse cercavi …»',
    'categoryFilter' => 'Filtro per categoria',
    'groupHeadings' => 'Titoli dei gruppi di categorie (un unico elenco continuo)',
];
$GLOBALS['TL_LANG']['tl_module']['psResultsTemplate'] = ['Template dei risultati', 'Template di un singolo risultato (predefinito: elasticsearch_result).'];
$GLOBALS['TL_LANG']['tl_module']['psPreventCssLoading'] = ['Non caricare file CSS', 'Non includere i fogli di stile forniti, ad es. se il tema stilizza già la ricerca.'];

// Semantic search and AI
$GLOBALS['TL_LANG']['tl_module']['psSemanticSearch'] = ['Usare la ricerca semantica', 'Combina la ricerca full-text con una ricerca per significato (cloud IA, configurazione in «Credenziali»). Senza configurazione il modulo cerca solo nel testo completo. Le ricerche vengono inviate al cloud IA.'];
$GLOBALS['TL_LANG']['tl_module']['psVectorWeight'] = ['Peso della ricerca semantica', 'Quota della ricerca per significato nel punteggio combinato (0–1). Vuoto = 0.7 predefinito; la ricerca full-text riceve 0.3.'];
$GLOBALS['TL_LANG']['tl_module']['psMinScore'] = ['Punteggio minimo (facoltativo)', 'I risultati sotto questo punteggio combinato (0–1) vengono nascosti, ad es. 0.2. Vuoto = nessun limite.'];
$GLOBALS['TL_LANG']['tl_module']['psAiAnswer'] = ['Mostrare la risposta dell’IA', 'Sopra i risultati compare una risposta dell’IA basata sui passaggi trovati, con fonti e pollice su/giù. La ricerca e i passaggi vengono inviati al cloud IA (trattamento nell’UE): indicarlo nell’informativa sulla privacy. I costi vengono scalati dal credito.'];
$GLOBALS['TL_LANG']['tl_module']['psFunctions'] = ['Fonti di dati', 'Per ogni ricerca l’IA decide se interrogare una di queste fonti; i risultati compaiono in una sezione separata. Richiede la chiave «risposta IA» delle credenziali, non la ricerca semantica. Le ricerche vengono inviate al cloud IA.'];
