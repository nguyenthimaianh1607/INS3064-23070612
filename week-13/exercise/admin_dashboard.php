<?php
require_once __DIR__ . '/config.php';
requireRole('admin');

$users = getPdo()->query('SELECT id, username, email, role, created_at FROM users ORDER BY id ASC')->fetchAll();
$pageTitle = 'Admin Dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h1>Admin Dashboard</h1>
    <p>Restricted to accounts with the <strong>admin</strong> role.</p>
    <table style="width:100%;border-collapse:collapse;margin-top:14px;">
        <thead>
            <tr style="background:#f8fafc;"><th style="padding:9px;text-align:left;">ID</th><th style="padding:9px;text-align:left;">Username</th><th style="padding:9px;text-align:left;">Email</th><th style="padding:9px;text-align:left;">Role</th></tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr style="border-top:1px solid #e2e8f0;">
                    <td style="padding:9px;"><?php echo (int) $u['id']; ?></td>
                    <td style="padding:9px;"><?php echo e($u['username']); ?></td>
                    <td style="padding:9px;"><?php echo e($u['email']); ?></td>
                    <td style="padding:9px;"><span class="badge"><?php echo e($u['role']); ?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
