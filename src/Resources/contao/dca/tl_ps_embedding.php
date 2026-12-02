<?php

use Contao\DC_Table;

$GLOBALS['TL_DCA']['tl_ps_embedding'] = [
    'config' => [
        'dataContainer' => DC_Table::class,
        'closed' => true,
        'notEditable' => true,
        'notCopyable' => true,
        'notDeletable' => true,
        'backendSearchIgnore' => true,
        'sql' => [
            'keys' => [
                'id' => 'primary',
                'hash,model,dimensions' => 'unique',
                'last_used' => 'index'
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
        'hash' => [
            'sql' => "char(64) NOT NULL default ''"
        ],
        'model' => [
            'sql' => "varchar(64) NOT NULL default ''"
        ],
        'dimensions' => [
            'sql' => ['type' => 'smallint', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ],
        'vector' => [
            'sql' => "blob NULL"
        ],
        'token_count' => [
            'sql' => ['type' => 'integer', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ],
        'last_used' => [
            'sql' => ['type' => 'integer', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ]
    ]
];
