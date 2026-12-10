<?php

use Alnv\ProSearchIndexerContaoAdapterBundle\EventListener\DataContainer\FunctionListener;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\HttpFunction;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\HttpFunctionRepository;
use Contao\DC_Table;

// data sources of the search (function calling): external JSON APIs, chosen by the AI per search query
$GLOBALS['TL_DCA']['tl_ps_function'] = [
    'config' => [
        'dataContainer' => DC_Table::class,
        'enableVersioning' => true,
        'backendSearchIgnore' => true,
        'sql' => [
            'keys' => [
                'id' => 'primary',
                'name' => 'unique'
            ]
        ]
    ],
    'list' => [
        'sorting' => [
            'mode' => 1,
            'flag' => 1,
            'fields' => ['title'],
            'panelLayout' => 'filter;search,limit'
        ],
        'label' => [
            'fields' => ['title', 'name', 'method', 'url'],
            'showColumns' => true
        ],
        'operations' => [
            'edit' => [
                'href' => 'act=edit',
                'icon' => 'edit.svg'
            ],
            'copy' => [
                'href' => 'act=copy',
                'icon' => 'copy.svg'
            ],
            'test' => [
                'href' => 'key=testFunction',
                'icon' => 'tablewizard.svg'
            ],
            'toggle' => [
                'href' => 'act=toggle&amp;field=published',
                'icon' => 'visible.svg'
            ],
            'delete' => [
                'href' => 'act=delete',
                'icon' => 'delete.svg',
                'attributes' => 'data-action="contao--scroll-offset#store" onclick="if(!confirm(\'' . ($GLOBALS['TL_LANG']['MSC']['deleteConfirm'] ?? '') . '\'))return false"'
            ],
            'show' => [
                'href' => 'act=show',
                'icon' => 'show.svg'
            ]
        ]
    ],
    'palettes' => [
        '__selector__' => ['authType'],
        'default' => '{title_legend},title,name,heading,published;{ai_legend},description,parameters;{request_legend},method,url,headers,authType;{mapping_legend},itemsPath,titlePath,urlPath,textPath,imagePath,datePath,urlBase;{limit_legend},maxItems,timeout,cacheTtl;{test_legend},testQuery,testArguments'
    ],
    'subpalettes' => [
        'authType_header' => 'authName,authSecret',
        'authType_bearer' => 'authSecret',
        'authType_query' => 'authName,authSecret'
    ],
    'fields' => [
        'id' => [
            'sql' => ['type' => 'integer', 'autoincrement' => true, 'notnull' => true, 'unsigned' => true]
        ],
        'tstamp' => [
            'sql' => ['type' => 'integer', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ],
        'title' => [
            'inputType' => 'text',
            'search' => true,
            'eval' => ['mandatory' => true, 'maxlength' => 128, 'tl_class' => 'w50'],
            'sql' => "varchar(128) NOT NULL default ''"
        ],
        'name' => [
            'inputType' => 'text',
            'search' => true,
            'eval' => ['mandatory' => true, 'maxlength' => 64, 'nospace' => true, 'doNotCopy' => true, 'tl_class' => 'w50'],
            'save_callback' => [[FunctionListener::class, 'saveName']],
            'sql' => "varchar(64) NOT NULL default ''"
        ],
        'heading' => [
            'inputType' => 'text',
            'eval' => ['maxlength' => 128, 'tl_class' => 'w50'],
            'sql' => "varchar(128) NOT NULL default ''"
        ],
        'published' => [
            'inputType' => 'checkbox',
            'toggle' => true,
            'filter' => true,
            'eval' => ['doNotCopy' => true, 'tl_class' => 'w50 m12'],
            'sql' => "char(1) NOT NULL default ''"
        ],
        'description' => [
            'inputType' => 'textarea',
            'eval' => ['mandatory' => true, 'maxlength' => 1000, 'rows' => 4, 'decodeEntities' => true, 'tl_class' => 'clr'],
            'sql' => 'text NULL'
        ],
        'parameters' => [
            'inputType' => 'multiColumnWizard',
            'eval' => [
                'tl_class' => 'clr',
                'decodeEntities' => true,
                'columnFields' => [
                    'name' => [
                        'label' => &$GLOBALS['TL_LANG']['tl_ps_function']['parameterName'],
                        'inputType' => 'text',
                        'eval' => ['style' => 'width:140px', 'nospace' => true]
                    ],
                    'type' => [
                        'label' => &$GLOBALS['TL_LANG']['tl_ps_function']['parameterType'],
                        'inputType' => 'select',
                        'options' => HttpFunctionRepository::PARAMETER_TYPES,
                        'reference' => &$GLOBALS['TL_LANG']['tl_ps_function']['parameterTypes'],
                        'eval' => ['style' => 'width:120px']
                    ],
                    'description' => [
                        'label' => &$GLOBALS['TL_LANG']['tl_ps_function']['parameterDescription'],
                        'inputType' => 'text',
                        'eval' => ['style' => 'width:260px']
                    ],
                    'options' => [
                        'label' => &$GLOBALS['TL_LANG']['tl_ps_function']['parameterOptions'],
                        'inputType' => 'text',
                        'eval' => ['style' => 'width:160px']
                    ],
                    'required' => [
                        'label' => &$GLOBALS['TL_LANG']['tl_ps_function']['parameterRequired'],
                        'inputType' => 'checkbox',
                        'eval' => ['style' => 'width:40px']
                    ]
                ]
            ],
            'save_callback' => [[FunctionListener::class, 'saveParameters']],
            'sql' => 'blob NULL'
        ],
        'method' => [
            'inputType' => 'select',
            'options' => HttpFunction::METHODS,
            'eval' => ['tl_class' => 'w50'],
            'sql' => "varchar(8) NOT NULL default 'GET'"
        ],
        'url' => [
            'inputType' => 'text',
            'eval' => ['mandatory' => true, 'maxlength' => 1024, 'decodeEntities' => true, 'tl_class' => 'clr long'],
            'save_callback' => [[FunctionListener::class, 'saveUrl']],
            'sql' => 'text NULL'
        ],
        'headers' => [
            'inputType' => 'multiColumnWizard',
            'eval' => [
                'tl_class' => 'clr',
                'decodeEntities' => true,
                'columnFields' => [
                    'name' => [
                        'label' => &$GLOBALS['TL_LANG']['tl_ps_function']['headerName'],
                        'inputType' => 'text',
                        'eval' => ['style' => 'width:200px', 'nospace' => true]
                    ],
                    'value' => [
                        'label' => &$GLOBALS['TL_LANG']['tl_ps_function']['headerValue'],
                        'inputType' => 'text',
                        'eval' => ['style' => 'width:360px']
                    ]
                ]
            ],
            'sql' => 'blob NULL'
        ],
        'authType' => [
            'inputType' => 'select',
            'options' => HttpFunction::AUTH_TYPES,
            'reference' => &$GLOBALS['TL_LANG']['tl_ps_function']['authTypes'],
            'eval' => ['submitOnChange' => true, 'tl_class' => 'w50 clr'],
            'sql' => "varchar(16) NOT NULL default 'none'"
        ],
        'authName' => [
            'inputType' => 'text',
            'eval' => ['maxlength' => 64, 'nospace' => true, 'tl_class' => 'w50 clr'],
            'sql' => "varchar(64) NOT NULL default ''"
        ],
        // stored encrypted (SecretBox), never sent to the browser
        'authSecret' => [
            'inputType' => 'text',
            'eval' => ['maxlength' => 1024, 'hideInput' => true, 'autocomplete' => 'off', 'doNotCopy' => true, 'doNotShow' => true, 'decodeEntities' => true, 'tl_class' => 'w50'],
            'load_callback' => [[FunctionListener::class, 'loadSecret']],
            'save_callback' => [[FunctionListener::class, 'saveSecret']],
            'sql' => 'text NULL'
        ],
        'itemsPath' => [
            'inputType' => 'text',
            'eval' => ['maxlength' => 255, 'nospace' => true, 'tl_class' => 'w50'],
            'sql' => "varchar(255) NOT NULL default ''"
        ],
        'titlePath' => [
            'inputType' => 'text',
            'eval' => ['maxlength' => 255, 'nospace' => true, 'placeholder' => 'title', 'tl_class' => 'w50'],
            'sql' => "varchar(255) NOT NULL default ''"
        ],
        'urlPath' => [
            'inputType' => 'text',
            'eval' => ['maxlength' => 255, 'nospace' => true, 'placeholder' => 'url', 'tl_class' => 'w50'],
            'sql' => "varchar(255) NOT NULL default ''"
        ],
        'textPath' => [
            'inputType' => 'text',
            'eval' => ['maxlength' => 255, 'nospace' => true, 'tl_class' => 'w50'],
            'sql' => "varchar(255) NOT NULL default ''"
        ],
        'imagePath' => [
            'inputType' => 'text',
            'eval' => ['maxlength' => 255, 'nospace' => true, 'tl_class' => 'w50'],
            'sql' => "varchar(255) NOT NULL default ''"
        ],
        'datePath' => [
            'inputType' => 'text',
            'eval' => ['maxlength' => 255, 'nospace' => true, 'tl_class' => 'w50'],
            'sql' => "varchar(255) NOT NULL default ''"
        ],
        'urlBase' => [
            'inputType' => 'text',
            'eval' => ['maxlength' => 255, 'rgxp' => 'url', 'decodeEntities' => true, 'tl_class' => 'w50'],
            'sql' => "varchar(255) NOT NULL default ''"
        ],
        'maxItems' => [
            'inputType' => 'text',
            'eval' => ['rgxp' => 'natural', 'maxlength' => 3, 'placeholder' => '10', 'tl_class' => 'w50'],
            'sql' => ['type' => 'smallint', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ],
        'timeout' => [
            'inputType' => 'text',
            'eval' => ['rgxp' => 'digit', 'maxlength' => 5, 'placeholder' => '3', 'tl_class' => 'w50'],
            'sql' => "varchar(8) NOT NULL default ''"
        ],
        'cacheTtl' => [
            'inputType' => 'text',
            'default' => 3600,
            'eval' => ['rgxp' => 'natural', 'maxlength' => 7, 'tl_class' => 'w50'],
            'sql' => ['type' => 'integer', 'notnull' => true, 'unsigned' => true, 'default' => 3600]
        ],
        'testQuery' => [
            'inputType' => 'text',
            'eval' => ['maxlength' => 200, 'decodeEntities' => true, 'tl_class' => 'w50'],
            'sql' => "varchar(255) NOT NULL default ''"
        ],
        'testArguments' => [
            'inputType' => 'textarea',
            'eval' => ['rows' => 3, 'decodeEntities' => true, 'preserveTags' => true, 'tl_class' => 'clr'],
            'save_callback' => [[FunctionListener::class, 'saveTestArguments']],
            'sql' => 'text NULL'
        ]
    ]
];
