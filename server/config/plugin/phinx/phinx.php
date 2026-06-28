<?php

return
    [
        'paths' => [
            'migrations' => 'db/migrations',
            'seeds' => 'db/seeds'
        ],
        'environments' => [
            'default_migration_table' => 'migrations',
            'default_environment' => 'development',
            'production' => [
                'adapter' => 'mysql',
                'host' => '127.0.0.1',
                'name' => 'saas_template',
                'user' => 'root',
                'pass' => '123456',
                'port' => '3306',
                'charset' => 'utf8mb4',
            ],
            'development' => [
                'adapter' => 'mysql',
                'host' => '127.0.0.1',
                'name' => 'saas_template',
                'user' => 'root',
                'pass' => '123456',
                'port' => '3306',
                'charset' => 'utf8mb4',
            ],
            'testing' => [
                'adapter' => 'mysql',
                'host' => '127.0.0.1',
                'name' => 'saas_template_test',
                'user' => 'root',
                'pass' => '123456',
                'port' => '3306',
                'charset' => 'utf8mb4',
            ]
        ],
        'version_order' => 'creation'
    ];
