<?php

// Back end messages (Helpers\Messages::get())

// Search server and license
$GLOBALS['TL_LANG']['ps_messages']['searchServerConnected'] = 'Connessione al server di ricerca %s stabilita (%s %s).';
$GLOBALS['TL_LANG']['ps_messages']['searchServerBackendError'] = 'Il server di ricerca %s è raggiungibile ma segnala un errore.';
$GLOBALS['TL_LANG']['ps_messages']['searchServerUnreachable'] = 'Nessuna connessione al server di ricerca %s: %s';
$GLOBALS['TL_LANG']['ps_messages']['searchServerHttp'] = 'L’URL del server di ricerca usa http: licenza e token API vengono trasmessi in chiaro. In produzione usare https.';
$GLOBALS['TL_LANG']['ps_messages']['licenseRejected'] = 'Licenza: %s';
$GLOBALS['TL_LANG']['ps_messages']['licenseInvalid'] = 'La licenza non è valida.';
$GLOBALS['TL_LANG']['ps_messages']['licenseUnverifiable'] = 'Impossibile verificare la licenza per %s, il server di ricerca %s non è raggiungibile: %s';
$GLOBALS['TL_LANG']['ps_messages']['licenseInvalidDomain'] = 'La licenza per %s non è valida. %s';
$GLOBALS['TL_LANG']['ps_messages']['licenseBuy'] = 'Una licenza è disponibile su https://app.sineos.de.';
$GLOBALS['TL_LANG']['ps_messages']['engineDetected'] = 'Server di ricerca: %s – passaggi per la ricerca semantica: %s.';
$GLOBALS['TL_LANG']['ps_messages']['engineUnknown'] = 'Impossibile rilevare il server di ricerca, i passaggi non vengono trasferiti: %s';
$GLOBALS['TL_LANG']['ps_messages']['chunksYes'] = 'sì';
$GLOBALS['TL_LANG']['ps_messages']['chunksNo'] = 'no (richiede OpenSearch 3 o successivo)';

// AI cloud (semantic search, AI answer, credit)
$GLOBALS['TL_LANG']['ps_messages']['aiCloudConnected'] = 'Connessione al cloud IA (%s) stabilita: %d dimensioni, %s € netti per milione di token.';
$GLOBALS['TL_LANG']['ps_messages']['aiCloudUnreachable'] = 'Nessuna connessione al cloud IA (%s): %s';
$GLOBALS['TL_LANG']['ps_messages']['aiCloudHttp'] = 'L’URL del cloud IA usa http: chiavi API, contenuti e ricerche vengono trasmessi in chiaro. In produzione usare https.';
$GLOBALS['TL_LANG']['ps_messages']['modelUnavailable'] = 'Il cloud IA (%s) non offre il modello configurato.';
$GLOBALS['TL_LANG']['ps_messages']['keyUnreadable'] = 'Impossibile decifrare una chiave API salvata (PROSEARCH_SECRET_KEY o kernel.secret modificati?). Inserire di nuovo le chiavi.';
$GLOBALS['TL_LANG']['ps_messages']['noIndexingKey'] = 'Ricerca semantica: nessuna chiave API di indicizzazione salvata. Inserire una chiave oppure creare un account e ricaricare il credito con «Ricarica credito» nella sezione «Ricerca semantica e IA».';
$GLOBALS['TL_LANG']['ps_messages']['noSearchKey'] = 'Ricerca semantica: la ricerca richiede una chiave API separata (permesso inference:embedding). Senza di essa resta solo la ricerca full-text. La chiave si crea con «Ricarica credito» nella sezione «Ricerca semantica e IA».';
$GLOBALS['TL_LANG']['ps_messages']['sameKeys'] = 'Ricerca semantica: indicizzazione e ricerca richiedono chiavi API separate, così un’indicizzazione in corso non esaurisce il limite della ricerca. Fino ad allora resta la ricerca full-text.';
$GLOBALS['TL_LANG']['ps_messages']['creditEmpty'] = 'Il credito è esaurito. I documenti vengono trasferiti senza vettori finché non si ricarica il credito (sezione «Ricerca semantica e IA» → «Ricarica credito»).';
$GLOBALS['TL_LANG']['ps_messages']['creditAvailable'] = 'Credito disponibile: %s € netti.';
$GLOBALS['TL_LANG']['ps_messages']['noCredit'] = 'Nessun credito disponibile.';
$GLOBALS['TL_LANG']['ps_messages']['scopesUnchecked'] = 'Impossibile verificare i permessi delle chiavi API: %s';
$GLOBALS['TL_LANG']['ps_messages']['indexingScopesMissing'] = 'Alla chiave API di indicizzazione mancano i permessi: %s.';
$GLOBALS['TL_LANG']['ps_messages']['noBillingWrite'] = 'La chiave API di indicizzazione non ha il permesso billing:write: con «Ricarica credito» non si può acquistare.';
$GLOBALS['TL_LANG']['ps_messages']['searchScopeMissing'] = 'Alla chiave API di ricerca manca il permesso inference:embedding.';
$GLOBALS['TL_LANG']['ps_messages']['searchScopesTooMany'] = 'La chiave API di ricerca ha più permessi del necessario (%s). Consigliato: solo inference:embedding.';
$GLOBALS['TL_LANG']['ps_messages']['chatScopeMissing'] = 'Alla chiave API «risposta IA» manca il permesso inference:text.';
$GLOBALS['TL_LANG']['ps_messages']['chatScopesTooMany'] = 'La chiave API «risposta IA» ha più permessi del necessario (%s). Consigliato: solo inference:text.';
$GLOBALS['TL_LANG']['ps_messages']['chatKeyMissing'] = 'Risposta IA: nelle credenziali manca la chiave API con il permesso inference:text.';
$GLOBALS['TL_LANG']['ps_messages']['chatKeyCreated'] = 'Risposta IA: la chiave API (permesso inference:text) è stata creata e salvata cifrata nelle credenziali.';
$GLOBALS['TL_LANG']['ps_messages']['vectorsCatchUp'] = 'Ricerca semantica: %d documenti sono stati trasferiti senza vettori (ad es. prima che la chiave API fosse salvata). Ora vengono trasferiti di nuovo con i vettori; i passaggi già calcolati non consumano credito.';
$GLOBALS['TL_LANG']['ps_messages']['chatKeyFailed'] = 'Risposta IA: impossibile creare la chiave API (la chiave di indicizzazione richiede il permesso keys:manage). Inserire nelle credenziali una chiave con il permesso inference:text. %s';
$GLOBALS['TL_LANG']['ps_messages']['semanticNotReady'] = 'Ricerca semantica: non è ancora configurata del tutto nelle credenziali (casella, chiavi API di indicizzazione e ricerca). Fino ad allora il modulo cerca solo nel full-text.';
$GLOBALS['TL_LANG']['ps_messages']['purpose_indexing'] = 'l’indicizzazione';
$GLOBALS['TL_LANG']['ps_messages']['purpose_search'] = 'la ricerca';
$GLOBALS['TL_LANG']['ps_messages']['keyRejected'] = 'Il cloud IA rifiuta la chiave API per %s: %s';
$GLOBALS['TL_LANG']['ps_messages']['keyRejectedScope'] = 'Il cloud IA rifiuta la chiave API per %s (permesso mancante %s): %s';
$GLOBALS['TL_LANG']['ps_messages']['noVectorSearch'] = 'Il server di ricerca non supporta la ricerca vettoriale (richiede OpenSearch 3 con plugin k-NN). Non vengono creati vettori.';
$GLOBALS['TL_LANG']['ps_messages']['noHybridSearch'] = 'Il server di ricerca non segnala la ricerca ibrida (richiede il plugin neural search o una versione più recente). I passaggi ricevono vettori, ma la ricerca resta full-text.';
$GLOBALS['TL_LANG']['ps_messages']['indexError'] = 'Indice %s: %s';
$GLOBALS['TL_LANG']['ps_messages']['vectorFieldMissing'] = 'Indice %s: il campo vettoriale verrà aggiunto al prossimo trasferimento. I documenti esistenti ricevono i vettori con «prosearch:embeddings:backfill» (verificare prima i costi con --dry-run).';

// Indexes
$GLOBALS['TL_LANG']['ps_messages']['indexEntryRemovedSoon'] = 'La voce verrà rimossa dall’indice al prossimo trasferimento.';
$GLOBALS['TL_LANG']['ps_messages']['indexChangesQueued'] = 'Le modifiche verranno applicate all’indice al prossimo trasferimento (al più tardi entro un minuto).';
$GLOBALS['TL_LANG']['ps_messages']['indexRemoveFailed'] = 'Non è stato ancora possibile rimuovere la voce %d dall’indice%s. È contrassegnata per l’eliminazione e verrà rimossa automaticamente appena il server di ricerca sarà raggiungibile.';
$GLOBALS['TL_LANG']['ps_messages']['documentNotFound'] = 'Documento non trovato.';
$GLOBALS['TL_LANG']['ps_messages']['documentTransferred'] = 'Il documento è stato trasferito nell’indice.';
$GLOBALS['TL_LANG']['ps_messages']['documentRemoved'] = 'Il documento era contrassegnato per l’eliminazione ed è stato rimosso dall’indice.';
$GLOBALS['TL_LANG']['ps_messages']['documentQueued'] = 'Il documento è in coda e verrà trasferito alla prossima esecuzione.';
$GLOBALS['TL_LANG']['ps_messages']['errors'] = 'Errori: %s';

// Back end views
$GLOBALS['TL_LANG']['ps_messages']['analyticsTabs'] = 'Sezioni dell’analisi';
$GLOBALS['TL_LANG']['ps_messages']['analyticsTab_search'] = 'Ricerca e IA';
$GLOBALS['TL_LANG']['ps_messages']['analyticsTab_semantic'] = 'Ricerca semantica';
$GLOBALS['TL_LANG']['ps_messages']['walletNeedsSemanticSearch'] = 'Il credito è disponibile non appena la ricerca semantica è attivata nelle credenziali.';
$GLOBALS['TL_LANG']['ps_messages']['noscript'] = 'Questa vista richiede JavaScript.';
