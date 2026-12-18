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
    <title><?= Security::e($pageTitle ?? 'Product Management System') ?> | ProductHub</title>
    <link rel="stylesheet" href="<?= Security::e(Security::asset('assets/css/style.css')) ?>">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="<?= Security::e(Security::url('/products')) ?>">
                <span class="brand-dot"></span> ProductHub
            </a>

            <nav class="nav-links" aria-label="Main navigation">
                <?php if ($currentUser): ?>
                    <a href="<?= Security::e(Security::url('/products')) ?>">Products</a>
                    <a href="<?= Security::e(Security::url('/categories')) ?>">Categories</a>
                    <a href="<?= Security::e(Security::url('/profile')) ?>">
                        <?= Security::e($currentUser['name']) ?>
                    </a>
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
