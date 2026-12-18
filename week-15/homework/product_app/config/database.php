<?php
/**
 * Application and database configuration.
 */
return [
    'env'             => getenv('APP_ENV') ?: 'production',
    'db_host'         => getenv('DB_HOST') ?: '127.0.0.1',
    'db_port'         => getenv('DB_PORT') ?: '3306',
    'db_name'         => getenv('DB_NAME') ?: 'ins3064_product_app',
    'db_user'         => getenv('DB_USER') ?: 'root',
    'db_pass'         => getenv('DB_PASS') ?: '',
    'charset'         => 'utf8mb4',
    'session_timeout' => 1800,
];
