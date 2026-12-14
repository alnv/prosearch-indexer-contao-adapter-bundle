<?php

$GLOBALS['TL_LANG']['tl_module']['search_legend'] = 'Impostazioni di ricerca';
$GLOBALS['TL_LANG']['tl_module']['style_legend'] = 'Aspetto';
$GLOBALS['TL_LANG']['tl_module']['open_ai_legend'] = 'Impostazioni OpenAI';

$GLOBALS['TL_LANG']['tl_module']['psSearchCategories'] = ['Categorie', 'La ricerca restituisce solo risultati delle categorie selezionate. Senza selezione si cerca in tutte le categorie.'];
$GLOBALS['TL_LANG']['tl_module']['psAutoCompletionType'] = ['Tipo di suggerimenti', 'Definisce se durante la digitazione vengono suggerite parole o direttamente risultati di ricerca.'];
$GLOBALS['TL_LANG']['tl_module']['psResultsTemplate'] = ['Template del risultato', 'Il template usato per mostrare un singolo risultato di ricerca.'];
$GLOBALS['TL_LANG']['tl_module']['psAnalyzer'] = ['Analizzatore di ricerca', 'L’analizzatore con cui viene elaborata la query.'];
$GLOBALS['TL_LANG']['tl_module']['psOpenDocumentInBrowser'] = ['Apri i documenti nel browser', 'I file come i PDF vengono mostrati nel browser invece di essere scaricati.'];
$GLOBALS['TL_LANG']['tl_module']['psDomains'] = ['Domini', 'I domini in cui cercare. Separare più domini con virgole.'];
$GLOBALS['TL_LANG']['tl_module']['psUseRichSnippets'] = ['Usa rich snippet', 'Mostrare dati strutturati (ad es. FAQ) nei risultati di ricerca.'];
$GLOBALS['TL_LANG']['tl_module']['psLanguage'] = ['Lingua (ISO 639)', 'La lingua in cui cercare. Deve corrispondere alla lingua della pagina radice nella struttura del sito.'];
$GLOBALS['TL_LANG']['tl_module']['psPreventCssLoading'] = ['Non caricare file CSS', 'Non includere i fogli di stile forniti, ad es. se il tema ha stili propri.'];

$GLOBALS['TL_LANG']['tl_module']['psOpenAssistant'] = ['Assistente', 'Assicurarsi che l’assistente utilizzi un vector store con i documenti Elasticsearch.'];
$GLOBALS['TL_LANG']['tl_module']['psUseOpenAi'] = ['Usa OpenAI', 'Se Elasticsearch non restituisce risultati adatti, OpenAI risponde alla richiesta.'];
$GLOBALS['TL_LANG']['tl_module']['psOpenAiRelevance'] = ['Soglia di rilevanza', 'OpenAI interviene a partire da questo punteggio di rilevanza. Con il valore 40, ad esempio, OpenAI viene usato quando i risultati di Elasticsearch hanno un punteggio di 40 o inferiore. Così OpenAI viene usato solo per risultati poco rilevanti.'];

$GLOBALS['TL_LANG']['tl_module']['psReference'] = [];
$GLOBALS['TL_LANG']['tl_module']['psReference']['simple'] = ['Completamento delle parole', ''];
$GLOBALS['TL_LANG']['tl_module']['psReference']['advanced'] = ['Risultati di ricerca', ''];
