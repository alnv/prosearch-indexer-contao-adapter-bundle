<?php

// Back end messages (Helpers\Messages::get())

// Search server and license
$GLOBALS['TL_LANG']['ps_messages']['searchServerConnected'] = 'Verbindung zum Suchserver %s hergestellt (%s %s).';
$GLOBALS['TL_LANG']['ps_messages']['searchServerBackendError'] = 'Der Suchserver %s ist erreichbar, meldet aber einen Fehler.';
$GLOBALS['TL_LANG']['ps_messages']['searchServerUnreachable'] = 'Keine Verbindung zum Suchserver %s: %s';
$GLOBALS['TL_LANG']['ps_messages']['searchServerHttp'] = 'Die URL des Suchservers nutzt http: Lizenz und API-Token werden unverschlüsselt übertragen. Im Live-Betrieb bitte https verwenden.';
$GLOBALS['TL_LANG']['ps_messages']['licenseRejected'] = 'Lizenz: %s';
$GLOBALS['TL_LANG']['ps_messages']['licenseInvalid'] = 'Die Lizenz ist ungültig.';
$GLOBALS['TL_LANG']['ps_messages']['licenseUnverifiable'] = 'Die Lizenz für %s konnte nicht geprüft werden, der Suchserver %s ist nicht erreichbar: %s';
$GLOBALS['TL_LANG']['ps_messages']['licenseInvalidDomain'] = 'Die Lizenz für %s ist ungültig. %s';
$GLOBALS['TL_LANG']['ps_messages']['licenseBuy'] = 'Eine Lizenz erhalten Sie unter https://app.sineos.de.';
$GLOBALS['TL_LANG']['ps_messages']['engineDetected'] = 'Suchserver: %s – Textabschnitte für die semantische Suche: %s.';
$GLOBALS['TL_LANG']['ps_messages']['engineUnknown'] = 'Der Suchserver konnte nicht erkannt werden, Textabschnitte werden nicht übertragen: %s';
$GLOBALS['TL_LANG']['ps_messages']['chunksYes'] = 'ja';
$GLOBALS['TL_LANG']['ps_messages']['chunksNo'] = 'nein (erst ab OpenSearch 3)';

// AI cloud (semantic search, AI answer, credit)
$GLOBALS['TL_LANG']['ps_messages']['aiCloudConnected'] = 'Verbindung zur KI-Cloud (%s) hergestellt: %d Dimensionen, %s € netto pro 1 Mio. Tokens.';
$GLOBALS['TL_LANG']['ps_messages']['aiCloudUnreachable'] = 'Keine Verbindung zur KI-Cloud (%s): %s';
$GLOBALS['TL_LANG']['ps_messages']['aiCloudHttp'] = 'Die URL der KI-Cloud nutzt http: API-Keys, Seiteninhalte und Suchanfragen werden unverschlüsselt übertragen. Im Live-Betrieb bitte https verwenden.';
$GLOBALS['TL_LANG']['ps_messages']['modelUnavailable'] = 'Die KI-Cloud (%s) bietet das eingestellte Modell nicht an.';
$GLOBALS['TL_LANG']['ps_messages']['keyUnreadable'] = 'Ein gespeicherter API-Key kann nicht entschlüsselt werden (PROSEARCH_SECRET_KEY bzw. kernel.secret geändert?). Bitte die Keys neu eintragen.';
$GLOBALS['TL_LANG']['ps_messages']['noIndexingKey'] = 'Semantische Suche: Es ist kein API-Key für die Indexierung hinterlegt. Bitte einen Key eintragen oder im Abschnitt „Semantische Suche und KI“ über „Guthaben aufladen“ ein Konto anlegen und Guthaben aufladen.';
$GLOBALS['TL_LANG']['ps_messages']['noSearchKey'] = 'Semantische Suche: Für die Suche ist ein eigener API-Key nötig (Berechtigung inference:embedding). Ohne ihn bleibt es bei der Volltextsuche. Der Key lässt sich im Abschnitt „Semantische Suche und KI“ unter „Guthaben aufladen“ erzeugen.';
$GLOBALS['TL_LANG']['ps_messages']['sameKeys'] = 'Semantische Suche: Indexierung und Suche brauchen getrennte API-Keys, damit eine laufende Indexierung das Rate-Limit der Suche nicht aufbraucht. Bis dahin bleibt es bei der Volltextsuche.';
$GLOBALS['TL_LANG']['ps_messages']['creditEmpty'] = 'Das Guthaben ist aufgebraucht. Dokumente werden ohne Vektoren übertragen, bis Guthaben aufgeladen wurde (Abschnitt „Semantische Suche und KI“ → „Guthaben aufladen“).';
$GLOBALS['TL_LANG']['ps_messages']['creditAvailable'] = 'Verfügbares Guthaben: %s € netto.';
$GLOBALS['TL_LANG']['ps_messages']['noCredit'] = 'Kein Guthaben vorhanden.';
$GLOBALS['TL_LANG']['ps_messages']['scopesUnchecked'] = 'Die Berechtigungen der API-Keys konnten nicht geprüft werden: %s';
$GLOBALS['TL_LANG']['ps_messages']['indexingScopesMissing'] = 'Dem API-Key für die Indexierung fehlen die Berechtigungen: %s.';
$GLOBALS['TL_LANG']['ps_messages']['noBillingWrite'] = 'Der API-Key für die Indexierung hat keine Berechtigung billing:write: Über „Guthaben aufladen“ kann nichts gekauft werden.';
$GLOBALS['TL_LANG']['ps_messages']['searchScopeMissing'] = 'Dem API-Key für die Suche fehlt die Berechtigung inference:embedding.';
$GLOBALS['TL_LANG']['ps_messages']['searchScopesTooMany'] = 'Der API-Key für die Suche hat mehr Berechtigungen als nötig (%s). Empfohlen: nur inference:embedding.';
$GLOBALS['TL_LANG']['ps_messages']['chatScopeMissing'] = 'Dem API-Key für die KI-Antwort fehlt die Berechtigung inference:text.';
$GLOBALS['TL_LANG']['ps_messages']['chatScopesTooMany'] = 'Der API-Key für die KI-Antwort hat mehr Berechtigungen als nötig (%s). Empfohlen: nur inference:text.';
$GLOBALS['TL_LANG']['ps_messages']['chatKeyMissing'] = 'KI-Antwort: In den Zugangsdaten fehlt der API-Key mit der Berechtigung inference:text.';
$GLOBALS['TL_LANG']['ps_messages']['chatKeyCreated'] = 'KI-Antwort: Der API-Key (Berechtigung inference:text) wurde erzeugt und verschlüsselt in den Zugangsdaten gespeichert.';
$GLOBALS['TL_LANG']['ps_messages']['vectorsCatchUp'] = 'Semantische Suche: %d Dokumente wurden ohne Vektoren übertragen (z. B. bevor der API-Key hinterlegt war). Sie werden jetzt mit Vektoren erneut übertragen; bereits berechnete Abschnitte kosten kein Guthaben.';
$GLOBALS['TL_LANG']['ps_messages']['chatKeyFailed'] = 'KI-Antwort: Der API-Key konnte nicht erzeugt werden (der Indexierungs-Key braucht die Berechtigung keys:manage). Bitte in den Zugangsdaten einen Key mit der Berechtigung inference:text eintragen. %s';
$GLOBALS['TL_LANG']['ps_messages']['semanticNotReady'] = 'Semantische Suche: Sie ist in den Zugangsdaten noch nicht vollständig eingerichtet (Häkchen, API-Keys für Indexierung und Suche). Bis dahin sucht das Modul nur im Volltext.';
$GLOBALS['TL_LANG']['ps_messages']['purpose_indexing'] = 'Indexierung';
$GLOBALS['TL_LANG']['ps_messages']['purpose_search'] = 'Suche';
$GLOBALS['TL_LANG']['ps_messages']['keyRejected'] = 'Die KI-Cloud lehnt den API-Key für die %s ab: %s';
$GLOBALS['TL_LANG']['ps_messages']['keyRejectedScope'] = 'Die KI-Cloud lehnt den API-Key für die %s ab (fehlende Berechtigung %s): %s';
$GLOBALS['TL_LANG']['ps_messages']['noVectorSearch'] = 'Der Suchserver unterstützt keine Vektorsuche (OpenSearch 3 mit k-NN-Plugin nötig). Es werden keine Vektoren erzeugt.';
$GLOBALS['TL_LANG']['ps_messages']['noHybridSearch'] = 'Der Suchserver meldet keine hybride Suche (Neural-Search-Plugin oder neuere Version nötig). Die Textabschnitte erhalten Vektoren, die Suche bleibt aber Volltextsuche.';
$GLOBALS['TL_LANG']['ps_messages']['indexError'] = 'Index %s: %s';
$GLOBALS['TL_LANG']['ps_messages']['vectorFieldMissing'] = 'Index %s: Das Vektorfeld wird bei der nächsten Übertragung ergänzt. Bestehende Dokumente erhalten ihre Vektoren mit „prosearch:embeddings:backfill“ (vorher mit --dry-run die Kosten prüfen).';

// Indexes
$GLOBALS['TL_LANG']['ps_messages']['indexEntryRemovedSoon'] = 'Der Eintrag wird bei der nächsten Übertragung aus dem Suchindex entfernt.';
$GLOBALS['TL_LANG']['ps_messages']['indexChangesQueued'] = 'Die Änderungen werden bei der nächsten Übertragung (spätestens in einer Minute) in den Suchindex übernommen.';
$GLOBALS['TL_LANG']['ps_messages']['indexRemoveFailed'] = 'Der Eintrag %d konnte noch nicht aus dem Suchindex entfernt werden%s. Er ist zum Löschen vorgemerkt und wird automatisch entfernt, sobald der Suchserver erreichbar ist.';
$GLOBALS['TL_LANG']['ps_messages']['documentNotFound'] = 'Das Dokument wurde nicht gefunden.';
$GLOBALS['TL_LANG']['ps_messages']['documentTransferred'] = 'Das Dokument wurde in den Suchindex übertragen.';
$GLOBALS['TL_LANG']['ps_messages']['documentRemoved'] = 'Das Dokument war zum Löschen vorgemerkt und wurde aus dem Suchindex entfernt.';
$GLOBALS['TL_LANG']['ps_messages']['documentQueued'] = 'Das Dokument ist vorgemerkt und wird bei der nächsten Übertragung übertragen.';
$GLOBALS['TL_LANG']['ps_messages']['errors'] = 'Fehler: %s';

// Back end views
$GLOBALS['TL_LANG']['ps_messages']['analyticsTabs'] = 'Bereiche der Analyse';
$GLOBALS['TL_LANG']['ps_messages']['analyticsTab_search'] = 'Suche und KI';
$GLOBALS['TL_LANG']['ps_messages']['analyticsTab_semantic'] = 'Semantische Suche';
$GLOBALS['TL_LANG']['ps_messages']['walletNeedsSemanticSearch'] = 'Das Guthaben steht zur Verfügung, sobald die semantische Suche in den Zugangsdaten aktiviert ist.';
$GLOBALS['TL_LANG']['ps_messages']['noscript'] = 'Diese Ansicht benötigt JavaScript.';
