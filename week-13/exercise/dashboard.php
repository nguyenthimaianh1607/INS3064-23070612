<?php
require_once __DIR__ . '/config.php';
requireLogin();

$user = $_SESSION['user'];
$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h1>Welcome, <?php echo e($user['username']); ?></h1>
    <p>Email: <strong><?php echo e($user['email']); ?></strong></p>
    <p>Role: <span class="badge"><?php echo e(strtoupper($user['role'])); ?></span></p>
    <p style="margin-top:18px;">
        <?php if ($user['role'] === 'admin'): ?>
            <a class="btn" href="admin_dashboard.php">Open Admin Dashboard</a>
        <?php endif; ?>
        <a class="btn btn-secondary" href="logout.php">Logout</a>
    </p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
