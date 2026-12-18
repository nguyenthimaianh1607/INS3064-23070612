<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

$q = trim((string) ($_GET['q'] ?? ''));

function highlightMatch(string $text, string $query): string
{
    $safeText = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    if ($query === '') {
        return $safeText;
    }
    $safeQuery = htmlspecialchars($query, ENT_QUOTES, 'UTF-8');
    return preg_replace('/(' . preg_quote($safeQuery, '/') . ')/i', '<mark>$1</mark>', $safeText) ?? $safeText;
}

try {
    $pdo = getPdo();
    if ($q === '') {
        $rows = $pdo->query(
            'SELECT p.id, p.name, p.price, p.stock, COALESCE(c.name, "Uncategorized") AS category
             FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.name ASC'
        )->fetchAll();
    } else {
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
        $stmt = $pdo->prepare(
            'SELECT p.id, p.name, p.price, p.stock, COALESCE(c.name, "Uncategorized") AS category
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.name LIKE :q OR c.name LIKE :q
             ORDER BY p.name ASC'
        );
        $stmt->execute([':q' => '%' . $escaped . '%']);
        $rows = $stmt->fetchAll();
    }

    foreach ($rows as &$row) {
        $row['highlighted_name']     = highlightMatch((string) $row['name'], $q);
        $row['highlighted_category'] = highlightMatch((string) $row['category'], $q);
    }
    unset($row);

    echo json_encode(['ok' => true, 'query' => $q, 'products' => $rows]);
} catch (PDOException $ex) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Search unavailable. Import week-10/exercise/setup.sql first.']);
}
