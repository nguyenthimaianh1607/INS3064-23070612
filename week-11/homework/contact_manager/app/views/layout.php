<?php
/**
 * File: app/views/layout.php
 * Description: Shared HTML layout (header, navigation, flash messages, content slot, footer).
 */

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

$flashMessage = $_SESSION['message'] ?? null;
$flashType    = $_SESSION['message_type'] ?? 'success';

if ($flashMessage !== null) {
    unset($_SESSION['message'], $_SESSION['message_type']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Contact Manager') ?> — Contact Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php?route=/" class="brand">
                <span class="brand-icon">&#128214;</span>
                <span>Contact Manager</span>
            </a>
            <nav class="main-nav">
                <a href="index.php?route=/" class="nav-link">All Contacts</a>
                <a href="index.php?route=/create" class="btn btn-primary btn-sm">+ Add New Contact</a>
            </nav>
        </div>
    </header>

    <main class="container main-content">
        <?php if ($flashMessage !== null): ?>
            <div class="flash flash-<?= e($flashType) ?>" role="alert">
                <span><?= e($flashMessage) ?></span>
            </div>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>INS3064 &mdash; Contact Manager (PHP OOP MVC, PDO Singleton &amp; Router)</p>
        </div>
    </footer>
</body>
</html>
