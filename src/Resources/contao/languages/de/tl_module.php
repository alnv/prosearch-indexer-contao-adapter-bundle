<?php

$GLOBALS['TL_LANG']['tl_module']['search_legend'] = 'Sucheinstellungen';
$GLOBALS['TL_LANG']['tl_module']['style_legend'] = 'Darstellung';
$GLOBALS['TL_LANG']['tl_module']['open_ai_legend'] = 'OpenAI-Einstellungen';

$GLOBALS['TL_LANG']['tl_module']['psSearchCategories'] = ['Kategorien', 'Die Suche liefert nur Ergebnisse aus den ausgewählten Kategorien. Ohne Auswahl wird in allen Kategorien gesucht.'];
$GLOBALS['TL_LANG']['tl_module']['psAutoCompletionType'] = ['Art der Vorschläge', 'Legt fest, ob beim Tippen Wortvervollständigungen oder direkt Suchergebnisse vorgeschlagen werden.'];
$GLOBALS['TL_LANG']['tl_module']['psResultsTemplate'] = ['Ergebnis-Template', 'Das Template für die Darstellung eines einzelnen Suchergebnisses.'];
$GLOBALS['TL_LANG']['tl_module']['psAnalyzer'] = ['Such-Analyzer', 'Der Analyzer, mit dem die Suchanfrage verarbeitet wird.'];
$GLOBALS['TL_LANG']['tl_module']['psOpenDocumentInBrowser'] = ['Dokumente im Browser öffnen', 'Dateien wie PDFs werden im Browser angezeigt statt heruntergeladen.'];
$GLOBALS['TL_LANG']['tl_module']['psDomains'] = ['Domains', 'Die Domains, die durchsucht werden. Mehrere Domains durch Kommas trennen.'];
$GLOBALS['TL_LANG']['tl_module']['psUseRichSnippets'] = ['Rich Snippets verwenden', 'Strukturierte Daten (z. B. FAQ) in den Suchergebnissen anzeigen.'];
$GLOBALS['TL_LANG']['tl_module']['psLanguage'] = ['Sprache (ISO 639)', 'Die Sprache, in der gesucht wird. Sie muss mit der Sprache des Startpunkts in der Seitenstruktur übereinstimmen.'];
$GLOBALS['TL_LANG']['tl_module']['psPreventCssLoading'] = ['Keine CSS-Dateien laden', 'Die mitgelieferten Stylesheets nicht einbinden, z. B. wenn das Theme eigene Styles mitbringt.'];

$GLOBALS['TL_LANG']['tl_module']['psOpenAssistant'] = ['Assistent', 'Stellen Sie sicher, dass der Assistent einen Vector Store mit den Elasticsearch-Dokumenten verwendet.'];
$GLOBALS['TL_LANG']['tl_module']['psUseOpenAi'] = ['OpenAI verwenden', 'Liefert Elasticsearch keine passenden Ergebnisse, beantwortet OpenAI die Anfrage.'];
$GLOBALS['TL_LANG']['tl_module']['psOpenAiRelevance'] = ['Relevanzschwelle', 'Ab diesem Relevanzwert springt OpenAI ein. Bei 40 wird OpenAI zum Beispiel aktiviert, wenn die Elasticsearch-Ergebnisse einen Relevanzwert von 40 oder weniger haben. So wird OpenAI nur bei wenig relevanten Ergebnissen genutzt.'];

$GLOBALS['TL_LANG']['tl_module']['psReference'] = [];
$GLOBALS['TL_LANG']['tl_module']['psReference']['simple'] = ['Wortvervollständigung', ''];
$GLOBALS['TL_LANG']['tl_module']['psReference']['advanced'] = ['Suchergebnisse', ''];
