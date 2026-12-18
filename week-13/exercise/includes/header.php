<?php $pageTitle = $pageTitle ?? 'Auth System'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; background: #f4f6f9; color: #1f2937; margin: 0; padding: 28px 16px; }
        .wrap { max-width: 720px; margin: 0 auto; }
        .nav { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .nav a { color: #2563eb; text-decoration: none; font-weight: 600; margin-left: 14px; }
        .card { background: #fff; border-radius: 10px; padding: 26px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.08); }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 4px; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; }
        .btn { display: inline-block; padding: 10px 18px; border: none; border-radius: 6px; background: #2563eb; color: #fff; font-weight: 600; text-decoration: none; cursor: pointer; }
        .btn-secondary { background: #e2e8f0; color: #1e293b; }
        .alert { padding: 12px 14px; border-radius: 6px; margin-bottom: 16px; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        .alert-success { background: #dcfce7; color: #166534; }
        .badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 0.78rem; font-weight: 600; background: #dbeafe; color: #1e40af; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="nav">
        <strong>INS3064 Session 13 Auth</strong>
        <div>
            <?php if (!empty($_SESSION['user'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                    <a href="admin_dashboard.php">Admin</a>
                <?php endif; ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>
