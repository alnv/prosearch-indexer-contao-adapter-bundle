<?php

use Alnv\ProSearchIndexerContaoAdapterBundle\EventListener\DataContainer\FunctionListener;
use Alnv\ProSearchIndexerContaoAdapterBundle\EventListener\DataContainer\ModuleAiListener;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Categories;
use Contao\CoreBundle\Util\LocaleUtil;
use Contao\Environment;

$GLOBALS['TL_DCA']['tl_module']['palettes']['__selector__'][] = 'psAutoCompletionType';
$GLOBALS['TL_DCA']['tl_module']['palettes']['__selector__'][] = 'psSemanticSearch';
$GLOBALS['TL_DCA']['tl_module']['palettes']['__selector__'][] = 'psSearchToggle';
$GLOBALS['TL_DCA']['tl_module']['palettes']['__selector__'][] = 'psShowImage';
$GLOBALS['TL_DCA']['tl_module']['config']['onsubmit_callback'][] = [ModuleAiListener::class, 'onSubmit'];

$GLOBALS['TL_DCA']['tl_module']['palettes']['prosearch_type_ahead'] = '{title_legend},name,headline,type;{search_legend},psLanguage,psDomains;psAutoCompletionType;minKeywordLength,perPage,fuzzy,psOpenDocumentInBrowser;{toggle_legend},psSearchToggle;{display_legend},psShowImage,psResultText,psSummaryLength,psShowDocType,psHideElements,psSearchCategories;{ai_legend},psSemanticSearch,psFunctions;{style_legend},psPreventCssLoading;{redirect_legend:hide},jumpTo;{template_legend:hide},customTpl,psResultsTemplate;{protected_legend:hide:hide},protected;{expert_legend:hide},guests,cssID,space';
$GLOBALS['TL_DCA']['tl_module']['palettes']['prosearch'] = '{title_legend},name,headline,type;{search_legend},psLanguage,psDomains;minKeywordLength,perPage,fuzzy,psOpenDocumentInBrowser;{toggle_legend},psSearchToggle;{display_legend},psShowImage,psResultText,psSummaryLength,psShowDocType,psHideElements,psSearchCategories;{ai_legend},psSemanticSearch,psFunctions;{style_legend},psPreventCssLoading;{redirect_legend:hide},jumpTo;{template_legend:hide},customTpl,psResultsTemplate;{protected_legend:hide:hide},protected;{expert_legend:hide},guests,cssID,space';

$GLOBALS['TL_DCA']['tl_module']['subpalettes']['psAutoCompletionType_simple'] = '';
$GLOBALS['TL_DCA']['tl_module']['subpalettes']['psAutoCompletionType_advanced'] = '';
$GLOBALS['TL_DCA']['tl_module']['subpalettes']['psSemanticSearch'] = 'psVectorWeight,psMinScore,psAiAnswer';
$GLOBALS['TL_DCA']['tl_module']['subpalettes']['psSearchToggle'] = 'psToggleStyle,psToggleLabel,psToggleCloseOutside';
$GLOBALS['TL_DCA']['tl_module']['subpalettes']['psShowImage'] = 'psImageSize';

$GLOBALS['TL_DCA']['tl_module']['fields']['psSearchCategories'] = [
    'inputType' => 'checkboxWizard',
    'eval' => [
        'chosen' => true,
        'multiple' => true,
        'tl_class' => 'w50'
    ],
    'options_callback' => function () {
        $options = [];
        $labels = (new Categories())->getTranslatedCategories();

        foreach ((new Categories())->getCategories() as $category) {
            $label = $labels[$category]['label'] ?? $category;
            $options[$category] = $label === $category ? $category : $label . ' (' . $category . ')';
        }

        return $options;
    },
    'sql' => 'blob NULL',
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psAutoCompletionType'] = [
    'inputType' => 'radio',
    'eval' => [
        'submitOnChange' => true,
        'tl_class' => 'clr'
    ],
    'default' => 'advanced',
    'reference' => &$GLOBALS['TL_LANG']['tl_module']['psReference'],
    'options' => ['simple', 'advanced'],
    'sql' => "varchar(32) NOT NULL default 'advanced'"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psResultsTemplate'] = [
    'inputType' => 'select',
    'eval' => [
        'chosen' => true,
        'tl_class' => 'w50'
    ],
    'options_callback' => function () {
        return $this->getTemplateGroup('elasticsearch_result');
    },
    'sql' => "varchar(64) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psPreventCssLoading'] = [
    'inputType' => 'checkbox',
    'eval' => [
        'tl_class' => 'clr'
    ],
    'sql' => "char(1) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psLanguage'] = [
    'inputType' => 'text',
    'eval' => [
        'maxlength' => 64,
        'nospace' => true,
        'decodeEntities' => true,
        'tl_class' => 'w50'
    ],
    'save_callback' => [
        static function ($value) {
            if (!$value) {
                return '';
            }
            if (!preg_match('/^[a-z]{2,}/i', $value)) {
                throw new RuntimeException($GLOBALS['TL_LANG']['ERR']['language']);
            }
            return LocaleUtil::canonicalize($value);
        }
    ],
    'sql' => "varchar(64) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psDomains'] = [
    'inputType' => 'text',
    'default' => Environment::get('host'),
    'eval' => [
        'decodeEntities' => true,
        'tl_class' => 'clr long'
    ],
    'sql' => "blob NULL"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psOpenDocumentInBrowser'] = [
    'inputType' => 'checkbox',
    'eval' => [
        'tl_class' => 'clr'
    ],
    'sql' => "char(1) NOT NULL default '1'"
];
// hybrid search (embeddings of bluebot AI Cloud, configured in "Zugangsdaten") and AI answer per module
$GLOBALS['TL_DCA']['tl_module']['fields']['psSemanticSearch'] = [
    'inputType' => 'checkbox',
    'eval' => [
        'submitOnChange' => true,
        'tl_class' => 'clr'
    ],
    'sql' => "char(1) NOT NULL default '1'"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psVectorWeight'] = [
    'inputType' => 'text',
    'eval' => [
        'maxlength' => 4,
        'placeholder' => '0.7',
        'tl_class' => 'w50 clr'
    ],
    'save_callback' => [[ModuleAiListener::class, 'saveWeight']],
    'sql' => "varchar(8) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psMinScore'] = [
    'inputType' => 'text',
    'eval' => [
        'maxlength' => 5,
        'tl_class' => 'w50'
    ],
    'save_callback' => [[ModuleAiListener::class, 'saveMinScore']],
    'sql' => "varchar(8) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psAiAnswer'] = [
    'inputType' => 'checkbox',
    'eval' => [
        'tl_class' => 'clr'
    ],
    'sql' => "char(1) NOT NULL default ''"
];

// search button: the search bar opens on click (inline or as overlay)
$GLOBALS['TL_DCA']['tl_module']['fields']['psSearchToggle'] = [
    'inputType' => 'checkbox',
    'eval' => ['submitOnChange' => true, 'tl_class' => 'clr'],
    'sql' => "char(1) NOT NULL default ''",
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psToggleStyle'] = [
    'inputType' => 'radio',
    'options' => ['inline', 'overlay'],
    'reference' => &$GLOBALS['TL_LANG']['tl_module']['psToggleStyleOptions'],
    'eval' => ['tl_class' => 'w50 clr'],
    'sql' => "varchar(16) NOT NULL default 'inline'",
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psToggleLabel'] = [
    'inputType' => 'text',
    'eval' => ['maxlength' => 64, 'tl_class' => 'w50'],
    'sql' => "varchar(64) NOT NULL default ''",
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psToggleCloseOutside'] = [
    'inputType' => 'checkbox',
    'eval' => ['tl_class' => 'w50 clr'],
    'sql' => "char(1) NOT NULL default '1'",
];

// display of the results (Search\DisplayOptions). The SQL defaults reproduce the output of older versions.
$GLOBALS['TL_DCA']['tl_module']['fields']['psShowImage'] = [
    'inputType' => 'checkbox',
    'eval' => ['submitOnChange' => true, 'tl_class' => 'clr'],
    'sql' => "char(1) NOT NULL default '1'",
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psImageSize'] = [
    'inputType' => 'imageSize',
    'reference' => &$GLOBALS['TL_LANG']['MSC'],
    'options_callback' => static fn(): array => \Contao\System::getContainer()->get('contao.image.sizes')->getAllOptions(),
    'eval' => ['rgxp' => 'natural', 'includeBlankOption' => true, 'nospace' => true, 'helpwizard' => true, 'tl_class' => 'w50 clr'],
    'sql' => "varchar(255) NOT NULL default ''",
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psResultText'] = [
    'inputType' => 'radio',
    'options' => ['summary', 'description', 'both', 'none'],
    'reference' => &$GLOBALS['TL_LANG']['tl_module']['psResultTextOptions'],
    // new modules: only the excerpt (no duplicate text); existing modules keep "both" (SQL default)
    'default' => 'summary',
    'eval' => ['tl_class' => 'w50 clr'],
    'sql' => "varchar(16) NOT NULL default 'both'",
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psSummaryLength'] = [
    'inputType' => 'text',
    'eval' => ['rgxp' => 'natural', 'minval' => 20, 'maxval' => 2000, 'maxlength' => 4, 'tl_class' => 'w50'],
    'sql' => "smallint(5) unsigned NOT NULL default 250",
];

$GLOBALS['TL_DCA']['tl_module']['fields']['psShowDocType'] = [
    'inputType' => 'checkbox',
    'eval' => ['tl_class' => 'w50 clr'],
    'sql' => "char(1) NOT NULL default ''",
];

// a "hide" list: empty (also for existing modules) = everything is shown, as before
$GLOBALS['TL_DCA']['tl_module']['fields']['psHideElements'] = [
    'inputType' => 'checkbox',
    'options' => \Alnv\ProSearchIndexerContaoAdapterBundle\Search\DisplayOptions::HIDEABLE,
    'reference' => &$GLOBALS['TL_LANG']['tl_module']['psHideElementsOptions'],
    'eval' => ['multiple' => true, 'tl_class' => 'clr'],
    'sql' => 'blob NULL',
];

// data sources (function calling): the AI decides per search query whether one of them is called
$GLOBALS['TL_DCA']['tl_module']['fields']['psFunctions'] = [
    'inputType' => 'checkbox',
    'options_callback' => [FunctionListener::class, 'moduleOptions'],
    'eval' => [
        'multiple' => true,
        'tl_class' => 'clr'
    ],
    'sql' => 'blob NULL'
];
