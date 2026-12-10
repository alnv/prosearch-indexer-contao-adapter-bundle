<?php

// Legends
$GLOBALS['TL_LANG']['tl_module']['search_legend'] = 'Sucheinstellungen';
$GLOBALS['TL_LANG']['tl_module']['toggle_legend'] = 'Suchbutton';
$GLOBALS['TL_LANG']['tl_module']['display_legend'] = 'Anzeige der Suchergebnisse';
$GLOBALS['TL_LANG']['tl_module']['ai_legend'] = 'Semantische Suche und KI';
$GLOBALS['TL_LANG']['tl_module']['style_legend'] = 'Stylesheets';

// Search
$GLOBALS['TL_LANG']['tl_module']['psLanguage'] = ['Sprache (ISO 639)', 'Sprache der durchsuchten Dokumente, z. B. „de“. Sie muss mit der Sprache in der Seitenstruktur übereinstimmen. Leer = Sprache der aktuellen Seite.'];
$GLOBALS['TL_LANG']['tl_module']['psDomains'] = ['Domains', 'Domains, die durchsucht werden. Mehrere Domains durch Kommas trennen.'];
$GLOBALS['TL_LANG']['tl_module']['psSearchCategories'] = ['Kategorien', 'Die Suche liefert nur die ausgewählten Kategorien, in dieser Reihenfolge. Keine Auswahl = alle Kategorien.'];
$GLOBALS['TL_LANG']['tl_module']['psAutoCompletionType'] = ['Art der Vorschläge', '„Wortvervollständigung“ schlägt Suchbegriffe vor, „Suchergebnisse“ zeigt passende Seiten direkt an.'];
$GLOBALS['TL_LANG']['tl_module']['psReference'] = [];
$GLOBALS['TL_LANG']['tl_module']['psReference']['simple'] = ['Wortvervollständigung', 'Suchbegriffe vorschlagen'];
$GLOBALS['TL_LANG']['tl_module']['psReference']['advanced'] = ['Suchergebnisse', 'Passende Seiten direkt vorschlagen'];
$GLOBALS['TL_LANG']['tl_module']['psOpenDocumentInBrowser'] = ['Dokumente im Browser öffnen', 'PDFs und andere Dateien im Browser anzeigen statt herunterladen.'];

// Search button
$GLOBALS['TL_LANG']['tl_module']['psSearchToggle'] = ['Suchleiste erst nach Klick auf den Suchbutton anzeigen', 'Das Modul zeigt zunächst nur einen Suchbutton (Lupe); ein Klick öffnet die Suchleiste. Nach einer Suche ist sie bereits geöffnet. Ohne JavaScript ist die Suchleiste immer sichtbar.'];
$GLOBALS['TL_LANG']['tl_module']['psToggleStyle'] = ['Darstellung', 'Wie sich die Suchleiste öffnet.'];
$GLOBALS['TL_LANG']['tl_module']['psToggleStyleOptions'] = [
    'inline' => 'Inline (klappt neben bzw. unter dem Button auf, z. B. im Header)',
    'overlay' => 'Overlay (Ebene über der Seite, mobil bildschirmfüllend)',
];
$GLOBALS['TL_LANG']['tl_module']['psToggleLabel'] = ['Beschriftung des Buttons', 'Sichtbarer Text neben der Lupe. Leer = nur die Lupe (der Text „Suche öffnen“ ist dann nur für Screenreader).'];
$GLOBALS['TL_LANG']['tl_module']['psToggleCloseOutside'] = ['Bei Klick außerhalb schließen', 'Inline: Ein Klick außerhalb bzw. auf den abgedunkelten Hintergrund schließt Suchleiste und Ergebnisse; der Suchbegriff bleibt erhalten. Overlay: Ein Klick auf den abgedunkelten Hintergrund schließt die Ebene.'];

// Display of the results
$GLOBALS['TL_LANG']['tl_module']['psShowImage'] = ['Bild anzeigen', 'Bild bzw. Datei-Icon der Treffer anzeigen.'];
$GLOBALS['TL_LANG']['tl_module']['psImageSize'] = ['Bildgröße', 'Leer = das Bild wird in Originalgröße ausgegeben.'];
$GLOBALS['TL_LANG']['tl_module']['psResultText'] = ['Text der Treffer', 'Text unter dem Titel. Der Textauszug zeigt die Fundstellen des Suchbegriffs; ohne Fundstelle den Anfang der Beschreibung.'];
$GLOBALS['TL_LANG']['tl_module']['psResultTextOptions'] = [
    'summary' => 'Textauszug mit Fundstellen',
    'description' => 'Beschreibung',
    'both' => 'Beschreibung und Textauszug',
    'none' => 'Kein Text',
];
$GLOBALS['TL_LANG']['tl_module']['psSummaryLength'] = ['Länge des Textauszugs', 'Maximale Anzahl Zeichen (Standard: 250).'];
$GLOBALS['TL_LANG']['tl_module']['psShowDocType'] = ['Dateityp anzeigen', 'Bei Dokumenten den Dateityp (z. B. PDF) neben dem Titel anzeigen.'];
$GLOBALS['TL_LANG']['tl_module']['psHideElements'] = ['Elemente ausblenden', 'Diese Elemente werden nicht angezeigt. „Mehr laden“ erscheint immer, wenn es weitere Ergebnisse gibt (Anzahl pro Seite: „Elemente pro Seite“).'];
$GLOBALS['TL_LANG']['tl_module']['psHideElementsOptions'] = [
    'url' => 'URL der Treffer',
    'status' => 'Trefferanzahl („x Ergebnisse für …“; die Ansage für Screenreader bleibt)',
    'didYouMean' => '„Meinten Sie …“',
    'categoryFilter' => 'Kategorie-Filter',
    'groupHeadings' => 'Gruppenüberschriften der Kategorien (eine durchgehende Liste)',
];
$GLOBALS['TL_LANG']['tl_module']['psResultsTemplate'] = ['Template der Suchtreffer', 'Template eines einzelnen Suchtreffers (Standard: elasticsearch_result).'];
$GLOBALS['TL_LANG']['tl_module']['psPreventCssLoading'] = ['Keine CSS-Dateien laden', 'Die mitgelieferten Stylesheets nicht einbinden, z. B. wenn das Theme die Suche selbst gestaltet.'];

// Semantic search and AI
$GLOBALS['TL_LANG']['tl_module']['psSemanticSearch'] = ['Semantische Suche verwenden', 'Kombiniert die Volltextsuche mit einer Suche nach Bedeutung (KI-Cloud, Einrichtung unter „Zugangsdaten“). Ohne Einrichtung sucht das Modul weiter nur im Volltext. Suchanfragen werden dafür an die KI-Cloud übertragen.'];
$GLOBALS['TL_LANG']['tl_module']['psVectorWeight'] = ['Gewichtung der Bedeutungssuche', 'Anteil der Bedeutungssuche am Gesamtscore (0–1). Leer = Standard 0.7, die Volltextsuche erhält dann 0.3.'];
$GLOBALS['TL_LANG']['tl_module']['psMinScore'] = ['Mindestscore (optional)', 'Treffer unter diesem kombinierten Score (0–1) werden ausgeblendet, z. B. 0.2. Leer = keine Grenze.'];
$GLOBALS['TL_LANG']['tl_module']['psAiAnswer'] = ['KI-Antwort anzeigen', 'Über den Suchergebnissen erscheint eine KI-Antwort auf Basis der gefundenen Textabschnitte, mit Quellen und Daumen hoch/runter. Suchanfrage und Textabschnitte werden an die KI-Cloud (Verarbeitung in der EU) übertragen – bitte in der Datenschutzerklärung erwähnen. Die Kosten werden vom Guthaben abgebucht.'];
$GLOBALS['TL_LANG']['tl_module']['psFunctions'] = ['Datenquellen', 'Die KI entscheidet pro Suchanfrage, ob eine dieser Datenquellen abgefragt wird; deren Ergebnisse erscheinen in einem eigenen Abschnitt. Benötigt den KI-Antwort-Key der Zugangsdaten, nicht die semantische Suche. Suchanfragen werden dafür an die KI-Cloud übertragen.'];
