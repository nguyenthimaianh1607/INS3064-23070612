<?php
require_once __DIR__ . '/config.php';
requireAuth();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !verifyCsrf()) {
    header('Location: uploads_form.php?msg=' . urlencode('Invalid request.'));
    exit;
}

$file = $_FILES['upload'] ?? null;
if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    header('Location: uploads_form.php?msg=' . urlencode('File upload failed.'));
    exit;
}

if ($file['size'] > 2 * 1024 * 1024) {
    header('Location: uploads_form.php?msg=' . urlencode('File exceeds the 2 MB limit.'));
    exit;
}

$finfo   = new finfo(FILEINFO_MIME_TYPE);
$mime    = $finfo->file($file['tmp_name']);
$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];
if (!isset($allowed[$mime])) {
    header('Location: uploads_form.php?msg=' . urlencode('Unsupported file type. Only JPG, PNG, and PDF are allowed.'));
    exit;
}

$storedName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
$destPath   = __DIR__ . '/secure_uploads/' . $storedName;

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    header('Location: uploads_form.php?msg=' . urlencode('Failed to store uploaded file.'));
    exit;
}

$stmt = getPdo()->prepare(
    'INSERT INTO uploaded_files (user_id, original_name, stored_name, mime_type, file_size) VALUES (:u, :o, :s, :m, :sz)'
);
$stmt->execute([
    ':u'  => (int) $_SESSION['user']['id'],
    ':o'  => basename((string) $file['name']),
    ':s'  => $storedName,
    ':m'  => $mime,
    ':sz' => (int) $file['size'],
]);

header('Location: uploads_form.php?msg=' . urlencode('File uploaded securely.'));
exit;
