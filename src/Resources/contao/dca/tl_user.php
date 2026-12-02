<?php

use Contao\CoreBundle\DataContainer\PaletteManipulator;

$GLOBALS['TL_DCA']['tl_user']['fields']['prosearch_embeddings'] = [
    'inputType' => 'checkbox',
    'options' => ['buy', 'manage'],
    'reference' => &$GLOBALS['TL_LANG']['tl_user']['prosearch_embeddings_options'],
    'eval' => ['multiple' => true, 'tl_class' => 'clr'],
    'sql' => 'blob NULL'
];

$manipulator = PaletteManipulator::create()
    ->addLegend('prosearch_legend', 'modules_legend', PaletteManipulator::POSITION_AFTER, true)
    ->addField('prosearch_embeddings', 'prosearch_legend', PaletteManipulator::POSITION_APPEND);

foreach (['extend', 'custom'] as $palette) {
    if (isset($GLOBALS['TL_DCA']['tl_user']['palettes'][$palette])) {
        $manipulator->applyToPalette($palette, 'tl_user');
    }
}
