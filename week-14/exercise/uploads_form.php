<?php
require_once __DIR__ . '/config.php';
requireAuth();

$stmt = getPdo()->prepare('SELECT * FROM uploaded_files WHERE user_id = :uid ORDER BY id DESC');
$stmt->execute([':uid' => (int) $_SESSION['user']['id']]);
$files = $stmt->fetchAll();
$msg = (string) ($_GET['msg'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure File Upload — Session 14</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; background: #f4f6f9; max-width: 720px; margin: 40px auto; padding: 0 16px; }
        .card { background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.08); margin-bottom: 18px; }
        .btn { padding: 9px 16px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { padding: 9px; border-bottom: 1px solid #e2e8f0; text-align: left; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Secure File Upload (Exercise B)</h1>
        <p><a href="dashboard.php">&larr; Back to Dashboard</a></p>
        <?php if ($msg !== ''): ?><p><strong><?php echo e($msg); ?></strong></p><?php endif; ?>
        <form method="post" action="uploads_handler.php" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
            <p><input type="file" name="upload" required></p>
            <p style="font-size:0.86rem;color:#64748b;">Allowed: JPG, PNG, PDF (max 2 MB). Stored outside web access in <code>secure_uploads/</code>.</p>
            <button type="submit" class="btn">Upload File</button>
        </form>
    </div>

    <div class="card">
        <h2>Your Uploaded Files</h2>
        <?php if (empty($files)): ?>
            <p>No files uploaded yet.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>Original Name</th><th>MIME Type</th><th>Size</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($files as $f): ?>
                        <tr>
                            <td><?php echo e($f['original_name']); ?></td>
                            <td><?php echo e($f['mime_type']); ?></td>
                            <td><?php echo number_format((int) $f['file_size'] / 1024, 1); ?> KB</td>
                            <td><a href="view_file.php?id=<?php echo (int) $f['id']; ?>">View / Download</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
