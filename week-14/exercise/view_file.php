<?php
require_once __DIR__ . '/config.php';
requireAuth();

$id = (int) ($_GET['id'] ?? 0);
$stmt = getPdo()->prepare('SELECT * FROM uploaded_files WHERE id = :id AND user_id = :uid LIMIT 1');
$stmt->execute([':id' => $id, ':uid' => (int) $_SESSION['user']['id']]);
$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    exit('File not found.');
}

$safePath = __DIR__ . '/secure_uploads/' . basename($record['stored_name']);
if (!is_file($safePath)) {
    http_response_code(404);
    exit('File missing on server.');
}

header('Content-Type: ' . $record['mime_type']);
header('Content-Disposition: inline; filename="' . str_replace('"', '', basename($record['original_name'])) . '"');
header('Content-Length: ' . filesize($safePath));
readfile($safePath);
exit;
