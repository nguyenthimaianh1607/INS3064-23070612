<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

try {
    $rows = getPdo()->query(
        'SELECT p.id, p.name, p.price, p.stock, COALESCE(c.name, "Uncategorized") AS category
         FROM products p
         LEFT JOIN categories c ON p.category_id = c.id
         ORDER BY p.name ASC'
    )->fetchAll();
    echo json_encode(['ok' => true, 'products' => $rows]);
} catch (PDOException $ex) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Database connection failed. Import week-10/exercise/setup.sql first.']);
}
