<?php
$currentUser  = Auth::user();
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError   = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= Security::e(Csrf::token()) ?>">
    <meta name="app-base-url" content="<?= Security::e(defined('APP_BASE_URL') ? APP_BASE_URL : '') ?>">
    <title><?= Security::e($pageTitle ?? 'Product Management System') ?> | ProductHub</title>
    <link rel="stylesheet" href="<?= Security::e(Security::asset('css/style.css')) ?>">
</head>
<body>
    <!-- Global AJAX Loading Spinner Overlay -->
    <div id="loading-overlay" class="loading-overlay" aria-hidden="true">
        <div class="spinner-box" role="status" aria-live="polite">
            <div class="spinner"></div>
            <span>Loading...</span>
        </div>
    </div>

    <!-- Floating Toast Notification Container -->
    <div id="toast-container" class="toast-container" aria-live="polite"></div>

    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="<?= Security::e(Security::url('/products')) ?>">
                <span class="brand-dot"></span> ProductHub
            </a>

            <nav class="nav-links" aria-label="Main navigation">
                <?php if ($currentUser): ?>
                    <a href="<?= Security::e(Security::url('/products')) ?>">Products</a>
                    <a href="<?= Security::e(Security::url('/categories')) ?>">Categories</a>
                    <a href="<?= Security::e(Security::url('/profile')) ?>"><?= Security::e($currentUser['name']) ?></a>
                    <form action="<?= Security::e(Security::url('/logout')) ?>" method="POST" class="inline-form">
                        <?= Csrf::inputField() ?>
                        <button type="submit" class="btn btn-sm btn-outline-light">Sign Out</button>
                    </form>
                <?php else: ?>
                    <a href="<?= Security::e(Security::url('/login')) ?>">Sign In</a>
                    <a href="<?= Security::e(Security::url('/register')) ?>" class="btn btn-sm btn-outline-light">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container">
        <?php if ($flashSuccess): ?>
            <div class="alert alert-success" role="status"><?= Security::e($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if ($flashError): ?>
            <div class="alert alert-error" role="alert"><?= Security::e($flashError) ?></div>
        <?php endif; ?>

        <?php require $viewPath; ?>
    </main>

    <footer class="site-footer">
        <p>INS3064 Product Management System &middot; AJAX &amp; Security Edition</p>
    </footer>

    <!-- jQuery CDN + Custom AJAX Script -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= Security::e(Security::asset('js/app.js')) ?>"></script>
</body>
</html>
