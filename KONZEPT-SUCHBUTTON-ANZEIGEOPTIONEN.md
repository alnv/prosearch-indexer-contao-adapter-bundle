# Konzept: Suchbutton und Anzeigeoptionen im ProSearch-FE-Modul

Stand: 04.12.2026 · Status: **umgesetzt** (04.12.2026, siehe „Umsetzung – Abweichungen“ am Ende)

## Ziel

1. **Suchbutton:** Das Modul zeigt zunächst nur einen Button (Lupe). Erst ein Klick öffnet die Suchleiste. Danach verhält sich alles wie im normalen Modul: Eingabe, Vorschläge, Ergebnisse.
2. **Anzeigeoptionen:** Im Modul lässt sich per Checkbox festlegen, welche Teile der Suchergebnisse erscheinen, z. B. Bild, Beschreibung oder Textauszug, Kategorien.

## Ist-Stand (kurz)

| Baustein | Wo | Bedeutung für das Konzept |
|---|---|---|
| Modul `prosearch` (Panel, gruppiert, Kategorie-Filter, Ergebnis-Layer mit Schließen-Button) | `Modules/ElasticsearchModule.php`, `mod_elasticsearch.html5` | Suchbutton und Optionen gelten hier |
| Modul `prosearch_type_ahead` (Liste, Autovervollständigung) | `Modules/ElasticsearchTypeAheadModule.php`, `mod_elasticsearch_type_ahead.html5` | ebenso |
| Gemeinsame Logik, Modul-Konfiguration an das JS (`data-prosearch`) | `Modules/SearchModuleTrait.php` (`addFrontendData`) | neue Optionen hier ergänzen |
| Treffer-HTML (Bild, Titel, Beschreibung, Auszug, URL) | `elasticsearch_result.html5`, Daten aus `Entity/Result.php` | Anzeigeoptionen für einzelne Treffer |
| Ergebnisbereich (Status, „Meinten Sie“, Kategorie-Filter, Gruppen, „Mehr laden“) | `ps_search_panel.html5`, `Search/SearchPanelRenderer.php` | Anzeigeoptionen für den Bereich |
| Ergebnisse per AJAX | `ProSearchController::searchResults` lädt das Modul über seine ID und rendert mit denselben Templates | Optionen greifen automatisch auch bei AJAX, wenn beide Wege dieselbe Hilfsklasse nutzen |
| JS: Panel öffnen/schließen, Escape, Fokus | `prosearch-search.js` (`openPanel`, `closePanel`) | Suchbutton dort einbauen |

Heute zeigt das Treffer-Template **Beschreibung und Auszug**. Gibt es keine Treffer-Hervorhebungen, *ist* der Auszug die Beschreibung (`Result.php`). Dann steht derselbe Text doppelt da. Die neuen Optionen lösen das mit.

---

## Teil A – Suchbutton („Ausklappbare Suche“)

### Entscheidung: Option im bestehenden Modul, kein neuer Modultyp

Eine Checkbox **„Suchleiste erst nach Klick auf den Suchbutton anzeigen“** in beiden Modultypen. Ein eigener Modultyp würde alle Sucheinstellungen doppeln: Sprache, Domains, Kategorien, KI usw. Die Option kann man dagegen in jedem Modul einfach einschalten, z. B. für die Lupe im Header.

### Backend-Felder (`tl_module`)

| Feld | Typ | Default | Zweck |
|---|---|---|---|
| `psSearchToggle` | Checkbox, `submitOnChange` | aus | Suchbutton aktivieren (Subpalette) |
| `psToggleStyle` | Radio: `inline` / `overlay` (beide in Version 1) | `inline` | **inline:** Leiste klappt neben bzw. unter dem Button auf, z. B. im Header. **overlay:** Leiste als Layer über der Seite, mit Schließen-Button, auf Mobilgeräten bildschirmfüllend |
| `psToggleLabel` | Text | leer → Sprachdatei | Beschriftung des Buttons. Leer: nur das Lupen-Icon, der Text ist dann nur für Screenreader da |
| `psToggleCloseOutside` | Checkbox | an | Klick außerhalb schließt die Leiste, wenn sie leer ist und keine Ergebnisse offen sind |

### Markup (Default-Templates)

Das folgende Markup wird **nur ausgegeben, wenn `psSearchToggle` aktiv ist** (`<?php if ($this->searchToggle): ?>` im Template). Ohne Option bleibt das HTML exakt wie heute. Sonst würde der neue Wrapper `ps-search__bar` Theme-CSS mit Selektoren wie `.elasticsearch-container-inside > form` brechen.

```html
<div class="ps-search ps-search--collapsible" data-prosearch="…">
  <button type="button" class="ps-search__toggle" aria-expanded="false" aria-controls="…_bar" data-ps-toggle>
    <img src="…search-icon.svg" alt=""><span class="invisible">Suche öffnen</span>
  </button>
  <div id="…_bar" class="ps-search__bar" data-ps-bar>
    <form …> … (unverändert) … </form>
    <button type="button" class="ps-search__bar-close" data-ps-bar-close><span class="invisible">Suche schließen</span></button>
  </div>
  … Status / Ergebnisbereich unverändert …
</div>
```

- **Progressive Enhancement:** Ohne JavaScript ist die Leiste sichtbar und der Button ausgeblendet, die Suche bleibt also nutzbar. Erst das JS klappt sie ein (Klasse `is-collapsed`, Attribut `hidden` an der Leiste).
- **Startet offen nur nach einer Suche:** Gibt es auf der Seite Ergebnisse (`$panel !== null` bzw. Keywords im Request), ist die Leiste schon geöffnet. Sonst wäre die Ergebnisseite „zu“. Ohne Suche startet sie auch auf der Ergebnisseite geschlossen.

### Verhalten (`prosearch-search.js`)

- **Klick auf den Button:** Die Leiste öffnet sich, der Fokus geht ins Suchfeld, `aria-expanded="true"`. Ein erneuter Klick schließt sie.
- **Schließen:** Escape (wenn keine Vorschlagsliste offen ist), Schließen-Button oder Klick außerhalb (laut Option). Ein offener Ergebnis-Layer wird mit geschlossen, über das vorhandene `closePanel()`. Der Fokus geht zurück auf den Button.
- **Overlay:**
  - Der Fokus bleibt im Layer (Tab-Falle), der Hintergrund scrollt nicht (`overflow: hidden` am `body`).
  - Schließen per Escape.
- **Animation:** nur über CSS, abgeschaltet bei `prefers-reduced-motion`.
- **Neue JS-Konfiguration:** `toggle: {style, closeOutside, open}` in `data-prosearch`, gesetzt in `addFrontendData()`.

### Sprachdateien (`default.php`, de/en)

`MSC.searchToggleOpen` („Suche öffnen“), `MSC.searchToggleClose` („Suche schließen“).

### CSS (`default.scss`)

- `.ps-search--collapsible`, `.ps-search__toggle`, `.ps-search__bar`
- `.ps-search__bar--overlay`: fixiert, mit Hintergrund-Abdunklung
- Die Lupe nutzt das vorhandene `search-icon.svg`.
- `psPreventCssLoading` gilt weiter. Wer eigenes CSS nutzt, bekommt nur die Klassen. Inline funktioniert auch ohne CSS, overlay nicht (siehe Kompatibilität).

### Eigene Templates

Kopien von `mod_elasticsearch*.html5` ohne die neuen `data-ps-toggle`/`data-ps-bar`-Attribute funktionieren weiter wie bisher. Die Option hat dort nur keine Wirkung. Die README zeigt das nötige Markup. Alte Vue-Templates (`isLegacyTemplate()`) bekommen die Funktion nicht.

---

## Teil B – Anzeigeoptionen der Suchergebnisse

### Backend-Felder (`tl_module`, neue Legende „Anzeige der Ergebnisse“)

**Treffer**

| Feld | Typ | Optionen | Default (= heutiges Verhalten) |
|---|---|---|---|
| `psShowImage` | Checkbox | Bild bzw. Datei-Icon anzeigen | an |
| `psImageSize` | Contao-Bildgröße (`imageSize`-Widget), Subpalette von `psShowImage` | z. B. 120×80 Crop | leer = wie heute (Originalbild über `{{image::…}}`) |
| `psResultText` | Radio | `summary` Textauszug mit Suchtreffern · `description` Beschreibung · `both` · `none` | SQL-Default `both` (= heutiges Template, gilt für alle bestehenden Module), DCA-`default` `summary` (nur neu angelegte Module) |
| `psSummaryLength` | Zahl | Zeichen des Auszugs | 250 (heute fest codiert in `Result.php`) |
| `psResultElements` | Checkbox-Liste (multiple) | `url` URL anzeigen · `type` Dateityp-Badge (PDF, DOCX …, aus `doc_type`) | `url` an, `type` aus |

**Ergebnisbereich**

| Feld | Typ | Optionen | Default |
|---|---|---|---|
| `psPanelElements` | Checkbox-Liste (multiple) | `status` sichtbare Trefferanzahl („x Ergebnisse für …“; die Screenreader-Ansage bleibt immer) · `didYouMean` „Meinten Sie …“ · `categoryFilter` Kategorie-Filter-Buttons · `groupHeadings` Gruppen-Überschriften (nur Panel-Modul) · `loadMore` „Mehr laden“ | alle an |

„Kategorien verstecken“ heißt damit konkret: `categoryFilter` und/oder `groupHeadings` abwählen. Ohne Gruppen-Überschriften zeigt das Panel-Modul eine durchgehende Liste. Die Reihenfolge der Kategorien aus `psSearchCategories` bleibt.

Die KI-Antwort bleibt bei der vorhandenen Option `psAiAnswer`.

### Umsetzung

1. **Neue Klasse `Search/DisplayOptions`** (unveränderliches Wertobjekt): `DisplayOptions::fromModule(?ModuleModel)`. Fehlt das Modul, gelten die Defaults. Beide Wege nutzen dieselbe Klasse, damit sie nicht auseinanderlaufen:
   - serverseitig: `SearchModuleTrait::renderResults()`
   - AJAX: `ProSearchController::searchResults()`
2. **Treffer (`SearchResultProvider::addTemplate`)** bekommt die Optionen:
   - **Flags fürs Template:** `$this->display = ['image' => true, 'description' => false, …]` für neue bzw. eigene Templates.
   - **Leeren abgewählter Felder** (nur `mainImage`, `description`, `summary`): Damit halten sich auch bestehende eigene Templates an die Optionen, denn sie prüfen schon `if ($this->description)`. Das Leeren passiert **nach** den Hooks `psParseSearchHit` und `psParseSearchResults`, die weiter alle Daten sehen.
   - **`usedUrl` wird nie geleert**, weil Templates es auch für den Link (`href`) nutzen. „URL anzeigen“ (`psResultElements: url`) und das Dateityp-Badge wirken nur über das Flag `$this->display[…]`, also im Standard-Template und in angepassten Kopien.
   - **Bildgröße:** Mit `psImageSize` rendert das Template das Bild über `{{picture::…?size=…}}` oder `Figure`/`FigureBuilder` statt `{{image::…}}`, mit dem `alt`-Text aus den Metadaten.
   - **Auszugslänge:** `psSummaryLength` wird in `Result.php` statt der festen 250 genutzt.
3. **Ergebnisbereich (`SearchPanelRenderer::buildData`)** bekommt die Flags im Kontext. Das Template `ps_search_panel.html5` fragt sie ab:
   - `categoryFilter` → `categories` leer;
   - `groupHeadings` → Gruppen ohne `label`;
   - `didYouMean` → Liste leer; `loadMore` → `hasMore = false`. Beides wirkt über leere Daten auch in eigenen `ps_search_panel`-Kopien.
   - `status` → nur die sichtbare Zeile `suggest-results-for` entfällt (Flag `showStatus`, braucht die Abfrage im Template). Die Live-Region `ps-search__status` für Screenreader bleibt immer.

   **Aufpassen bei `loadMore`:** Das JS lädt weitere Seiten auch beim Scrollen bzw. über den Button. Ohne den Button zeigt das Modul nur die erste Seite (`perPage`). So steht es auch im Backend-Hinweis.
4. **Vorschläge der Autovervollständigung** (`suggest: hits` im Type-Ahead-Modul) bleiben kompakt: nur Titel und ggf. Bild. Die Optionen gelten dort nicht, das ist bewusst ausgeklammert.
5. **Cache:** Ergebnis-HTML wird pro Anfrage gerendert. Ein Cache-Schlüssel, in den die Optionen einfließen müssten, ist nicht betroffen. Das ist bei der Umsetzung noch einmal zu prüfen.

### Migration / Kompatibilität

**Grundsatz:** Ohne eingeschaltete Optionen ändert sich an bestehenden Modulen nichts, weder im HTML noch im Verhalten.

| Bereich | Verhalten nach dem Update |
|---|---|
| Bestehende Module | SQL-Defaults der neuen Spalten = heutige Ausgabe (Suchbutton aus, `psResultText = both`, alle Elemente an). **Keine Daten-Migration nötig**: Contao legt nur die Spalten an (`contao:migrate`). |
| Neue Module | DCA-`default` `psResultText = summary` (keine doppelten Texte) |
| Eigene Modul-Templates (`mod_elasticsearch*`) | funktionieren weiter; der Suchbutton wirkt erst mit dem neuen Markup |
| Eigene Treffer-Templates (`elasticsearch_result`) | funktionieren weiter; Bild, Beschreibung und Auszug folgen den Optionen über leere Felder, „URL anzeigen“ und das Badge erst mit `$this->display` |
| Eigene `ps_search_panel`-Templates | Kategorie-Filter, Gruppen-Überschriften, „Meinten Sie“ und „Mehr laden“ folgen den Optionen; „Trefferanzahl ausblenden“ braucht die Abfrage von `showStatus` |
| Alte Vue-Templates (`isLegacyTemplate()`) | unverändert, ohne die neuen Funktionen |
| AJAX ohne Modul-ID (alte gecachte Seiten) | Standardwerte = heutige Ausgabe |
| Hooks `psParseSearchHit`, `psParseSearchResults` | unverändert, sehen weiter alle Daten |

**Beim Einschalten zu beachten**
- **`psPreventCssLoading` (eigenes CSS):** Inline funktioniert auch ohne CSS (über das `hidden`-Attribut). Overlay braucht CSS im eigenen Theme; die nötigen Regeln stehen in der README.
- **Browser-Cache direkt nach dem Update:** Kommt neues HTML mit altem JS aus dem Cache, bleibt die Suchleiste einfach offen (ohne JavaScript nutzbar). Das betrifft nur Module mit eingeschaltetem Suchbutton. Die Asset-URLs bekommen deshalb eine Versionsangabe (Dateiname oder Parameter).

---

## Paletten (Vorschlag)

```
… {search_legend} … ;
{toggle_legend},psSearchToggle;                 // Subpalette: psToggleStyle,psToggleLabel,psToggleCloseOutside
{display_legend},psShowImage,psResultText,psSummaryLength,psResultElements,psPanelElements;   // psShowImage → psImageSize
{ai_legend} … ; {style_legend} … ; {template_legend:hide} …
```

Die Datenbankfelder legt Contao über die DCA-`sql`-Definitionen an (`contao:migrate`).

## Tests

- **Unit:** `DisplayOptions` (Defaults, fehlendes Modul, alle Kombinationen), `SearchPanelRenderer` mit abgeschalteten Bereichen, `Result` mit `psSummaryLength`.
- **Funktional:** Serverseitige und AJAX-Ausgabe desselben Moduls sind gleich (gleiche Optionen → gleiches HTML).
- **Rückwärtskompatibilität:** Ein Modul mit den SQL-Defaults rendert Byte für Byte wie vorher, als Snapshot-Vergleich von Modul-HTML und Treffer-HTML. Ein eigenes Treffer-Template mit `usedUrl` im `href` behält seinen Link, auch wenn „URL anzeigen“ aus ist.
- **Manuell (Browser):**
  - Suchbutton mit Tastatur (Tab, Enter, Escape, Fokus zurück), Screenreader-Ansage von `aria-expanded`, mobil im Overlay.
  - Seite ohne JavaScript.
  - Ergebnisseite startet mit offener Leiste.

## Aufwand (Schätzung)

| Teil | Aufwand |
|---|---|
| A – Suchbutton (inline **und** overlay, JS, CSS, a11y) | ca. 1,5 Tage |
| B – Anzeigeoptionen (DCA, DisplayOptions, Templates, Migration, Tests) | ca. 1–1,5 Tage |

## Entscheidungen (04.12.2026)

1. **Overlay oder inline:** beide Varianten in der ersten Version.
2. **Optionen-Auswahl:** Die Liste passt so, nichts fehlt und nichts ist überflüssig.
3. **Kategorien:** Kein Kategorie-Label pro Treffer. Ausblendbar sind der Kategorie-Filter und die Gruppen-Überschriften (`psPanelElements`).
4. **Suchbutton:** in beiden Modultypen (`prosearch` und `prosearch_type_ahead`).
5. **Ergebnisseite:** Die Leiste ist dort nicht immer offen, sondern nur nach einer Suche.

## Umsetzung – Abweichungen vom Konzept (04.12.2026)

- **Ausblende-Liste statt Anzeige-Listen:** Statt `psResultElements` und `psPanelElements` gibt es eine Checkbox-Liste
  `psHideElements` (`url`, `status`, `didYouMean`, `categoryFilter`, `groupHeadings`) und eine eigene
  Checkbox `psShowDocType`. Grund: Contao speichert eine nicht angefasste Mehrfach-Checkbox als leer. Eine „Anzeigen“-Liste
  hätte bei bestehenden Modulen nach dem nächsten Speichern alles abgeschaltet. Leer heißt jetzt immer „wie bisher“.
- **Dateityp-Badge:** Dokumente stehen im Index mit `doc_type = file`; das Badge nimmt dann die Dateiendung aus der URL
  (höchstens 5 Zeichen, nur a–z/0–9).
- **Overlay nach einer Suche:** Wie Entscheidung 5 ist die Leiste nach einer abgeschickten Suche offen, auch als Overlay.

Geprüft: 264 Unit-Tests grün (neu: `DisplayOptionsTest`, Erweiterungen in `SearchPanelRendererTest`). Ausgabe der vier
Templates mit Default-Optionen byte-identisch zum vorherigen Stand. Im Browser auf der Dev-Seite getestet: Overlay
(Öffnen, Fokus, Tab-Falle, Escape in zwei Stufen, Klick auf den Hintergrund, PDF-Badge) und inline (ausgeblendete
Bilder, URL, Filter und Gruppen, Auszug mit 80 Zeichen).
- **„Mehr laden“ nicht ausblendbar** (Nachtrag 04.12.2026): Bei aktiver Paginierung erscheint der Button immer, die
  Option `loadMore` ist aus `psHideElements` entfernt. Bereits gespeicherte Werte werden ignoriert.
- **Kategorien** (`psSearchCategories`) stehen jetzt in der Legende „Anzeige der Ergebnisse“ statt bei der Suche.
