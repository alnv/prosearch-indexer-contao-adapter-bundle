<?php

use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;

$GLOBALS['TL_LANG']['tl_indices']['types_legend'] = 'Content types';
$GLOBALS['TL_LANG']['tl_indices']['meta_legend'] = 'Metadata';
$GLOBALS['TL_LANG']['tl_indices']['page_legend'] = 'Page';
$GLOBALS['TL_LANG']['tl_indices']['settings_legend'] = 'Settings';
$GLOBALS['TL_LANG']['tl_indices']['document_legend'] = 'Indexed content';
$GLOBALS['TL_LANG']['tl_indices']['protected_legend'] = 'Access protection';

$GLOBALS['TL_LANG']['tl_indices']['types'] = ['Content types', 'The content types this document belongs to.'];
$GLOBALS['TL_LANG']['tl_indices']['title'] = ['Title', 'The title shown in the search results.'];
$GLOBALS['TL_LANG']['tl_indices']['description'] = ['Description', 'The description shown in the search results.'];
$GLOBALS['TL_LANG']['tl_indices']['url'] = ['URL', 'The address of the indexed page.'];
$GLOBALS['TL_LANG']['tl_indices']['domain'] = ['Domain', ''];
$GLOBALS['TL_LANG']['tl_indices']['images'] = ['Preview images', ''];
$GLOBALS['TL_LANG']['tl_indices']['document'] = ['Data', ''];
$GLOBALS['TL_LANG']['tl_indices']['last_indexed'] = ['Last indexed', ''];
$GLOBALS['TL_LANG']['tl_indices']['state'] = ['Status', ''];
$GLOBALS['TL_LANG']['tl_indices']['language'] = ['Language', ''];
$GLOBALS['TL_LANG']['tl_indices']['doc_type'] = ['Document type', ''];
$GLOBALS['TL_LANG']['tl_indices']['origin_url'] = ['Original URL', ''];
$GLOBALS['TL_LANG']['tl_indices']['pageId'] = ['Page', ''];
$GLOBALS['TL_LANG']['tl_indices']['protected'] = ['Protect document', 'Show the document in the search only to certain member groups.'];
$GLOBALS['TL_LANG']['tl_indices']['groups'] = ['Allowed member groups', 'Only members of these groups can find the document in the search.'];
$GLOBALS['TL_LANG']['tl_indices']['vector_files'] = ['Create vector file', ''];
$GLOBALS['TL_LANG']['tl_indices']['reindex'] = ['Re-index page', ''];
$GLOBALS['TL_LANG']['tl_indices']['settings'] = ['Search settings', 'Define how this document is indexed and shown in the search.'];

$GLOBALS['TL_LANG']['tl_indices']['indices_text'] = ['Body text', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_strong'] = ['Emphasised text', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h1'] = ['Heading H1', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h2'] = ['Heading H2', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h3'] = ['Heading H3', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h4'] = ['Heading H4', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h5'] = ['Heading H5', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h6'] = ['Heading H6', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_document'] = ['PDF text', ''];

$GLOBALS['TL_LANG']['tl_indices']['settings_options'] = [
    'preventIndexMetadata' => 'Do not overwrite title, description and image on the next indexing run',
    'preventIndex' => 'Do not re-index',
    'doNotShow' => 'Hide in the search'
];

$GLOBALS['TL_LANG']['tl_indices']['states'][States::ACTIVE] = 'Active';
$GLOBALS['TL_LANG']['tl_indices']['states'][States::DELETE] = 'Deleted';
