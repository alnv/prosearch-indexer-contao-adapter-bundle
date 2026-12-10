<?php

use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\States;

// Legends
$GLOBALS['TL_LANG']['tl_indices']['settings_legend'] = 'Paramètres';
$GLOBALS['TL_LANG']['tl_indices']['types_legend'] = 'Catégories';
$GLOBALS['TL_LANG']['tl_indices']['page_legend'] = 'Page';
$GLOBALS['TL_LANG']['tl_indices']['meta_legend'] = 'Métadonnées';
$GLOBALS['TL_LANG']['tl_indices']['document_legend'] = 'Contenu indexé';
$GLOBALS['TL_LANG']['tl_indices']['protected_legend'] = 'Protection d’accès';

// Fields
$GLOBALS['TL_LANG']['tl_indices']['id'] = ['ID', 'Identifiant unique de l’enregistrement ; c’est aussi l’ID du document dans l’index.'];
$GLOBALS['TL_LANG']['tl_indices']['tstamp'] = ['Date de modification', 'Date et heure de la dernière modification.'];
$GLOBALS['TL_LANG']['tl_indices']['settings'] = ['Paramètres de recherche', 'Définit le traitement du document lors de la prochaine indexation.'];
$GLOBALS['TL_LANG']['tl_indices']['state'] = ['État', '« Actif » : le document est trouvable. « Supprimé » : il sera retiré de l’index au prochain transfert.'];
$GLOBALS['TL_LANG']['tl_indices']['types'] = ['Catégories', 'Catégories du document. La recherche filtre et regroupe selon elles.'];
$GLOBALS['TL_LANG']['tl_indices']['domain'] = ['Domaine', 'Domaine sous lequel le document est accessible. Il détermine la clé de licence.'];
$GLOBALS['TL_LANG']['tl_indices']['url'] = ['URL', 'Adresse du document. Chaque URL n’existe qu’une fois.'];
$GLOBALS['TL_LANG']['tl_indices']['url_hash'] = ['Hash de l’URL', 'SHA-1 de l’URL (clé unique, définie automatiquement).'];
$GLOBALS['TL_LANG']['tl_indices']['origin_url'] = ['URL d’origine', 'Adresse à laquelle le document a été trouvé, p. ex. avant une redirection.'];
$GLOBALS['TL_LANG']['tl_indices']['language'] = ['Langue', 'Langue du document (p. ex. « fr »). La recherche ne renvoie que les documents dans la langue du module ou de la page.'];
$GLOBALS['TL_LANG']['tl_indices']['pageId'] = ['Page', 'Page Contao sur laquelle le document a été indexé.'];
$GLOBALS['TL_LANG']['tl_indices']['rootId'] = ['Racine du site', 'ID de la racine du site. Elle détermine l’index du document.'];
$GLOBALS['TL_LANG']['tl_indices']['doc_type'] = ['Type de document', '« page » pour les pages, « file » ou le type de fichier pour les documents comme les PDF.'];
$GLOBALS['TL_LANG']['tl_indices']['title'] = ['Titre', 'Titre du résultat. Modifiable uniquement avec « Ne pas mettre à jour titre, description et image » ou « Empêcher la réindexation ».'];
$GLOBALS['TL_LANG']['tl_indices']['description'] = ['Description', 'Accroche du résultat. Modifiable uniquement avec « Ne pas mettre à jour titre, description et image » ou « Empêcher la réindexation ».'];
$GLOBALS['TL_LANG']['tl_indices']['images'] = ['Images d’aperçu', 'Images affichées dans le résultat.'];
$GLOBALS['TL_LANG']['tl_indices']['text'] = ['Texte', 'Texte intégral du document.'];
$GLOBALS['TL_LANG']['tl_indices']['strong'] = ['Termes mis en avant', 'Termes en gras (<strong>/<b>). Ils ont plus de poids dans la recherche.'];
$GLOBALS['TL_LANG']['tl_indices']['headings'] = ['Titres', 'Titres h1–h6 du document. Ils ont plus de poids dans la recherche.'];
$GLOBALS['TL_LANG']['tl_indices']['protected'] = ['Protéger le document', 'N’afficher le document qu’aux membres connectés des groupes sélectionnés.'];
$GLOBALS['TL_LANG']['tl_indices']['groups'] = ['Groupes de membres', 'Seuls les membres de ces groupes trouvent le document.'];
$GLOBALS['TL_LANG']['tl_indices']['last_indexed'] = ['Dernière indexation', 'Date et heure de la dernière indexation du document.'];
$GLOBALS['TL_LANG']['tl_indices']['checksum'] = ['Somme de contrôle', 'Somme de contrôle des métadonnées et du contenu. Si elle ne change pas, le document n’est pas retransféré.'];
$GLOBALS['TL_LANG']['tl_indices']['content_hash'] = ['Hash du contenu', 'SHA-256 du texte. S’il change, les passages de texte sont recalculés.'];
$GLOBALS['TL_LANG']['tl_indices']['source_hash'] = ['Hash de la source', 'Hash du fichier source (p. ex. PDF). Si le fichier est inchangé, il n’est pas relu.'];
$GLOBALS['TL_LANG']['tl_indices']['chunk_count'] = ['Passages de texte', 'Nombre de passages pour la recherche sémantique et la réponse de l’IA.'];
$GLOBALS['TL_LANG']['tl_indices']['embedding_status'] = ['Vecteurs', 'Vecteurs des passages : transférés ou en attente (p. ex. sans crédit ; rattrapé automatiquement).'];
$GLOBALS['TL_LANG']['tl_indices']['revision'] = ['Révision', 'Augmente à chaque modification du contenu.'];
$GLOBALS['TL_LANG']['tl_indices']['synced_revision'] = ['Révision transférée', 'Dernière révision transférée dans l’index.'];
$GLOBALS['TL_LANG']['tl_indices']['sync_status'] = ['Index de recherche', 'État dans l’index : ✓ = transféré, « en attente » = transféré au prochain passage (en général en moins d’une minute), « échec » = voir « Dernière erreur de transfert ».'];
$GLOBALS['TL_LANG']['tl_indices']['sync_attempts'] = ['Tentatives de transfert', 'Tentatives échouées depuis le dernier transfert réussi.'];
$GLOBALS['TL_LANG']['tl_indices']['sync_error'] = ['Dernière erreur de transfert', 'Message d’erreur de la dernière tentative échouée.'];
$GLOBALS['TL_LANG']['tl_indices']['sync_next_at'] = ['Prochaine tentative', 'Moment le plus tôt du prochain transfert.'];
$GLOBALS['TL_LANG']['tl_indices']['sync_claim'] = ['Jeton de transfert', 'Identifiant du passage qui transfère actuellement l’enregistrement.'];
$GLOBALS['TL_LANG']['tl_indices']['sync_claimed_until'] = ['Réservé jusqu’au', 'Jusque-là, l’enregistrement est réservé au transfert en cours.'];
$GLOBALS['TL_LANG']['tl_indices']['synced_index'] = ['Index', 'Nom de l’index dans lequel le document a été transféré en dernier.'];

// Virtual fields (indexed content, see IndicesListener)
$GLOBALS['TL_LANG']['tl_indices']['indices_text'] = ['Texte', 'Texte intégral (page ou PDF). Modifiable uniquement avec « Empêcher la réindexation ».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_strong'] = ['Termes mis en avant', 'Termes en gras. Modifiables uniquement avec « Empêcher la réindexation ».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h1'] = ['Titres H1', 'Modifiable uniquement avec « Empêcher la réindexation ».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h2'] = ['Titres H2', 'Modifiable uniquement avec « Empêcher la réindexation ».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h3'] = ['Titres H3', 'Modifiable uniquement avec « Empêcher la réindexation ».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h4'] = ['Titres H4', 'Modifiable uniquement avec « Empêcher la réindexation ».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h5'] = ['Titres H5', 'Modifiable uniquement avec « Empêcher la réindexation ».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_h6'] = ['Titres H6', 'Modifiable uniquement avec « Empêcher la réindexation ».'];
$GLOBALS['TL_LANG']['tl_indices']['indices_document'] = ['Texte du PDF', 'Texte du document PDF.'];

// Operations
$GLOBALS['TL_LANG']['tl_indices']['edit'] = ['Modifier', 'Modifier l’enregistrement ID %s'];
$GLOBALS['TL_LANG']['tl_indices']['delete'] = ['Supprimer', 'Supprimer l’enregistrement ID %s'];
$GLOBALS['TL_LANG']['tl_indices']['show'] = ['Détails', 'Afficher les détails de l’enregistrement ID %s'];
$GLOBALS['TL_LANG']['tl_indices']['reindex'] = ['Réindexer', 'Réindexer l’enregistrement ID %s'];

// References
$GLOBALS['TL_LANG']['tl_indices']['settings_options'] = [
    'preventIndexMetadata' => 'Ne pas mettre à jour titre, description et image',
    'preventIndex' => 'Empêcher la réindexation (contenu géré manuellement)',
    'doNotShow' => 'Masquer dans la recherche',
];
$GLOBALS['TL_LANG']['tl_indices']['states'][States::ACTIVE] = 'Actif';
$GLOBALS['TL_LANG']['tl_indices']['states'][States::DELETE] = 'Supprimé';
$GLOBALS['TL_LANG']['tl_indices']['sync_states'] = [
    'pending' => 'en attente',
    'done' => 'transféré',
    'failed' => 'échec',
];
$GLOBALS['TL_LANG']['tl_indices']['embedding_states'] = [
    '' => '–',
    'done' => 'Vecteurs transférés',
    'pending' => 'Vecteurs en attente',
];
