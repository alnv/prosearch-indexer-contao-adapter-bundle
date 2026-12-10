<?php

use Contao\DC_Table;

// data source requests of the front end search (function calling); arguments only as hash
$GLOBALS['TL_DCA']['tl_search_function_log'] = [
    'config' => [
        'dataContainer' => DC_Table::class,
        'closed' => true,
        'notEditable' => true,
        'notCopyable' => true,
        'backendSearchIgnore' => true,
        'sql' => [
            'keys' => [
                'id' => 'primary',
                'tstamp,state' => 'index',
                'function,tstamp' => 'index'
            ]
        ]
    ],
    'fields' => [
        'id' => [
            'sql' => ['type' => 'integer', 'autoincrement' => true, 'notnull' => true, 'unsigned' => true]
        ],
        'tstamp' => [
            'sql' => ['type' => 'integer', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ],
        'module' => [
            'sql' => ['type' => 'integer', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ],
        'root' => [
            'sql' => ['type' => 'integer', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ],
        'keyword' => [
            'sql' => "varchar(255) NOT NULL default ''"
        ],
        // empty when the model chose no data source
        'function' => [
            'sql' => "varchar(64) NOT NULL default ''"
        ],
        // called (with results), empty, no_function, invalid_arguments, error, credit, rate_limit
        'state' => [
            'sql' => "varchar(24) NOT NULL default ''"
        ],
        'args_hash' => [
            'sql' => "char(64) NOT NULL default ''"
        ],
        'items' => [
            'sql' => ['type' => 'smallint', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ],
        'cached' => [
            'sql' => "char(1) NOT NULL default ''"
        ],
        'duration' => [
            'sql' => ['type' => 'integer', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ],
        'clicks' => [
            'sql' => ['type' => 'smallint', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ]
    ]
];
