<?php

use Contao\CoreBundle\DataContainer\PaletteManipulator;

$GLOBALS['TL_DCA']['tl_user_group']['fields']['prosearch_embeddings'] = [
    'inputType' => 'checkbox',
    'options' => ['buy', 'manage'],
    'reference' => &$GLOBALS['TL_LANG']['tl_user_group']['prosearch_embeddings_options'],
    'eval' => ['multiple' => true, 'tl_class' => 'clr'],
    'sql' => 'blob NULL'
];

$manipulator = PaletteManipulator::create()
    ->addLegend('prosearch_legend', 'modules_legend', PaletteManipulator::POSITION_AFTER, true)
    ->addField('prosearch_embeddings', 'prosearch_legend', PaletteManipulator::POSITION_APPEND);

$manipulator->applyToPalette('default', 'tl_user_group');
