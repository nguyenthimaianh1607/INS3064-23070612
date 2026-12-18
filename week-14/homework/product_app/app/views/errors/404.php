<?php require dirname(__DIR__) . '/layouts/header.php'; ?>

<section class="card error-card">
    <div class="card-body">
        <span class="error-code">404</span>
        <h1>Page Not Found</h1>
        <p class="muted">The page you requested could not be found.</p>
        <a href="<?= Security::e(Security::url('/products')) ?>" class="btn btn-primary">Return Home</a>
    </div>
</section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
