<?php
/**
 * File: app/views/layout.php
 * Description: Shared responsive HTML layout with navigation, flash messages, and footer.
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
    <title><?= e($pageTitle ?? 'Product Manager') ?> — Product Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php?route=/products" class="brand">
                <span class="brand-icon">&#128230;</span>
                <span>ProductApp</span>
            </a>

            <nav class="main-nav">
                <a href="index.php?route=/products" class="nav-link <?= ($activeNav ?? '') === 'products' ? 'active' : '' ?>">Products</a>
                <a href="index.php?route=/categories" class="nav-link <?= ($activeNav ?? '') === 'categories' ? 'active' : '' ?>">Categories</a>
                <a href="index.php?route=/products/create" class="btn btn-primary btn-sm">+ Add Product</a>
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
            <p>INS3064 &mdash; Product Management System (PHP OOP MVC, PDO, Uploads &amp; Pagination)</p>
        </div>
    </footer>
</body>
</html>
