<?php

use Alnv\ProSearchIndexerContaoAdapterBundle\Backend\EmbeddingsPage;
use Alnv\ProSearchIndexerContaoAdapterBundle\Backend\SearchStatsDashboardPage;
use Alnv\ProSearchIndexerContaoAdapterBundle\EventListener\DataContainer\FunctionListener;
use Alnv\ProSearchIndexerContaoAdapterBundle\Helpers\Backend;
use Alnv\ProSearchIndexerContaoAdapterBundle\Models\IndicesModel;
use Alnv\ProSearchIndexerContaoAdapterBundle\Modules\ElasticsearchModule;
use Alnv\ProSearchIndexerContaoAdapterBundle\Modules\ElasticsearchTypeAheadModule;
use Alnv\ProSearchIndexerContaoAdapterBundle\Backend\WalletPage;
use Alnv\ProSearchIndexerContaoAdapterBundle\Purge\PurgeElasticsearch;
use Contao\ArrayUtil;

$GLOBALS['TL_MODELS']['tl_indices'] = IndicesModel::class;

ArrayUtil::arrayInsert($GLOBALS['BE_MOD'], 3, [
    'prosearch-modules' => [
        'searchdashboard' => [
            'name' => 'searchdashboard',
            'callback' => SearchStatsDashboardPage::class
        ],
        'embeddings' => [
            'name' => 'embeddings',
            'callback' => EmbeddingsPage::class
        ],
        'searchcredentials' => [
            'name' => 'searchcredentials',
            'tables' => [
                'tl_search_credentials'
            ],
        ],
        'prosearchwallet' => [
            'name' => 'prosearchwallet',
            'callback' => WalletPage::class
        ],
        'categories' => [
            'name' => 'categories',
            'tables' => [
                'tl_ps_categories'
            ]
        ],
        'synonyms' => [
            'name' => 'synonyms',
            'tables' => [
                'tl_synonyms'
            ]
        ],
        'searchfunctions' => [
            'name' => 'searchfunctions',
            'testFunction' => [FunctionListener::class, 'test'],
            'tables' => [
                'tl_ps_function'
            ]
        ],
        'indices' => [
            'name' => 'indices',
            'reindexIndex' => [Backend::class, 'reIndexSite'],
            'tables' => [
                'tl_indices'
            ]
        ]
    ]
]);

$GLOBALS['TL_PERMISSIONS'][] = 'prosearch_embeddings';

$GLOBALS['TL_PURGE']['custom']['deleteElasticsearchIndex'] = [
    'callback' => [PurgeElasticsearch::class, 'deleteAllDatabases']
];

ArrayUtil::arrayInsert($GLOBALS['FE_MOD'], 3, [
    'prosearch-modules' => [
        'prosearch_type_ahead' => ElasticsearchTypeAheadModule::class,
        'prosearch' => ElasticsearchModule::class
    ]
]);