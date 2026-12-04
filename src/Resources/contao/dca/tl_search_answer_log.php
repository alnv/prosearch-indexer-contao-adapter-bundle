<?php

use Contao\DC_Table;

// AI answers of the front end search (one row per requested answer) incl. thumbs up/down of the visitors
$GLOBALS['TL_DCA']['tl_search_answer_log'] = [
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
                'rating,tstamp' => 'index'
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
        'language' => [
            'sql' => "varchar(16) NOT NULL default ''"
        ],
        // answered, no_answer, no_sources, query, credit, rate_limit, auth, unavailable
        'state' => [
            'sql' => "varchar(16) NOT NULL default ''"
        ],
        'cached' => [
            'sql' => "char(1) NOT NULL default ''"
        ],
        'sources' => [
            'sql' => ['type' => 'smallint', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ],
        'citations' => [
            'sql' => "varchar(255) NOT NULL default ''"
        ],
        'prompt_tokens' => [
            'sql' => ['type' => 'integer', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ],
        'completion_tokens' => [
            'sql' => ['type' => 'integer', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ],
        'model' => [
            'sql' => "varchar(64) NOT NULL default ''"
        ],
        'duration' => [
            'sql' => ['type' => 'integer', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ],
        // 1 = thumbs up, -1 = thumbs down, 0 = not rated
        'rating' => [
            'sql' => ['type' => 'smallint', 'notnull' => true, 'default' => 0]
        ],
        'rated_at' => [
            'sql' => ['type' => 'integer', 'notnull' => true, 'unsigned' => true, 'default' => 0]
        ]
    ]
];
