<?php

use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;

$GLOBALS['TL_LANG']['tl_indices']['types_legend'] = 'Types de contenu';
$GLOBALS['TL_LANG']['tl_indices']['meta_legend'] = 'Métadonnées';
$GLOBALS['TL_LANG']['tl_indices']['page_legend'] = 'Page';
$GLOBALS['TL_LANG']['tl_indices']['settings_legend'] = 'Paramètres';
$GLOBALS['TL_LANG']['tl_indices']['document_legend'] = 'Contenu indexé';
$GLOBALS['TL_LANG']['tl_indices']['protected_legend'] = 'Protection d’accès';

$GLOBALS['TL_LANG']['tl_indices']['types'] = ['Types de contenu', 'Les types de contenu auxquels ce document appartient.'];
$GLOBALS['TL_LANG']['tl_indices']['title'] = ['Titre', 'Le titre affiché dans les résultats de recherche.'];
$GLOBALS['TL_LANG']['tl_indices']['description'] = ['Description', 'La description affichée dans les résultats de recherche.'];
$GLOBALS['TL_LANG']['tl_indices']['url'] = ['URL', 'L’adresse de la page indexée.'];
$GLOBALS['TL_LANG']['tl_indices']['domain'] = ['Domaine', ''];
$GLOBALS['TL_LANG']['tl_indices']['images'] = ['Images d’aperçu', ''];
$GLOBALS['TL_LANG']['tl_indices']['document'] = ['Données', ''];
$GLOBALS['TL_LANG']['tl_indices']['last_indexed'] = ['Dernière indexation', ''];
$GLOBALS['TL_LANG']['tl_indices']['state'] = ['Statut', ''];
$GLOBALS['TL_LANG']['tl_indices']['language'] = ['Langue', ''];
$GLOBALS['TL_LANG']['tl_indices']['doc_type'] = ['Type de document', ''];
$GLOBALS['TL_LANG']['tl_indices']['origin_url'] = ['URL d’origine', ''];
$GLOBALS['TL_LANG']['tl_indices']['pageId'] = ['Page', ''];
$GLOBALS['TL_LANG']['tl_indices']['protected'] = ['Protéger le document', 'Afficher le document dans la recherche uniquement pour certains groupes de membres.'];
$GLOBALS['TL_LANG']['tl_indices']['groups'] = ['Groupes de membres autorisés', 'Seuls les membres de ces groupes trouvent le document dans la recherche.'];
$GLOBALS['TL_LANG']['tl_indices']['vector_files'] = ['Créer un fichier vectoriel', ''];
$GLOBALS['TL_LANG']['tl_indices']['reindex'] = ['Réindexer la page', ''];
$GLOBALS['TL_LANG']['tl_indices']['settings'] = ['Paramètres de recherche', 'Définissez comment ce document est indexé et affiché dans la recherche.'];

$GLOBALS['TL_LANG']['tl_indices']['indices_text'] = ['Texte courant', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_strong'] = ['Texte mis en évidence', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h1'] = ['Titre H1', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h2'] = ['Titre H2', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h3'] = ['Titre H3', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h4'] = ['Titre H4', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h5'] = ['Titre H5', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_h6'] = ['Titre H6', ''];
$GLOBALS['TL_LANG']['tl_indices']['indices_document'] = ['Texte PDF', ''];

$GLOBALS['TL_LANG']['tl_indices']['settings_options'] = [
    'preventIndexMetadata' => 'Ne pas écraser le titre, la description et l’image lors de la prochaine indexation',
    'preventIndex' => 'Ne pas réindexer',
    'doNotShow' => 'Masquer dans la recherche'
];

$GLOBALS['TL_LANG']['tl_indices']['states'][States::ACTIVE] = 'Actif';
$GLOBALS['TL_LANG']['tl_indices']['states'][States::DELETE] = 'Supprimé';
