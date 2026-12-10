<?php

// Legends
$GLOBALS['TL_LANG']['tl_module']['search_legend'] = 'Such-Einstellungen';
$GLOBALS['TL_LANG']['tl_module']['style_legend'] = 'Style-Einstellungen';

// Fields
$GLOBALS['TL_LANG']['tl_module']['psLanguage'] = ['Sprache (ISO-639 Standard)', 'Welche Sprache soll abgefragt werden? Die Sprache muss mit der in der Seitenstruktur hinterlegten Sprache übereinstimmen. Leer = Sprache der aktuellen Seite.'];
$GLOBALS['TL_LANG']['tl_module']['psDomains'] = ['Domains', 'Hier kannst du die Domains eintragen, die durchsucht werden können. Mehrere Domains kannst du Komma getrennt eintragen.'];
$GLOBALS['TL_LANG']['tl_module']['psSearchCategories'] = ['Kategorien', 'Die Suche liefert nur die ausgewählten Kategorien, in dieser Reihenfolge. Keine Auswahl = alle Kategorien.'];
$GLOBALS['TL_LANG']['tl_module']['psAutoCompletionType'] = ['Art der Vorschläge', '„Wortvervollständigung“ schlägt Suchbegriffe vor, „Suchergebnisse“ zeigt passende Seiten direkt an.'];
$GLOBALS['TL_LANG']['tl_module']['psOpenDocumentInBrowser'] = ['Dokumente direkt im Browser öffnen', 'PDFs und andere Dateien im Browser anzeigen statt herunterzuladen.'];
$GLOBALS['TL_LANG']['tl_module']['psPreventCssLoading'] = ['Keine CSS-Dateien laden', 'Die mitgelieferten Stylesheets nicht einbinden, z. B. wenn das Theme die Suche selbst gestaltet.'];
$GLOBALS['TL_LANG']['tl_module']['psResultsTemplate'] = ['Template der Suchtreffer', 'Template für einen einzelnen Suchtreffer (Standard: elasticsearch_result).'];

// References
$GLOBALS['TL_LANG']['tl_module']['psReference'] = [];
$GLOBALS['TL_LANG']['tl_module']['psReference']['simple'] = ['Wortvervollständigung', 'Suchbegriffe vorschlagen'];
$GLOBALS['TL_LANG']['tl_module']['psReference']['advanced'] = ['Suchergebnisse', 'Passende Seiten direkt vorschlagen'];
$GLOBALS['TL_LANG']['tl_module']['ai_legend'] = 'Semantische Suche und KI-Antwort';
$GLOBALS['TL_LANG']['tl_module']['psSemanticSearch'] = ['Semantische Suche verwenden', 'Kombiniert Volltext (BM25) und Vektorsuche über Embeddings (bluebot AI Cloud, Einrichtung unter „Zugangsdaten“). Ohne eingerichtete Embeddings sucht das Modul weiter nur im Volltext. Suchanfragen werden dafür an bluebot übertragen.'];
$GLOBALS['TL_LANG']['tl_module']['psVectorWeight'] = ['Gewichtung Vektorsuche', 'Anteil der Vektorsuche am Gesamtscore (0–1, leer = Standard 0.7 → BM25 0.3).'];
$GLOBALS['TL_LANG']['tl_module']['psMinScore'] = ['Mindestscore (optional)', 'Treffer unter diesem kombinierten Score (0–1) werden ausgeblendet, z. B. 0.2. Leer = keine Grenze.'];
$GLOBALS['TL_LANG']['tl_module']['psAiAnswer'] = ['KI-Antwort anzeigen', 'Über den Suchergebnissen erscheint eine KI-Antwort (gpt-oss-120b über bluebot AI Cloud, OVHcloud EU) auf Basis der gefundenen Textabschnitte, mit Quellen und Daumen hoch/runter. Suchanfrage und Textabschnitte werden an bluebot übertragen (Datenschutzerklärung ergänzen); die Kosten gehen vom ProSearch Wallet ab.'];

$GLOBALS['TL_LANG']['tl_module']['toggle_legend'] = 'Suchbutton';
$GLOBALS['TL_LANG']['tl_module']['display_legend'] = 'Anzeige der Suchergebnisse';
$GLOBALS['TL_LANG']['tl_module']['psSearchToggle'] = ['Suchleiste erst nach Klick auf den Suchbutton anzeigen', 'Das Modul zeigt zunächst nur einen Suchbutton (Lupe). Ein Klick öffnet die Suchleiste. Nach einer Suche ist sie bereits geöffnet. Ohne JavaScript ist die Suchleiste immer sichtbar.'];
$GLOBALS['TL_LANG']['tl_module']['psToggleStyle'] = ['Darstellung', 'Wie sich die Suchleiste öffnet.'];
$GLOBALS['TL_LANG']['tl_module']['psToggleStyleOptions'] = ['inline' => 'Inline (klappt neben/unter dem Button auf, z. B. im Header)', 'overlay' => 'Overlay (Layer über der Seite, mobil bildschirmfüllend)'];
$GLOBALS['TL_LANG']['tl_module']['psToggleLabel'] = ['Beschriftung des Buttons', 'Sichtbarer Text neben der Lupe. Leer: nur die Lupe (der Text „Suche öffnen“ ist dann nur für Screenreader).'];
$GLOBALS['TL_LANG']['tl_module']['psToggleCloseOutside'] = ['Bei Klick außerhalb schließen', 'Inline: schließt die Suchleiste und die Ergebnisse bei einem Klick außerhalb bzw. auf den abgedunkelten Hintergrund. Der Suchbegriff bleibt erhalten. Overlay: ein Klick auf den abgedunkelten Hintergrund schließt den Layer.'];
$GLOBALS['TL_LANG']['tl_module']['psShowImage'] = ['Bild anzeigen', 'Bild bzw. Datei-Icon der Treffer anzeigen.'];
$GLOBALS['TL_LANG']['tl_module']['psImageSize'] = ['Bildgröße', 'Leer: das Bild wird wie bisher ausgegeben.'];
$GLOBALS['TL_LANG']['tl_module']['psResultText'] = ['Text der Treffer', 'Welcher Text unter dem Titel steht. Der Textauszug zeigt die Fundstellen des Suchbegriffs; ohne Fundstelle ist er der Anfang der Beschreibung.'];
$GLOBALS['TL_LANG']['tl_module']['psResultTextOptions'] = ['summary' => 'Textauszug mit Suchtreffern', 'description' => 'Beschreibung', 'both' => 'Beschreibung und Textauszug', 'none' => 'Kein Text'];
$GLOBALS['TL_LANG']['tl_module']['psSummaryLength'] = ['Länge des Textauszugs', 'Maximale Anzahl Zeichen (Standard: 250).'];
$GLOBALS['TL_LANG']['tl_module']['psShowDocType'] = ['Dateityp anzeigen', 'Bei Dokumenten den Dateityp (z. B. PDF) neben dem Titel anzeigen.'];
$GLOBALS['TL_LANG']['tl_module']['psHideElements'] = ['Elemente ausblenden', 'Diese Elemente erscheinen nicht. „Mehr laden“ erscheint immer, wenn es weitere Seiten gibt (Anzahl pro Seite: „Elemente pro Seite“).'];
$GLOBALS['TL_LANG']['tl_module']['psHideElementsOptions'] = ['url' => 'URL der Treffer', 'status' => 'Trefferanzahl („x Ergebnisse für …“; die Ansage für Screenreader bleibt)', 'didYouMean' => '„Meinten Sie …“', 'categoryFilter' => 'Kategorie-Filter', 'groupHeadings' => 'Gruppen-Überschriften der Kategorien (eine durchgehende Liste)'];
$GLOBALS['TL_LANG']['tl_module']['psFunctions'] = ['Datenquellen', 'Die KI entscheidet pro Suchanfrage, ob eine dieser Datenquellen abgefragt wird; ihre Ergebnisse erscheinen in einem eigenen Abschnitt. Benötigt den bluebot-Chat-Key (Zugangsdaten), funktioniert auch ohne semantische Suche. Suchanfragen werden dafür an bluebot übertragen.'];
