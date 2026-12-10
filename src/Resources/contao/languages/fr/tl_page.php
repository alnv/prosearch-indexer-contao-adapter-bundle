<?php

// Legends
$GLOBALS['TL_LANG']['tl_page']['ps_search_legend'] = 'Paramètres ProSearch';

// Fields
$GLOBALS['TL_LANG']['tl_page']['psAnalyzer'] = ['Analyseur', 'Découpe les textes de cette racine en termes de recherche, p. ex. « french » (mots vides, racinisation), « standard » (mots sans ponctuation) ou « contao » (découpage aux espaces uniquement). S’applique à l’index et, en conséquence, aux requêtes de tous les modules. Prend effet après la reconstruction de l’index.'];
$GLOBALS['TL_LANG']['tl_page']['psAnalyzerRebuild'] = 'L’analyseur ne prend effet qu’après la reconstruction de l’index : vendor/bin/contao-console prosearch:index:rebuild --root=%s --force. D’ici là, la recherche utilise l’analyseur précédent.';
$GLOBALS['TL_LANG']['tl_page']['psSearchCategory'] = ['Catégorie', 'Catégories de cette page pour la recherche, séparées par des virgules (p. ex. « page,service »). Espaces, tirets, traits de soulignement et points sont supprimés.'];
