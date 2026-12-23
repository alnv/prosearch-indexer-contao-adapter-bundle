# Contao Search Pro

**Professionelle Website-Suche für Contao 5, mit OpenSearch/Elasticsearch und optional mit KI.**

Contao Search Pro ersetzt die Contao-Suche durch eine schnelle, fehlertolerante Suche. Sie findet Seiten und Dokumente
(PDF & Co.), schlägt beim Tippen Begriffe vor und gruppiert die Ergebnisse nach Kategorien. Auf Wunsch versteht sie
auch die Bedeutung einer Anfrage (semantische Suche) und beantwortet Fragen direkt über den Ergebnissen (KI-Antwort).

[![Video: Contao Search Pro](https://img.youtube.com/vi/MFjcACLUUbQ/0.jpg)](https://www.youtube.com/watch?v=MFjcACLUUbQ)

Produktseite: https://www.sineos.de/contao/contao-search-pro

---

## Inhalt

1. [Features](#features)
2. [Installation](#installation)
3. [Einrichtung in 5 Schritten](#einrichtung-in-5-schritten)
4. [Konfiguration](#konfiguration)
5. [Tipps für CSS-Entwickler:innen](#tipps-für-css-entwicklerinnen)
6. [Infos für Entwickler:innen](#infos-für-entwicklerinnen)
7. [Kosten](#kosten)
8. [Ansprechpartner](#ansprechpartner)

---

## Features

![So funktioniert die ProSearch: Suche in OpenSearch, KI-Antwort aus den gefundenen Textabschnitten (RAG) und Abfrage passender Datenquellen (Function Calling) laufen parallel](docs/prosearch-funktionsweise.svg)

**Suche**

- Volltextsuche über OpenSearch oder Elasticsearch, fehlertolerant (Tippfehler, Wortteile, Umlaute)
- Durchsucht Seiten **und Dokumente** (PDF und weitere Dateien)
- Suchvorschläge beim Tippen (Begriffe oder direkt Treffer)
- „Meinten Sie …?“
- Synonyme („Hartz 4“ findet auch „Bürgergeld“)
- Sprachspezifische Analyse (z. B. Deutsch: „Anträge“ findet „Antrag“)
- Zugriffsschutz: geschützte Seiten finden nur berechtigte Mitglieder

**Ergebnisse**

- Gruppierung und Filter nach Kategorien (pro Seite oder per Meta-Tag im Template)
- Bildvorschau (Open-Graph-Bild), Textauszug mit hervorgehobenen Suchbegriffen, Dateityp-Badge (PDF, DOCX …)
- „Mehr laden“ ohne Seitenwechsel
- Anzeige pro Modul einstellbar: Bild und Bildgröße, Text, Länge des Auszugs, URL, Trefferanzahl, Filter …

**Darstellung**

- Zwei Frontend-Module: **ProSearch** (Ergebnis-Panel) und **ProSearch Type Ahead** (Suchfeld mit Vorschlägen)
- Optionaler **Suchbutton** (Lupe), der die Suche inline aufklappt oder als Overlay über der Seite öffnet
- Mehrfach auf einer Seite einsetzbar (z. B. Header und mobiles Menü)
- Funktioniert auch ohne JavaScript, kompatibel mit strikter Content Security Policy

**KI (optional, über [bluebot AI Cloud](https://bluebot-it.com/))**

- **Semantische Suche:** findet Inhalte auch ohne gemeinsames Stichwort („Karten für Kinder“ → „Familienvorstellung“)
- **KI-Antwort:** kurze Antwort mit Quellenangaben über den Suchergebnissen, mit Daumen hoch/runter
- **Datenquellen (Function Calling):** die KI fragt bei passenden Suchanfragen eine API ab (z. B. Spielplan „nächstes
  Wochenende“) und zeigt deren Ergebnisse in einem eigenen Abschnitt
- Verarbeitung in der EU, Abrechnung per Prepaid-Guthaben

**Barrierefreiheit** (BFSG, EN 301 549 / WCAG 2.1 AA)

- Tastaturbedienung, sichtbarer Fokus, Screenreader-Ansagen für Ergebnisse
- Vorschläge nach ARIA-1.2-Combobox-Muster, Treffer als Liste mit Überschriften
- Berücksichtigt `prefers-reduced-motion` und `forced-colors`; geprüft mit axe-core (0 Verstöße)

**Analyse**

- **ProSearch → Analyse:** beliebte Begriffe, Trends, Suchen ohne Treffer, Klickrate, Wochentage/Uhrzeiten, KI-Antworten,
  Datenquellen sowie Status, Verbrauch und Warteschlange der semantischen Suche
- Suchprotokoll mit CSV-Export, Auswertung der KI-Antworten
- Datensparsam: keine IP-Adressen, keine personenbezogenen Daten

**Datenschutz und Sicherheit**

- Suchbegriff wird per POST gesendet (nicht in URL, Server-Logs oder Referrer), mit CSRF-Schutz
- API-Keys verschlüsselt gespeichert, kein Zugriff aus dem Browser

---

## Installation

**Voraussetzungen:** Contao 5, PHP ≥ 8.3.

Über den Contao Manager: nach `alnv/prosearch-indexer-contao-adapter-bundle` suchen und installieren
([Eintrag im Extension-Verzeichnis](https://extensions.contao.org/?q=pro&pages=1&p=alnv%2Fprosearch-indexer-contao-adapter-bundle)).

Oder per Composer:

```bash
composer require alnv/prosearch-indexer-contao-adapter-bundle
vendor/bin/contao-console contao:migrate
```

Nach jedem Update `contao:migrate` ausführen (bzw. im Contao Manager / Install-Tool die Datenbank aktualisieren).

**Kostenlos testen:** Einen Demo-Zugang (30 Tage) gibt es unter https://app.sineos.de/.

---

## Einrichtung in 5 Schritten

### 1. Zugangsdaten eintragen

Backend → **ProSearch → Zugangsdaten** → Paket „API-Key“ wählen, API-Token und Lizenzschlüssel für die Domain
eintragen und speichern. Das Backend prüft Lizenz und Verbindung sofort und meldet das Ergebnis.

### 2. Sprache wählen (Analyzer)

In der Seitenstruktur, Seitentyp **„Startpunkt einer Webseite“**, unter den ProSearch-Einstellungen den Analyzer
passend zur Sprache wählen:

| Analyzer | Wirkung |
|---|---|
| `german` / `english` / `french` | empfohlen: Stoppwörter, Wortstamm; `german` gleicht zusätzlich ä/ö/ü/ß an |
| `standard` | trennt an Satzzeichen, Kleinschreibung |
| `contao` (Vorgabe) | trennt nur an Leerzeichen |

Eine Änderung wirkt erst nach einem Neuaufbau des Index (`prosearch:index:rebuild --root=<ID> --force`).

### 3. Frontend-Modul anlegen

Unter **Themes → Frontend-Module** ein Modul **ProSearch** oder **ProSearch Type Ahead** anlegen und im Layout
oder auf einer Seite einbinden (siehe [Konfiguration](#konfiguration)).

### 4. Suchindex aufbauen

**System → Systemwartung → „Suchindex aktualisieren“** (oder `vendor/bin/contao-console contao:crawl`). Danach
überträgt ein Cronjob die Seiten minütlich in den Index. Den Stand zeigt
`vendor/bin/contao-console prosearch:index:status`.

### 5. Kategorien benennen

Nach der Indexierung erscheinen unter **ProSearch → Kategorien** alle gefundenen Kategorien. Hier vergibst du
Bezeichnungen und Übersetzungen, die im Frontend als Filter und Gruppenüberschrift erscheinen.

---

## Konfiguration

### Frontend-Module

| Modul | Verhalten |
|---|---|
| **ProSearch** | Live-Ergebnisse in einem Panel, gruppiert nach Kategorie, mit Filter und „Mehr laden“ |
| **ProSearch Type Ahead** | Suchfeld mit Vorschlägen: Suchbegriffe („einfach“) oder Treffer („erweitert“); die Ergebnisliste erscheint auf der Weiterleitungsseite oder direkt unter dem Feld |

Wichtige Einstellungen im Modul:

| Bereich | Einstellungen |
|---|---|
| Suche | Sprache, Domains, Mindestlänge, Treffer pro Seite, Fuzzy-Suche, Dokumente im Browser öffnen |
| Suchbutton | Lupe statt Suchfeld; Darstellung **inline** oder **Overlay**, Beschriftung, Schließen bei Klick außerhalb |
| Anzeige der Suchergebnisse | Kategorien, Bild + Bildgröße, Text (Auszug, Beschreibung, beides, keiner), Länge des Auszugs, Dateityp-Badge, Elemente ausblenden (URL, Trefferanzahl, „Meinten Sie“, Filter, Gruppenüberschriften) |
| Semantische Suche und KI-Antwort | Semantische Suche an/aus, Gewichtung, Mindestscore, **KI-Antwort anzeigen** |
| Style-Einstellungen | Keine CSS-Dateien laden (für eigenes CSS) |
| Weiterleitung, Template | Ergebnisseite, eigenes Modul- und Treffer-Template |

### Kategorien

Kategorien werden pro Seite (Seitentyp „Reguläre Seite“) eingetragen oder im Template per Meta-Tag gesetzt, z. B. für
News oder Events:

```php
<?php $GLOBALS['TL_HEAD']['search:type'] = '<meta name="search:type" content="news"/>'; ?>
```

Mehrere Kategorien mit Komma trennen. Änderungen werden mit dem nächsten Indexaufbau übernommen.

### Bilder

Das Vorschaubild kommt aus dem Open-Graph-Tag der Seite (`<meta property="og:image" content="…">`), am einfachsten
über eine Open-Graph-Erweiterung. Wird mit dem nächsten Indexaufbau übernommen.

### Synonyme

Unter **ProSearch → Synonyme**: Zielbegriff (z. B. „Bürgergeld“) und Synonyme („Hartz 4“, „ALG 2“). Der eingegebene
Begriff wird immer gesucht, die Synonyme kommen hinzu. Sehr allgemeine Wörter („Antrag“) besser nicht als Synonym
eintragen.

### Semantische Suche und KI-Antwort

1. **ProSearch → Zugangsdaten** → Lizenz bearbeiten → **Semantische Suche aktivieren** und speichern.
2. In der Palette **Semantische Suche und KI** erscheint jetzt **Guthaben aufladen** → Konto anlegen und per
   E-Mail-Code bestätigen. Die API-Keys werden automatisch und verschlüsselt gespeichert. Anschließend ein Paket kaufen.
3. Schon indexierte Seiten erhalten ihre Vektoren automatisch: Nach dem Verbinden des Kontos bzw. dem Speichern
   der API-Keys werden alle ohne Vektoren übertragenen Dokumente erneut in die Warteschlange gestellt, der Cronjob
   berechnet die fehlenden Vektoren und überträgt sie. Ein Neuaufbau des Index ist nicht nötig.
4. Im Frontend-Modul **Semantische Suche verwenden** und optional **KI-Antwort anzeigen** aktivieren.

Ohne Guthaben oder bei einer Störung fällt die Suche automatisch auf die normale Volltextsuche zurück; die KI-Antwort
entfällt dann einfach.

#### Ein Konto für mehrere Projekte (z. B. Agenturen)

Ein Konto der KI-Cloud kann beliebig viele Projekte versorgen. Im zweiten und jedem weiteren Projekt unter
**Guthaben aufladen** statt „Konto anlegen“ **Bestehendes Konto verbinden** wählen: Nach Eingabe des Codes aus der
E-Mail erhält das Projekt eigene API-Keys (mit der Domain im Namen); die Keys der anderen Projekte bleiben gültig.

- **Guthaben:** gehört dem Konto. Der Verbrauch aller Projekte wird davon abgezogen; Aufladungen und Rechnungen
  laufen auf den Kontoinhaber.
- **Verbrauch:** Jedes Projekt zeigt nur den Verbrauch seiner eigenen Keys, auch früherer (das Projekt merkt sich
  alle Key-IDs). Monate, die älter als etwa ein halbes Jahr sind, führt die KI-Cloud nur noch als Kontosumme; sie
  fehlen in der Projektansicht.
- **Rechte:** Die Keys eines Projekts haben volle Kontorechte. Redakteur:innen von Kundenprojekten daher die Rechte
  „Guthaben kaufen“ und „Konto verwalten“ nicht geben.

> **Datenschutz:** Für semantische Suche und KI-Antwort gehen Seiteninhalte und Suchanfragen an bluebot AI Cloud
> (Verarbeitung in der EU). Bitte in der Datenschutzerklärung erwähnen und einen AVV abschließen. KI-Antworten sind
> im Frontend als KI-generiert gekennzeichnet (AI Act, Art. 50).

### Datenquellen (Function Calling)

Die KI entscheidet pro Suchanfrage, ob eine API abgefragt wird, und füllt deren Parameter aus der Anfrage
(„Was läuft nächstes Wochenende für Kinder?“ → `date_from: 2026-12-12`, `date_to: 2026-12-13`, `keyword: Kinder`).
Die Ergebnisse erscheinen in einem eigenen Abschnitt zwischen KI-Antwort und Treffern, ohne Scoring. Benötigt den
Chat-Key, nicht die semantische Suche.

1. **ProSearch → Datenquellen → Neue Datenquelle:** Funktionsname, **Beschreibung für die KI** (was liefert die
   Quelle, wann verwenden), Parameter, URL mit Platzhaltern (`https://api.example.org/events?from={date_from}`),
   Authentifizierung und JSON-Pfade der Antwort (Liste, Titel, URL, Text, Bild, Datum).
2. **Testen** (Symbol in der Liste): Mit einer Test-Suchanfrage zeigt der Test, ob und mit welchen Werten die KI
   die Quelle aufruft und was zurückkommt.
3. Im Frontend-Modul unter **Datenquellen** auswählen.

Eine Beispiel-Datenquelle „Wikipedia (Test)“ ist angelegt (inaktiv).

**Anforderungen an eine API:** nur lesend, ohne Nebenwirkungen (keine Buchung, kein Warenkorb); HTTPS mit
JSON-Antwort; Parameter als einfache Werte (Text, Zahl, Ja/Nein, Auswahl, Datum `YYYY-MM-DD`); Antwort in wenigen
Sekunden; pro Eintrag mindestens ein Titel, möglichst eine URL; Fehler als HTTP-Status, „keine Treffer“ als `200`
mit leerer Liste oder `404`; fester Server-Schlüssel statt Login pro Besucher; nur öffentliche Daten.

**Sicherheit:** Die URL kommt immer aus dem Backend (Platzhalter nur in Pfad und Query, URL-kodiert); Argumente
außerhalb des Schemas werden verworfen; private und reservierte Adressen sind gesperrt, die geprüfte IP wird für die
Anfrage festgehalten, Weiterleitungen werden nicht verfolgt; Ergebnisse werden als Text ausgegeben, Links nur
http(s) oder Pfade der eigenen Website; der API-Schlüssel liegt verschlüsselt in der Datenbank.

**Kosten und Tempo:** Die Entscheidung dauert 1–2 s und kostet rund 0,01 Cent (`tool_choice: required` mit der
Zusatzfunktion `no_api_needed`); gleiche Anfragen werden pro Tag gecacht, API-Ergebnisse pro
Datenquelle (Cache-Dauer im Backend).

**Eigene PHP-Datenquellen** (z. B. Catalog-Manager, Kalender, interne Dienste): `Functions\SearchFunctionInterface`
implementieren; der Service wird automatisch erkannt (Tag `prosearch.search_function`) und ist im Modul wählbar.

> **Datenschutz:** Die Suchanfrage geht an bluebot, die daraus abgeleiteten Parameter an die API. Bitte in der
> Datenschutzerklärung erwähnen.

### Suchanalyse

- **ProSearch → Analyse**, Reiter **Suche und KI:** Kennzahlen, Verlauf, Top-Begriffe, Trends, Suchen ohne Treffer,
  KI-Antworten, Datenquellen (wie oft die KI eine API abgefragt hat, mit/ohne Ergebnisse, Fehler, Klickrate,
  Antwortzeit, je Datenquelle und Suchbegriff)
- **ProSearch → Analyse**, Reiter **Semantische Suche:** Status, Verbrauch, Warteschlange und Nachholen der Vektoren
- **ProSearch → Suchprotokoll:** alle Suchen, CSV-Export, Protokoll leeren

Analyse und Protokoll sind getrennt für Redakteur:innen freischaltbar. Die früheren Module „Dashboard“ und
„Semantische Suche“ sind in „Analyse“ aufgegangen, „Guthaben“ ist Teil der „Zugangsdaten“; `contao:migrate` überträgt
die Berechtigungen. Die Abfragen der Datenquellen landen in
`tl_search_function_log`; ihre Parameter werden nur als Hash gespeichert. Automatisches Löschen alter Einträge (gilt
für Suchprotokoll, KI-Antworten und Datenquellen):

```yaml
# config/config.yaml
alnv_pro_search_indexer_contao_adapter:
    stats:
        log_retention_days: 730   # 0 = unbegrenzt (Standard)
```

### Index zurücksetzen

**System → Systemwartung → Daten bereinigen → „ProSearch-Index zurücksetzen“** löscht Index und erfasste Dokumente.
Kategorien (mit Bezeichnungen), Statistik, Synonyme, Zugangsdaten und Moduleinstellungen bleiben erhalten. Danach
die Website neu crawlen.

### Staging-Umgebungen

Eine Kopie der Produktionsdatenbank schreibt mit derselben Lizenz in denselben Index. Auf Staging deshalb in der
`.env.local` setzen:

```dotenv
PROSEARCH_QUEUE_CRON=false
```

---

## Tipps für CSS-Entwickler:innen

### Eigenes CSS statt Standard-CSS

Das mitgelieferte CSS (`default.scss`) ist bewusst schlicht. Für ein eigenes Design entweder

- **überschreiben** (empfohlen, Funktionen wie Overlay und Fokus bleiben erhalten), oder
- im Modul **„Keine CSS-Dateien laden“** aktivieren und alles selbst schreiben. Für Suchbutton/Overlay braucht
  es dann mindestens `[hidden] { display: none }` und `position: fixed` für `.ps-search__bar`.

### CSS-Variablen

```css
.ps-search {
    --ps-toggle-size: 48px;                    /* Suchbutton (Lupe) */
    --ps-overlay-backdrop: rgba(0, 0, 0, .6);  /* Hintergrund des Overlays */
    --ps-overlay-width: 1040px;                /* Breite des Overlays */
}

.ps-search__answer {                           /* KI-Antwort */
    --ps-answer-accent: #e6007e;
    --ps-answer-bg: #fdf5f9;
    --ps-answer-border: #f3c6dd;
    --ps-answer-color: #222;
    --ps-answer-muted: #666;
    --ps-answer-font: inherit;
    --ps-answer-font-size: 1rem;
    --ps-answer-line-height: 1.55;
    --ps-answer-gap: 20px;                     /* Abstand zu den Ergebnissen */
    --ps-answer-reserved-height: 18rem;        /* reservierter Platz während die Antwort entsteht */
}
```

### Die wichtigsten Klassen

| Klasse | Element |
|---|---|
| `.ps-search` | Wurzel des Moduls |
| `.ps-search--toggle`, `--toggle-inline`, `--toggle-overlay` | Modul mit Suchbutton und Darstellung |
| `.ps-search__toggle`, `.ps-search__bar`, `.ps-search__bar-close` | Lupe, aufklappende Leiste, Schließen-Button |
| `.elasticsearch-input` | Suchfeld mit Button |
| `.ps-combobox__listbox`, `.ps-combobox__option` | Vorschlagsliste |
| `.elasticsearch-results-panel` | Ergebnis-Panel |
| `.categories-headline`, `.result-category`, `.category-name` | Filter und Gruppenüberschriften |
| `.result-list` > `.result-hit` > `a.hit` | Trefferliste; darin `.image`, `.title`, `.description`, `.summary`, `.url`, `.doc-type` |
| `.elasticsearch-more-button` | „Mehr laden“ |
| `.ps-search__answer`, `__answer-heading`, `__answer-text`, `__answer-cite`, `__answer-sources` | KI-Antwort, Quellenmarker, Quellenliste |

**Zustandsklassen:** `.is-open` (Suchleiste offen), `.results_open` (Ergebnisse sichtbar), am `<body>`
`.search-panel-open` und `.ps-search-overlay-open` (Overlay offen, Seite scrollt nicht), am `<html>` `.ps-js`
(JavaScript aktiv).

### Typische Stolpersteine

- **Suche im Header/Menü:** Navigations-Regeln des Themes (`nav ul`, `nav li a`, `nav em` …) greifen auch in der
  Suche. Mit einem Selektor wie `.navbar .ps-search__bar ul { … }` zurücksetzen. Kein `#header` voranstellen, sonst
  schlägt die ID auch die gewollten Suche-Styles.
- **Overlay wird abgeschnitten:** Eltern mit `filter` oder `backdrop-filter` (z. B. Sticky-Header mit Unschärfe)
  begrenzen ein `position: fixed`-Element. Die Suche schaltet diese Effekte beim Öffnen automatisch ab
  (Klasse `.ps-search-unclip`). Ein `transform` am Eltern-Element hat dieselbe Wirkung und muss im Theme vermieden
  werden.
- **Theme-Klasse `.invisible`:** Labels mit `.invisible` sind nur für Screenreader. Nicht per `display: none`
  ausblenden, sonst fehlt die Beschriftung.
- **Fokus nicht entfernen:** `outline: none` nur zusammen mit einem eigenen `:focus-visible`-Stil.

---

## Infos für Entwickler:innen

### Architektur

Das Bundle spricht nicht direkt mit OpenSearch/Elasticsearch, sondern mit dem **ProSearch-Proxy** (REST-API), der
Index und Suche ausführt, die Lizenz prüft und Anfragen begrenzt. Standard ist der gehostete Proxy von SINEOS; ein
eigener Proxy (`alnv/prosearch-proxy-bundle`) lässt sich in den Zugangsdaten oder per `PROSEARCH_PROXY_URL`
eintragen.

Erfassung und Übertragung sind getrennt: Der Contao-Crawler schreibt Seiten und PDFs in `tl_indices` (plus
Textabschnitte in `tl_indices_chunks`), ein Cronjob überträgt Änderungen in den Index. Fällt der Proxy aus, wird
weiter erfasst und später übertragen.

### Konsolenbefehle

```bash
vendor/bin/contao-console prosearch:index:status                 # Queue, Suchserver, Fehler, KI-Status
vendor/bin/contao-console prosearch:index:sync                   # Queue sofort abarbeiten
vendor/bin/contao-console prosearch:index:sync --retry-failed --now
vendor/bin/contao-console prosearch:index:rebuild --requeue-only # alle Dokumente neu übertragen
vendor/bin/contao-console prosearch:index:rebuild --force        # Index neu anlegen und befüllen
vendor/bin/contao-console prosearch:index:purge [--force]        # kompletter Reset (ohne --force nur Vorschau)
vendor/bin/contao-console prosearch:engine:detect                # Suchserver neu erkennen
vendor/bin/contao-console prosearch:embeddings:backfill --dry-run # fehlende Embeddings nachholen (zeigt Kosten)
```

### Umgebungsvariablen

| Variable | Bedeutung |
|---|---|
| `PROSEARCH_PROXY_URL` | Proxy, wenn im Backend keiner eingetragen ist (Standard: `https://prosearch.sineos.de/`) |
| `PROSEARCH_PROXY_API_KEY` | optionaler API-Key des Proxys |
| `PROSEARCH_PROXY_VERIFY_TLS` | TLS-Prüfung, nur lokal abschalten |
| `PROSEARCH_QUEUE_CRON` | `false` = keine automatische Übertragung (Staging) |
| `PROSEARCH_SECRET_KEY` | Schlüssel für die Verschlüsselung der API-Keys (Standard: `APP_SECRET`; Änderung macht gespeicherte Keys unlesbar) |

Weitere Optionen (Chunk-Größe, PDF-Limits, Queue, KI) stehen unter `alnv_pro_search_indexer_contao_adapter` in
`config/config.yaml`; alle sind optional:

```bash
vendor/bin/contao-console config:dump-reference alnv_pro_search_indexer_contao_adapter
```

### Templates

| Template | Inhalt |
|---|---|
| `mod_elasticsearch`, `mod_elasticsearch_header`, `mod_elasticsearch_type_ahead` | Modul (Formular, Suchbutton) |
| `ps_search_panel` | Ergebnisbereich (Filter, Gruppen, Liste, „Mehr laden“) |
| `elasticsearch_result` | ein Treffer |

Ein Modul-Template gilt als aktuell, wenn es `data-prosearch` enthält; die `data-ps-*`-Attribute sind die
Anknüpfungspunkte des Skripts und sollten in eigenen Templates erhalten bleiben. Im Treffer-Template stehen
`$this->display['url']`, `['imageTag']`, `['docTypeLabel']` und `['headingLevel']` bereit; abgeschaltete Bilder und
Texte sind bereits geleert.

Templates **ohne** `data-prosearch` (Vue-Templates aus Version < 4) laufen im Legacy-Modus weiter (Vue,
autoComplete.js, `j_elasticsearch*`). Sie sind nicht vollständig barrierefrei und brauchen bei CSP `'unsafe-eval'`;
eine Umstellung auf die aktuellen Templates wird empfohlen.

### Hooks

| Hook | Signatur |
|---|---|
| `psCreateMapping` | `(array &$params, array $options, object $context)`: Index-Mapping vor dem Anlegen ändern |
| `psParseSearchResults` | `(array $results, array $options, object $context): array`: Ergebnisse nachbearbeiten |
| `psProxySearchRequest` | `(array &$request, array $keywords, array $options, string $mode)`: Suchanfrage an den Proxy ändern |
| `psEmbeddingQuery` | `(string $text, string $query): string`: Text für die semantische Suche anpassen |

### AJAX-Endpunkte

Alle Endpunkte erwarten POST mit Contao-Request-Token (Header `X-CSRF-Token` oder Feld `REQUEST_TOKEN`); jede Antwort
liefert in `requestToken` ein frisches Token. Bei `403` einmal mit diesem Token wiederholen.

| Endpunkt | Parameter | Antwort |
|---|---|---|
| `POST /prosearch/search/results` | `query`, `module`, `root`, optional `categories[]`, `group`, `search_after`, `view` | `{keywords, results: {hits, total, didYouMean, searchAfter, answer, functions}, view?, requestToken}` |
| `POST /prosearch/search/autocompletion` | `query`, `module`, `root` | `{keywords, results: {hits: [{term}], didYouMean}, requestToken}` |
| `POST /prosearch/search/answer` | wie Suche; mit `Accept: text/event-stream` als Stream | KI-Antwort mit Quellen |
| `POST /prosearch/search/functions` | wie Suche | `{result: {function, heading, count, cached}, view: {html}}` oder `{result: null, reason}` |
| `POST /prosearch/search/functions/click` | `token` (Attribut `data-ps-function-log` des Abschnitts) | `{stored}` |
| `POST /prosearch/stat/click` | `url`, `query`, optional `categories[]` | `{requestToken}` |

```js
let token = (document.querySelector('input[name="REQUEST_TOKEN"]') || {}).value || '';

async function search(query, retried) {
    const response = await fetch('/prosearch/search/results', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {'X-CSRF-Token': token, 'Accept': 'application/json'},
        body: new URLSearchParams({query: query, module: '28', root: '1'})
    });
    const json = await response.json();
    token = json.requestToken || token;

    return 403 === response.status && !retried ? search(query, true) : json;
}
```

Die alten Pfade (`/elastic/search/*`, `/stat/click`) funktionieren noch, entfallen aber in Version 5.

### Tests

```bash
vendor/bin/phpunit --testsuite unit
PROSEARCH_STATS_TEST_DATABASE_URL='mysql://user:pass@127.0.0.1:3306/x' vendor/bin/phpunit --testsuite integration
```

Die Integrationstests legen je Test eine temporäre Datenbank an und löschen sie danach.

---

## Kosten

| Posten | Abrechnung |
|---|---|
| **Contao Search Pro** (Lizenz und gehosteter Suchserver) | Lizenz pro Domain über SINEOS, Preise auf der [Produktseite](https://www.sineos.de/contao/contao-search-pro). Demo 30 Tage kostenlos. |
| **Semantische Suche und KI-Antwort** (optional) | Prepaid-Guthaben im ProSearch Wallet (bluebot AI Cloud), nach Verbrauch. Pakete ab 10 €, das Guthaben verfällt nicht. |

Richtwerte für die KI-Funktionen:

- **Semantische Suche:** sehr günstig. Eine Website mit rund 35 Seiten kostet einmalig etwa 0,02 € für die
  Aufbereitung; unveränderte Inhalte werden nie erneut berechnet. 1 Mio. Suchanfragen kosten etwa 3–4 €.
- **KI-Antwort:** Kosten pro Antwort abhängig vom Umfang; gleiche Fragen werden aus dem Cache beantwortet. Die
  Analyse zeigt die tatsächlichen Kosten.

Ist das Guthaben aufgebraucht, läuft die normale Suche ohne Unterbrechung weiter.

---

## Ansprechpartner

| | |
|---|---|
| **Vertrieb, Lizenz und Support** | SINEOS GmbH, https://www.sineos.de |
| **Entwicklung** | Alexander Naumov, https://alexandernaumov.de |
| **KI-Dienste** (Wallet, Abrechnung) | bluebot AI Cloud, https://bluebot-it.com/ |

Fehler und Wünsche bitte mit Contao-Version, Bundle-Version und der Ausgabe von
`vendor/bin/contao-console prosearch:index:status` melden.
