<?php

declare(strict_types=1);

use PhpDb\Adapter\AdapterInterface;
use PhpDb\Sqlite\Pdo\Driver as SQLiteDriver;

return [
    AdapterInterface::class => [
        'driver'     => SQLiteDriver::class,
        'connection' => [
            'dsn'            => __DIR__ . '/../../data/database/database.sqlite3',
            'charset'        => 'utf8',
            'driver_options' => [],
        ],
        'adapters'   => [
            'Db\TestingAdapter' => [
                'driver'     => SQLiteDriver::class,
                'connection' => [
                    'dsn'            => __DIR__ . '/../../tests/Support/Data/database.sqlite3',
                    'charset'        => 'utf8',
                    'driver_options' => [],
                ],
            ],
        ],
    ],
];
