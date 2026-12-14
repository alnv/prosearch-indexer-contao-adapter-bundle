# Contao Search Pro

ProSearch ist eine Website-Suche für Contao. Sie indexiert veröffentlichte Seiten und verlinkte PDFs, schlägt beim Tippen Begriffe vor und kann Treffer nach frei vergebenen Kategorien filtern oder gruppieren. Das Suchfeld lässt sich etwa im Seitenkopf einbinden, die Trefferliste auf einer eigenen Seite.

Diese README beschreibt die Version für Contao 4.13 und 5. Der frühere Stand für Contao 4.9 bleibt im Commit `e2f3029` erhalten. Was sich mit der hybriden Suche und KI-Antworten ändert, steht im [Ausblick auf ProSearch 4](#ausblick-auf-prosearch-4).

[Produktseite bei SINEOS](https://www.sineos.de/contao/contao-search-pro) · [Video zur Suche](https://www.youtube.com/watch?v=MFjcACLUUbQ)

## Was kann die Suche?

| Funktion | Was sie leistet |
| --- | --- |
| Volltextsuche | Durchsucht Seiteninhalte und Text aus verlinkten PDFs. Sprachabhängige Analyzer bestimmen, wie der Suchserver Wörter zerlegt und vergleicht. |
| Vorschläge und Tippfehler | Type Ahead zeigt beim Tippen Begriffe oder passende Treffer an. Je nach Anfrage liefert die Suche „Meinten Sie …?“-Vorschläge. Die Fuzzy-Suche lässt sich pro Modul einstellen. |
| Kategorien und Synonyme | Inhalte lassen sich zum Beispiel als `news`, `stellenangebote` oder `veranstaltungen` kennzeichnen. Synonyme helfen, wenn Besucher:innen anders suchen, als die Redaktion schreibt. |
| Trefferanzeige | Titel, Beschreibung, hervorgehobene Textauszüge und Bildvorschau aus `og:image`. Strukturierte Daten können als Rich Snippets erscheinen, wenn das Modul diese Option nutzt. |
| Index und Statistik | Im Backend lassen sich indexierte Einträge prüfen und einzeln neu übertragen. Die Statistik erfasst unter anderem Suchbegriffe, Trefferzahlen und Klicks. |

Die PDF-Suche verarbeitet Text aus Dateien der Contao-Dateiverwaltung mit einer Größenbegrenzung von ungefähr 5 MB pro Datei. Scans ohne Textebene werden nicht per OCR erkannt.

## Installation

Das Bundle verlangt PHP `^8.3` und `contao/core-bundle` `~4.13 || ~5.0`. Maßgeblich sind die Abhängigkeiten der installierten Paketversion.

Im **Contao Manager** nach `alnv/prosearch-indexer-contao-adapter-bundle` suchen und das Paket installieren ([Eintrag im Contao Extension Directory](https://extensions.contao.org/?q=pro&pages=1&p=alnv%2Fprosearch-indexer-contao-adapter-bundle)). Alternativ im Projektverzeichnis:

```bash
composer require alnv/prosearch-indexer-contao-adapter-bundle
```

Anschließend die Datenbank im Contao Manager aktualisieren. Unter Contao 5 geht das auch per CLI: zuerst mit `php vendor/bin/contao-console contao:migrate --dry-run` die Änderungen ansehen, dann mit `php vendor/bin/contao-console contao:migrate` anwenden.

## Konfiguration

### Zugangsdaten und erster Index

1. Im Backend **Elasticsearch → Zugangsdaten** öffnen. Unter **Paket** die Option **API-Key** auswählen und API-Token sowie Lizenzschlüssel für die jeweilige Domain hinterlegen. Zugangsdaten für die gehostete Suche gibt es bei [SINEOS](https://app.sineos.de/).
2. In der **Seitenstruktur** den Startpunkt der Website prüfen. Dort findest du unter **Elasticsearch-Einstellungen** die Analyzer-Auswahl. `contao` ist die Vorgabe. Für sprachspezifische Suche gibt es unter anderem `german`, `english` und `french`. Bei Änderungen am Mapping genügt es nicht, nur die Suchabfrage anzupassen: Das betroffene Mapping und der Index müssen zur neuen Konfiguration passen.
3. Unter **Themes → Frontend-Module** ein Suchmodul anlegen und im Layout oder auf einer Seite einbinden. Wenn das Suchfeld auf eine eigene Ergebnisseite weiterleiten soll, diese im Modul als Weiterleitungsseite auswählen und dort die Suche einbinden.
4. In der **Systemwartung** den Suchindex aktualisieren. Danach im Backend unter **Elasticsearch → Indexes** kontrollieren, ob die erwarteten Seiten und PDFs erfasst wurden, und eine Suche im Frontend testen.

Der Standardbetrieb mit Lizenz nutzt den SINEOS-Proxy. Der Code enthält auch Direktadapter für Elasticsearch, Elasticsearch Cloud und OpenSearch. Diese Verbindungsarten sind in der Standardmaske dieses Branches nicht als Pakete auswählbar.

### Module und redaktionelle Einstellungen

| Modul oder Einstellung | Verwendung |
| --- | --- |
| **Elasticsearch** (`elasticsearch`) | Suchformular mit Trefferliste und Kategorienfiltern. |
| **Elasticsearch Type Ahead** (`elasticsearch_type_ahead`) | Suchfeld mit Vorschlägen. **Einfach** zeigt Suchbegriffe, **Erweitert** zeigt Treffer. |
| Sucheinstellungen im Modul | Hier stellst du unter anderem Suchsprache, Domains, Kategorien, Mindestlänge, Treffer pro Seite und Fuzzy-Suche ein. |
| Kategorien in der Seitenstruktur | In einer regulären Seite unter **Elasticsearch-Einstellungen → Kategorie** eine oder mehrere Kategorien kommasepariert angeben. Verwende Kleinbuchstaben und keine Leer- oder Sonderzeichen in den einzelnen Schlüsseln. |
| **Elasticsearch → Kategorien** | Den Schlüsseln lesbare Namen und Übersetzungen für Filter und Gruppen geben. |
| **Elasticsearch → Synonyme** | Varianten für einen Suchbegriff pflegen, etwa `stellenangebote` und `jobs`. |

Änderungen an Inhalten, Kategorien im HTML oder Vorschaubildern übernimmt die Suche beim nächsten Indexieren der betroffenen Seite. Der optionale OpenAI-Assistent im aktuellen Modul kann bei fehlenden oder schwachen Treffern einspringen; er braucht einen dafür eingerichteten Assistenten. Das ist nicht die integrierte hybride Suche aus ProSearch 4.

### CLI: Crawl, Synchronisation und Auto-Delete

Der Crawl erfasst neue bzw. geänderte Seiten und PDFs. Unter Contao 5 kannst du ihn aus dem Projektverzeichnis starten:

```bash
php vendor/bin/contao-console contao:crawl --subscribers=search-index
```

Die CLI braucht erreichbare Website-Domains. Sind in den Startpunkten keine Domains gesetzt, kann `framework.router.default_uri` als Fallback dienen. Prüfe vor einem Lauf, dass die CLI die richtige Umgebung erreicht und dem TLS-Zertifikat vertraut. Ein Crawl schreibt in den konfigurierten Suchindex.

Diese beiden Contao-5-Jobs laufen ausschließlich per CLI, initialisieren Contao vor dem Zugriff auf die Daten und sind standardmäßig aus:

| Umgebungsvariable | Aufgabe |
| --- | --- |
| `PROSEARCH_SYNC_ENABLED=1` | `SynchronizeIndices` überträgt neue oder lokal aktualisierte Dokumente aus `tl_indices`. Fehlgeschlagene Übertragungen bleiben zur Wiederholung vorgemerkt. Der Job crawlt die Website nicht. |
| `PROSEARCH_AUTO_DELETE_ENABLED=1` | `DeleteIndices` arbeitet zum Löschen markierte Dokumente ab. Im Mehrindexbetrieb bleibt ein Eintrag vorgemerkt, wenn sein Zielindex nicht ermittelt werden kann. |

Vor dem Aktivieren in `.env.local` das Suchziel und vorhandene Löschmarkierungen prüfen. Der Standardaufruf `php vendor/bin/contao-console contao:cron` gehört minütlich in den System-Cron; ein bereits vorhandener Aufruf reicht aus. `php vendor/bin/contao-console contao:cron:list` zeigt die Registrierung, nicht den Aktivierungsstatus. Im Lizenzmodus verwendet die CLI die Domain aus der gespeicherten Dokument-URL. Sind mehrere Domain-Schlüssel konfiguriert, braucht das Dokument einen dazu passenden Schlüssel.

## Frontend-Entwicklung

### Templates, CSS und Metadaten

| Datei | Aufgabe |
| --- | --- |
| `mod_elasticsearch.html5` und `mod_elasticsearch_type_ahead.html5` | Markup der beiden Module. Eigene Varianten kannst du im Modul als Template auswählen. |
| `elasticsearch_result.html5` | Markup für einen Treffer. Lege eine Variante mit dem Präfix `elasticsearch_result` an und wähle sie als Ergebnistemplate aus. |
| `j_elasticsearch.html5` und `j_elasticsearch_type_ahead.html5` | JavaScript der Module, unter anderem für Anfragen, Vorschläge und das Nachladen von Treffern. |

Die Vorlagen stehen in [`src/Resources/contao/templates/`](src/Resources/contao/templates/). Lege projektbezogene Varianten in Contao an, statt die mitgelieferten Dateien zu ändern. Mit `psPreventCssLoading` im Frontend-Modul lässt sich das Bundle-CSS abschalten; das JavaScript lädt weiterhin.

Für dynamische Detailseiten, etwa Nachrichten oder Veranstaltungen, kann ein Template eigene Suchkategorien in den Seitenkopf schreiben:

```php
<?php
$GLOBALS['TL_HEAD']['search:type'] = '<meta name="search:type" content="news,veranstaltungen">';
```

Der Indexer liest das gerenderte HTML. Für ein Vorschaubild kannst du dort z. B. `<meta property="og:image" content="https://www.example.org/files/suche/vorschau.jpg">` ausgeben. Nach einer Änderung die Seite neu indexieren.

### Eigene Suche per JavaScript

Verwende `query` in der URL und sende `module` (ID des Frontend-Moduls), `root` (ID des Website-Startpunkts) und optionale `categories[]` im Formular-Body. Die Endpunkte gehören zur Contao-Website; Suchserver-Zugangsdaten gehören nicht ins Browser-Skript.

```js
async function searchPro(query, { moduleId, rootId, categories = [], baseUrl = '/' }) {
    const url = new URL('elastic/search/results', new URL(baseUrl, window.location.origin));
    url.searchParams.set('query', query);

    const body = new URLSearchParams({ module: String(moduleId), root: String(rootId) });
    for (const category of categories) {
        body.append('categories[]', category);
    }

    const response = await fetch(url, { method: 'POST', body });
    if (!response.ok) {
        throw new Error(`ProSearch: HTTP ${response.status}`);
    }

    const data = await response.json();
    return data.results?.hits ?? [];
}
```

Bei einer Installation in einem Unterverzeichnis `baseUrl` mit abschließendem `/` setzen, z. B. `/contao/`.

| Endpunkt | Hinweise |
| --- | --- |
| `POST /elastic/search/results` | Die Antwort enthält `keywords` und `results`. Ein Treffer enthält u. a. `title`, `usedUrl`, `summary` und serverseitig gerendertes HTML in `template`. Mit `group=1` im Formular-Body kommen die Treffer als Kategoriengruppen statt als flache Liste. Für weitere Treffer den `sort`-Wert des letzten Treffers, sofern vorhanden, kommasepariert als URL-Parameter `search_after` übergeben. |
| `POST /elastic/search/autocompletion` | Gleiche Grundparameter. Liefert Vorschläge in `results.hits` und gegebenenfalls Korrekturvorschläge in `results.didYouMean`. |
| `POST /stat/click` | Erfasst einen Klick. `query` kommt in die URL, die Treffer-URL als `url` und optional `categories[]` in den Formular-Body. |

## Backend-Entwicklung

### Vom Contao-Dokument zum Treffer

[`ProSearchIndexer`](src/Search/ProSearchIndexer.php) ist als `contao.search_indexer` registriert. Er prüft das Contao-Dokument, bevor [`Indices`](src/Search/Indices.php) und [`PDFIndices`](src/Search/PDFIndices.php) Inhalte aufbereiten. Zum Beispiel werden Seiten mit deaktivierter Suche und Inhalte aus der Frontend-Vorschau nicht indexiert. Die lokalen Suchdokumente liegen in `tl_indices`, strukturierte Zusatzdaten in `tl_microdata`. Der Adapter überträgt die Dokumente an den Suchserver. Bei der Ausgabe baut das Bundle Treffer aus den lokalen Daten auf und prüft bei geschützten Treffern die Mitgliedsgruppen.

Für eigene Konsolenbefehle und Jobs: `ContaoFramework` injizieren und `initialize()` aufrufen, bevor Contao-Modelle oder `Contao\Database` verwendet werden. Datenbankzugriffe, die auf einer frischen CLI-Instanz getestet werden, decken Fehler auf, die im bereits initialisierten Backend nicht auffallen.

### Hooks

Callbacks registrierst du im eigenen Projekt oder Bundle in der Contao-Konfiguration. Die ersten drei Hooks laufen dort, wo die Anfrage oder das Mapping vom Adapter tatsächlich aufgebaut wird. Bei Betrieb über den Lizenz-Proxy muss eine solche Änderung am ausführenden Suchdienst verfügbar sein; ein lokaler Hook verändert nicht den internen Query-Aufbau des entfernten Dienstes.

| Hook | Callback-Parameter | Zweck |
| --- | --- | --- |
| `psCreateMapping` | `array &$params, array $options, object $adapter` | Mapping vor dem Anlegen des Index ändern. |
| `psSearchQuery` | `array &$params, array $keywords, int $tryCounts, array $options, object $adapter` | Suchanfrage vor dem Versand an den Suchserver verändern. |
| `psAutoCompilation` | `array &$params, array $keywords, array $options, object $adapter` | Anfrage für Suchvorschläge verändern. Der Hook-Name ist historisch. |
| `psParseSearchResults` | `array $results, array $options, object $controller` | Die vorbereitete Ergebnisantwort bearbeiten und das geänderte Array zurückgeben. Dieser Hook läuft im Contao-Frontend-Controller. |

Beispiel für die Registrierung eines Hooks in `contao/config/config.php`:

```php
<?php
$GLOBALS['TL_HOOKS']['psParseSearchResults'][] = [\App\Search\SearchResultHook::class, 'onResults'];
```

`App\Search\SearchResultHook` ist dabei eine eigene, per PSR-4 ladbare Klasse. Wenn du das Antwortformat erweiterst, lass die vorhandenen Felder stehen, damit die mitgelieferten Module weiter funktionieren.

## Ausblick auf ProSearch 4

Die folgenden Funktionen gehören zum Entwicklungsbranch `next`, nicht zu `main`.

- **Hybride Suche:** ProSearch 4 kombiniert klassische Stichwortsuche (BM25) mit Vektorsuche über Textabschnitte. So kann eine Anfrage wie „Karten für Kinder“ auch eine „Familienvorstellung“ finden. Das setzt Embeddings und einen Suchserver mit Hybrid-Unterstützung voraus. Ist die Vektorsuche nicht verfügbar, bleibt die Volltextsuche nutzbar.
- **KI-Antwort mit Quellen:** Optional erzeugt die Suche über bluebot AI Cloud eine Antwort aus passenden Textabschnitten und verlinkt auf die Quellen. Die Anfrage dafür läuft getrennt von der Trefferliste; normale Treffer müssen nicht auf die Antwort warten.
- **Externe Datenquellen:** Für passende Anfragen kann ProSearch 4 eine konfigurierte, lesende API abfragen, z. B. einen Veranstaltungskalender. Deren Ergebnisse erscheinen getrennt von den regulären Suchtreffern.
- **Betrieb und Integration:** Eine Warteschlange trennt das Erfassen von Inhalten von der Übertragung an den ProSearch-Proxy. `next` enthält außerdem Befehle für Indexstatus, Synchronisation und Embedding-Backfill sowie neue `/prosearch/`-Endpunkte. Konfiguration und Frontend-Anbindung vor einem Wechsel mit der [README auf `next`](https://github.com/alnv/prosearch-indexer-contao-adapter-bundle/blob/next/README.md) abgleichen.

## Ansprechpartner

- Vertrieb, Lizenz und Support: [SINEOS GmbH](https://www.sineos.de/)
- Entwicklung: [Alexander Naumov](https://alexandernaumov.de/)
