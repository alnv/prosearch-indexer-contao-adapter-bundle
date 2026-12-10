<?php

// Legends
$GLOBALS['TL_LANG']['tl_ps_function']['title_legend'] = 'Datenquelle';
$GLOBALS['TL_LANG']['tl_ps_function']['ai_legend'] = 'Beschreibung für die KI';
$GLOBALS['TL_LANG']['tl_ps_function']['request_legend'] = 'Anfrage';
$GLOBALS['TL_LANG']['tl_ps_function']['mapping_legend'] = 'Zuordnung der Antwort (JSON-Pfade)';
$GLOBALS['TL_LANG']['tl_ps_function']['limit_legend'] = 'Grenzen und Cache';
$GLOBALS['TL_LANG']['tl_ps_function']['test_legend'] = 'Test';

// Data source
$GLOBALS['TL_LANG']['tl_ps_function']['title'] = ['Titel', 'Bezeichnung im Backend.'];
$GLOBALS['TL_LANG']['tl_ps_function']['name'] = ['Funktionsname', 'Eindeutiger Name für die KI: nur Kleinbuchstaben, Ziffern und „_“, z. B. find_products.'];
$GLOBALS['TL_LANG']['tl_ps_function']['heading'] = ['Überschrift im Frontend', 'Überschrift des Ergebnisabschnitts, z. B. „Passende Produkte“. Leer = Titel.'];
$GLOBALS['TL_LANG']['tl_ps_function']['published'] = ['Aktiv', 'Die Datenquelle kann in Frontend-Modulen ausgewählt werden.'];

// Description for the AI
$GLOBALS['TL_LANG']['tl_ps_function']['description'] = ['Beschreibung für die KI', 'Was liefert die Datenquelle und wann soll sie verwendet werden? Beispiel: „Findet Produkte nach Kategorie, Preis und Größe. Verwenden, wenn nach Produkten, Preisen oder Verfügbarkeit gefragt wird.“'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameters'] = ['Parameter', 'Werte, die die KI aus der Suchanfrage ableitet. Platzhalter wie {price_max} in der URL werden ersetzt; die übrigen Parameter werden als Query-String (GET) bzw. JSON-Body (POST) gesendet.'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterName'] = ['Name'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterType'] = ['Typ'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterDescription'] = ['Beschreibung für die KI'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterOptions'] = ['Auswahlwerte (kommagetrennt)'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterRequired'] = ['Pflicht'];
$GLOBALS['TL_LANG']['tl_ps_function']['parameterTypes'] = [
    'string' => 'Text',
    'integer' => 'Ganzzahl',
    'number' => 'Zahl',
    'boolean' => 'Ja/Nein',
    'date' => 'Datum (JJJJ-MM-TT)',
    'enum' => 'Auswahl',
];

// Request
$GLOBALS['TL_LANG']['tl_ps_function']['method'] = ['Methode', 'Nur lesende Anfragen: Die Datenquelle darf nichts verändern (keine Bestellung, kein Warenkorb).'];
$GLOBALS['TL_LANG']['tl_ps_function']['url'] = ['URL', 'Absolute https-URL der API; Platzhalter nur in Pfad und Query, z. B. https://api.example.org/products?max={price_max}.'];
$GLOBALS['TL_LANG']['tl_ps_function']['headers'] = ['Zusätzliche Header', 'Feste Header der Anfrage. Keine Geheimnisse – dafür „Authentifizierung“ verwenden.'];
$GLOBALS['TL_LANG']['tl_ps_function']['headerName'] = ['Name'];
$GLOBALS['TL_LANG']['tl_ps_function']['headerValue'] = ['Wert'];
$GLOBALS['TL_LANG']['tl_ps_function']['authType'] = ['Authentifizierung', 'Fester Server-Schlüssel der API.'];
$GLOBALS['TL_LANG']['tl_ps_function']['authTypes'] = [
    'none' => 'Keine',
    'header' => 'API-Key im Header',
    'bearer' => 'Bearer-Token',
    'query' => 'API-Key als Query-Parameter',
];
$GLOBALS['TL_LANG']['tl_ps_function']['authName'] = ['Name des Headers bzw. Parameters', 'z. B. X-Api-Key bzw. api_key.'];
$GLOBALS['TL_LANG']['tl_ps_function']['authSecret'] = ['Schlüssel', 'Wird verschlüsselt gespeichert und nie im Formular angezeigt.'];

// Response mapping
$GLOBALS['TL_LANG']['tl_ps_function']['itemsPath'] = ['Pfad zur Ergebnisliste', 'z. B. data.items; leer = die Antwort ist selbst die Liste.'];
$GLOBALS['TL_LANG']['tl_ps_function']['titlePath'] = ['Titel', 'Pfad innerhalb eines Eintrags, Standard: title.'];
$GLOBALS['TL_LANG']['tl_ps_function']['urlPath'] = ['URL', 'Pfad zur Detailseite, Standard: url.'];
$GLOBALS['TL_LANG']['tl_ps_function']['textPath'] = ['Text', 'Kurzbeschreibung (optional).'];
$GLOBALS['TL_LANG']['tl_ps_function']['imagePath'] = ['Bild', 'Bild-URL (optional, nur http/https).'];
$GLOBALS['TL_LANG']['tl_ps_function']['datePath'] = ['Datum', 'Datum bzw. Uhrzeit (optional; ISO-Werte werden formatiert).'];
$GLOBALS['TL_LANG']['tl_ps_function']['urlBase'] = ['Basis-URL', 'Für relative URLs und Bilder der API (optional).'];

// Limits and cache
$GLOBALS['TL_LANG']['tl_ps_function']['maxItems'] = ['Maximale Einträge', 'Höchstens so viele Ergebnisse werden angezeigt (Standard und Obergrenze laut Konfiguration).'];
$GLOBALS['TL_LANG']['tl_ps_function']['timeout'] = ['Timeout (Sekunden)', 'Danach entfällt der Abschnitt. Standard: 3.'];
$GLOBALS['TL_LANG']['tl_ps_function']['cacheTtl'] = ['Cache (Sekunden)', 'So lange werden gleiche Anfragen aus dem Cache beantwortet; 0 = kein Cache.'];

// Test
$GLOBALS['TL_LANG']['tl_ps_function']['testQuery'] = ['Test-Suchanfrage', 'Für „Testen“: Die KI entscheidet wie in der Suche, ob und mit welchen Werten die Datenquelle aufgerufen wird.'];
$GLOBALS['TL_LANG']['tl_ps_function']['testArguments'] = ['Test-Parameter (JSON)', 'Ohne Test-Suchanfrage: feste Werte, z. B. {"price_max": 120}.'];

// Operations
$GLOBALS['TL_LANG']['tl_ps_function']['new'] = ['Neue Datenquelle', 'Datenquelle anlegen'];
$GLOBALS['TL_LANG']['tl_ps_function']['edit'] = ['Bearbeiten', 'Datenquelle ID %s bearbeiten'];
$GLOBALS['TL_LANG']['tl_ps_function']['copy'] = ['Duplizieren', 'Datenquelle ID %s duplizieren'];
$GLOBALS['TL_LANG']['tl_ps_function']['test'] = ['Testen', 'Datenquelle ID %s testen'];
$GLOBALS['TL_LANG']['tl_ps_function']['toggle'] = ['Aktivieren/deaktivieren', 'Datenquelle ID %s aktivieren/deaktivieren'];
$GLOBALS['TL_LANG']['tl_ps_function']['delete'] = ['Löschen', 'Datenquelle ID %s löschen'];
$GLOBALS['TL_LANG']['tl_ps_function']['show'] = ['Details', 'Details der Datenquelle ID %s anzeigen'];

// Messages
$GLOBALS['TL_LANG']['tl_ps_function']['nameInvalid'] = 'Nur Kleinbuchstaben, Ziffern und „_“, beginnend mit einem Buchstaben (nicht „no_api_needed“).';
$GLOBALS['TL_LANG']['tl_ps_function']['nameExists'] = 'Dieser Name wird bereits von einer anderen Datenquelle verwendet.';
$GLOBALS['TL_LANG']['tl_ps_function']['urlInvalid'] = 'Bitte eine absolute URL (https://…) eingeben; Platzhalter wie {price_max} nur in Pfad und Query.';
$GLOBALS['TL_LANG']['tl_ps_function']['parameterInvalid'] = 'Ungültiger Parametername „%s“ (Buchstaben, Ziffern und „_“).';
$GLOBALS['TL_LANG']['tl_ps_function']['optionsMissing'] = 'Der Parameter „%s“ vom Typ „Auswahl“ braucht Auswahlwerte (kommagetrennt).';
$GLOBALS['TL_LANG']['tl_ps_function']['placeholderMissing'] = 'Die URL verwendet Platzhalter ohne Parameter: %s.';
$GLOBALS['TL_LANG']['tl_ps_function']['testArgumentsInvalid'] = 'Bitte die Test-Parameter als JSON-Objekt eingeben, z. B. {"price_max": 120}.';
$GLOBALS['TL_LANG']['tl_ps_function']['unpublished'] = 'nicht aktiv';
$GLOBALS['TL_LANG']['tl_ps_function']['testNotFound'] = 'Datenquelle nicht gefunden.';
$GLOBALS['TL_LANG']['tl_ps_function']['testNoChatKey'] = 'Für die Entscheidung der KI fehlt der API-Key für KI-Antworten (Zugangsdaten).';
$GLOBALS['TL_LANG']['tl_ps_function']['testNoCall'] = 'Die KI ruft die Datenquelle für „%s“ nicht auf (%s).';
$GLOBALS['TL_LANG']['tl_ps_function']['testCall'] = 'Die KI ruft die Datenquelle auf mit: %s';
$GLOBALS['TL_LANG']['tl_ps_function']['testArgumentsUsed'] = 'Test-Parameter: %s';
$GLOBALS['TL_LANG']['tl_ps_function']['testResult'] = '%d Ergebnisse in %d ms.';
$GLOBALS['TL_LANG']['tl_ps_function']['testEmpty'] = 'Bitte eine Test-Suchanfrage oder Test-Parameter eintragen und die Datenquelle speichern.';
$GLOBALS['TL_LANG']['tl_ps_function']['column_title'] = 'Titel';
$GLOBALS['TL_LANG']['tl_ps_function']['column_url'] = 'URL';
$GLOBALS['TL_LANG']['tl_ps_function']['column_text'] = 'Text';
$GLOBALS['TL_LANG']['tl_ps_function']['column_date'] = 'Datum';
$GLOBALS['TL_LANG']['tl_ps_function']['column_image'] = 'Bild';
