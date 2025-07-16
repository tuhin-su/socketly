<?php
require_once __DIR__ . '/env.php';
return [
    'mysql' => [
        'driver'    => 'mysql',
        'host'      => getenv('DB_HOST', 'localhost'),
        'port'      => getenv('DB_PORT', '3306'),
        'database'  => getenv('DB_NAME', 'main'),
        'username'  => getenv('DB_USER', 'root'),
        'password'  => getenv('DB_PASSWORD', ''),
        'charset'   => 'utf8',
        'collation' => 'utf8_unicode_ci',
        'prefix'    => '',
    ],

    'sqlite' => [
        'driver'   => 'sqlite',
        'database' => __DIR__ . '/../storage/db.sqlite',
        'prefix'   => '',
    ]
];
