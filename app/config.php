<?php

declare(strict_types=1);

return [
    'db' => [
        'host' => getenv('DB_HOST') ?: 'database',
        'name' => getenv('DB_NAME') ?: 'abelohost',
        'user' => getenv('DB_USER') ?: 'user',
        'password' => getenv('DB_PASSWORD') ?: 'password',
        'charset' => 'utf8mb4',
    ],
    'smarty' => [
        'template_dir' => __DIR__ . '/Views',
        'compile_dir' => sys_get_temp_dir() . '/abelohost/smarty/compile',
        'cache_dir' => sys_get_temp_dir() . '/abelohost/smarty/cache',
    ],
];
