<?php

// Legends
$GLOBALS['TL_LANG']['tl_page']['ps_search_legend'] = 'Impostazioni ProSearch';

// Fields
$GLOBALS['TL_LANG']['tl_page']['psAnalyzer'] = ['Analizzatore', 'Suddivide i testi di questa radice in termini di ricerca, ad es. «standard» (parole senza punteggiatura) o «contao» (separazione solo agli spazi). Vale per l’indice e, di conseguenza, per le ricerche di tutti i moduli. Ha effetto dopo la ricostruzione dell’indice.'];
$GLOBALS['TL_LANG']['tl_page']['psAnalyzerRebuild'] = 'L’analizzatore ha effetto solo dopo la ricostruzione dell’indice: vendor/bin/contao-console prosearch:index:rebuild --root=%s --force. Fino ad allora la ricerca usa l’analizzatore precedente.';
$GLOBALS['TL_LANG']['tl_page']['psSearchCategory'] = ['Categoria', 'Categorie di questa pagina per la ricerca, separate da virgole (ad es. «page,servizio»). Spazi, trattini, trattini bassi e punti vengono rimossi.'];
