<?php

use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;

$GLOBALS['TL_LANG']['tl_indices']['types_legend'] = 'Inhaltstypen';
$GLOBALS['TL_LANG']['tl_indices']['meta_legend'] = 'Metadaten';
$GLOBALS['TL_LANG']['tl_indices']['page_legend'] = 'Seite';
$GLOBALS['TL_LANG']['tl_indices']['settings_legend'] = 'Einstellungen';
$GLOBALS['TL_LANG']['tl_indices']['document_legend'] = 'Indexierte Inhalte';
$GLOBALS['TL_LANG']['tl_indices']['protected_legend'] = 'Zugriffsschutz';

$GLOBALS['TL_LANG']['tl_indices']['types'] = ['Inhaltstypen', 'Die Inhaltstypen, denen dieses Dokument zugeordnet ist.'];
$GLOBALS['TL_LANG']['tl_indices']['title'] = ['Titel', 'Der Titel, der im Suchergebnis angezeigt wird.'];
$GLOBALS['TL_LANG']['tl_indices']['description'] = ['Beschreibung', 'Die Beschreibung, die im Suchergebnis angezeigt wird.'];
$GLOBALS['TL_LANG']['tl_indices']['url'] = ['URL', 'Die Adresse der indexierten Seite.'];
$GLOBALS['TL_LANG']['tl_indices']['domain'] = ['Domain', ''];
$GLOBALS['TL_LANG']['tl_indices']['images'] = ['Vorschaubilder', ''];
$GLOBALS['TL_LANG']['tl_indices']['document'] = ['Daten', ''];
$GLOBALS['TL_LANG']['tl_indices']['last_indexed'] = ['Zuletzt indexiert', ''];
$GLOBALS['TL_LANG']['tl_indices']['state'] = ['Status', ''];
$GLOBALS['TL_LANG']['tl_indices']['language'] = ['Sprache', ''];
$GLOBALS['TL_LANG']['tl_indices']['doc_type'] = ['Dokumenttyp', ''];
$GLOBALS['TL_LANG']['tl_indices']['origin_url'] = ['Ursprüngliche URL', ''];
$GLOBALS['TL_LANG']['tl_indices']['pageId'] = ['Seite', ''];
$GLOBALS['TL_LANG']['tl_indices']['protected'] = ['Dokument schützen', 'Das Dokument nur für bestimmte Mitgliedergruppen in der Suche anzeigen.'];
$GLOBALS['TL_LANG']['tl_indices']['groups'] = ['Erlaubte Mitgliedergruppen', 'Nur Mitglieder dieser Gruppen finden das Dokument in der Suche.'];
$GLOBALS['TL_LANG']['tl_indices']['vector_files'] = ['Vektordatei erstellen', ''];
$GLOBALS['TL_LANG']['tl_indices']['reindex'] = ['Seite neu indexieren', ''];
$GLOBALS['TL_LANG']['tl_indices']['settings'] = ['Sucheinstellungen', 'Hier können Sie festlegen, wie dieses Dokument indexiert und in der Suche angezeigt wird.'];

$GLOBALS['TL_LANG']['tl_indices']['indices_text'] = ['Fließtext', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_strong'] = ['Hervorgehobener Text', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h1'] = ['Überschrift H1', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h2'] = ['Überschrift H2', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h3'] = ['Überschrift H3', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h4'] = ['Überschrift H4', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h5'] = ['Überschrift H5', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h6'] = ['Überschrift H6', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_document'] = ['PDF-Text', ''];

$GLOBALS['TL_LANG']['tl_indices']['settings_options'] = [
    'preventIndexMetadata' => 'Titel, Beschreibung und Bild bei der nächsten Indexierung nicht überschreiben',
    'preventIndex' => 'Nicht erneut indexieren',
    'doNotShow' => 'In der Suche ausblenden'
];

$GLOBALS['TL_LANG']['tl_indices']['states'][States::ACTIVE] = 'Aktiv';
$GLOBALS['TL_LANG']['tl_indices']['states'][States::DELETE] = 'Gelöscht';
