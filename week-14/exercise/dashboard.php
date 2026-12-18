<?php
require_once __DIR__ . '/config.php';
requireAuth();
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard — Session 14</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; background: #f4f6f9; max-width: 680px; margin: 40px auto; padding: 0 16px; }
        .card { background: #fff; padding: 26px; border-radius: 10px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.08); }
        .btn { display: inline-block; padding: 10px 16px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 6px; margin-right: 8px; }
        .btn-muted { background: #e2e8f0; color: #1e293b; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Secure Dashboard</h1>
        <p>Signed in as <strong><?php echo e($user['username']); ?></strong> (<?php echo e($user['email']); ?>).</p>
        <p style="margin-top:18px;">
            <a class="btn" href="uploads_form.php">Secure File Uploads</a>
            <a class="btn btn-muted" href="logout.php">Logout</a>
        </p>
    </div>
</body>
</html>
