<?php

// Legends
$GLOBALS['TL_LANG']['tl_search_credentials']['search_proxy_legend'] = 'Suchserver';
$GLOBALS['TL_LANG']['tl_search_credentials']['tokens_legend'] = 'Lizenz und Zugangstoken';
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddings_legend'] = 'Semantische Suche und KI';
$GLOBALS['TL_LANG']['tl_search_credentials']['wallet_legend'] = 'Guthaben (KI-Cloud)';

// License
$GLOBALS['TL_LANG']['tl_search_credentials']['id'] = ['ID', 'Eindeutige ID des Datensatzes.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['tstamp'] = ['Änderungsdatum', 'Zeitpunkt der letzten Änderung.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['signature'] = ['Signatur', 'Kennung dieser Installation. Sie ist Teil der Indexnamen und wird automatisch erzeugt.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['type'] = ['Paket', 'Art der Anbindung.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['licence'] = ['Lizenz', 'Anbindung an den Suchserver mit Lizenzschlüssel.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['proxyUrl'] = ['URL des Suchservers', 'Basis-URL ohne /api/v1, z. B. https://search.example.org. Leer = konfigurierter Standard (PROSEARCH_PROXY_URL).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['proxyApiKey'] = ['API-Key des Suchservers', 'Optional, falls der Server einen vergibt (Header X-Api-Key). Leer = PROSEARCH_PROXY_API_KEY.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['authToken'] = ['API-Token', 'Zugangstoken zum Lizenzschlüssel. Er wird zusammen mit Schlüssel und Domain übertragen.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['keys'] = ['Lizenzschlüssel', 'Lizenzschlüssel je Domain. Ohne passende Domain wird der erste Schlüssel verwendet.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['key'] = ['Lizenzschlüssel', 'Lizenzschlüssel.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['domain'] = ['Domain', 'Domain, für die der Schlüssel gilt (ohne Protokoll, z. B. www.example.org).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['singleDocument'] = ['Alle Dokumente in einem gemeinsamen Index sammeln', 'Alle Seiten aller Domains (auch externe) landen im selben Index. So lassen sich alle Seiten unabhängig von der Domain durchsuchen.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['analyzer'] = ['Analyzer', 'Analyzer des gemeinsamen Index (nur mit „Alle Dokumente in einem gemeinsamen Index sammeln“).'];

// Search server detection (read-only, set automatically)
$GLOBALS['TL_LANG']['tl_search_credentials']['engineType'] = ['Suchserver', 'Automatisch erkannt (OpenSearch/Elasticsearch).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineVersion'] = ['Version', 'Version des Suchservers.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineChunks'] = ['Textabschnitte', 'Textabschnitte werden übertragen (OpenSearch 3 oder neuer).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineVectors'] = ['Vektorsuche', 'k-NN-Plugin vorhanden (Voraussetzung für die semantische Suche).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineHybrid'] = ['Hybride Suche', 'k-NN- und Neural-Search-Plugin vorhanden (hybride Abfrage aus Volltext und Bedeutung).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineCheckedAt'] = ['Erkannt am', 'Zeitpunkt der letzten Erkennung.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineError'] = ['Fehler der Erkennung', 'Fehlermeldung, falls der Suchserver nicht erkannt werden konnte.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['engineConnection'] = ['Erkannte Verbindung', 'Verbindung, für die das Ergebnis gilt. Ändert sie sich, wird neu erkannt.'];

// Semantic search and AI (AI cloud)
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsStatus'] = ['Status', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['wallet'] = ['Guthaben', 'Guthaben der KI-Cloud: Stand, Aufladungen und Rechnungen'];
$GLOBALS['TL_LANG']['tl_search_credentials']['walletLink'] = ['Guthaben', 'Konto bei der KI-Cloud anlegen, Guthaben aufladen, Verbrauch und Rechnungen ansehen.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['walletOpen'] = 'Guthaben aufladen';
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsEnabled'] = ['Semantische Suche aktivieren', 'Textabschnitte werden über die KI-Cloud (Verarbeitung in der EU) nach ihrer Bedeutung erschlossen; jede Suche kombiniert dann Volltext und Bedeutung. Seiteninhalte und Suchanfragen werden dafür übertragen – bitte in der Datenschutzerklärung erwähnen und einen AV-Vertrag abschließen.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotUrl'] = ['URL der KI-Cloud', 'Leer = Standard (BLUEBOT_API_URL). http ist nur für localhost erlaubt.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingDimensions'] = ['Dimensionen', 'Länge der Vektoren (Standard: 1024). Eine Änderung erfordert einen Neuaufbau des Index (prosearch:index:rebuild).'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotApiKey'] = ['API-Key Indexierung', 'Key mit den Berechtigungen inference:embedding und billing:read (Guthaben kaufen: billing:write, weitere Keys erzeugen: keys:manage). Wird verschlüsselt gespeichert; leer lassen, um den gespeicherten Key zu behalten.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotSearchApiKey'] = ['API-Key Suche', 'Eigener Key (Berechtigung inference:embedding) für die Suchanfragen, damit eine laufende Indexierung das Rate-Limit der Suche nicht aufbraucht. Wird verschlüsselt gespeichert.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotChatApiKey'] = ['API-Key KI-Antwort', 'Eigener Key (Berechtigung inference:text) für KI-Antworten und Datenquellen. Leer lassen: Er wird automatisch mit dem Indexierungs-Key erzeugt, sobald ein Frontend-Modul ihn braucht. Wird verschlüsselt gespeichert.'];
$GLOBALS['TL_LANG']['tl_search_credentials']['prosearch_wallet'] = ['Guthaben öffnen', 'Guthaben'];

// Status of the semantic search
$GLOBALS['TL_LANG']['tl_search_credentials']['embeddingsStatusLabels'] = [
    'off' => 'aus (nur Volltextsuche)',
    'auth' => 'pausiert: API-Key abgelehnt',
    'credit' => 'pausiert: kein Guthaben',
    'indexOnly' => 'Indexierung aktiv, Suche nach Bedeutung aus (Such-Key fehlt)',
    'active' => 'aktiv',
    'state' => 'Status',
    'model' => 'Vektoren',
    'dimensions' => 'Dimensionen',
    'engine' => 'Vektorsuche (Suchserver)',
    'yesHybrid' => 'ja, hybride Suche verfügbar',
    'noHybrid' => 'k-NN ja, hybride Suche nein (Suchserver aktualisieren)',
    'no' => 'nein',
    'vectors' => 'Textabschnitte mit Vektor',
    'pending' => 'Dokumente mit ausstehenden Vektoren',
    'dbUpdate' => 'Datenbank-Update ausstehend',
    'message' => 'Letzter Fehler',
    'module' => 'Statistik und Warteschlange unter „Analyse“ öffnen',
];

// Messages
$GLOBALS['TL_LANG']['tl_search_credentials']['bluebotKeyInvalid'] = 'Das ist kein gültiger API-Key der KI-Cloud (sk_live_…).';
$GLOBALS['TL_LANG']['tl_search_credentials']['weightInvalid'] = 'Bitte einen Wert zwischen 0 und 1 eingeben, z. B. 0.7.';
$GLOBALS['TL_LANG']['tl_search_credentials']['minScoreInvalid'] = 'Bitte einen Wert zwischen 0 und 1 eingeben (z. B. 0.2) oder das Feld leer lassen.';

// Legacy fields (ProSearch < 4, direct connection to the cluster)
$GLOBALS['TL_LANG']['tl_search_credentials']['host'] = ['Host', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['port'] = ['Port', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['username'] = ['Benutzername', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['password'] = ['Passwort', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['cloudid'] = ['Cloud ID', ''];
$GLOBALS['TL_LANG']['tl_search_credentials']['cert'] = ['Zertifikatspfad', ''];

// Operations
$GLOBALS['TL_LANG']['tl_search_credentials']['edit'] = ['Bearbeiten', 'Datensatz ID %s bearbeiten'];
$GLOBALS['TL_LANG']['tl_search_credentials']['delete'] = ['Löschen', 'Datensatz ID %s löschen'];
$GLOBALS['TL_LANG']['tl_search_credentials']['show'] = ['Details', 'Details des Datensatzes ID %s anzeigen'];
