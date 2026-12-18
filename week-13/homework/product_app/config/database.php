<?php
declare(strict_types=1);

return [
    'host' => getenv('INS3064_DB_HOST') ?: '127.0.0.1',
    'port' => getenv('INS3064_DB_PORT') ?: '3306',
    'name' => getenv('INS3064_DB_NAME') ?: 'ins3064_product_app',
    'username' => getenv('INS3064_DB_USER') ?: 'root',
    'password' => getenv('INS3064_DB_PASSWORD') ?: '',
];
