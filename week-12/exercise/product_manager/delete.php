<?php
require_once __DIR__ . '/config.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo = getPdo();
            $stmt = $pdo->prepare('SELECT image FROM products WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();
            if ($row && !empty($row['image'])) {
                $path = __DIR__ . '/uploads/' . basename($row['image']);
                if (is_file($path)) {
                    @unlink($path);
                }
            }
            $del = $pdo->prepare('DELETE FROM products WHERE id = :id');
            $del->execute([':id' => $id]);
            setFlash('success', 'Product deleted successfully.');
        }
    }
}
header('Location: index.php');
exit;
