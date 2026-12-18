<?php
require_once __DIR__ . '/config.php';
http_response_code(403);
$pageTitle = '403 Unauthorized';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h1>403 — Access Denied</h1>
    <p>You do not have permission to view this page.</p>
    <p><a class="btn" href="dashboard.php">Return to Dashboard</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
