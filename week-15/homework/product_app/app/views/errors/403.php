<section class="card error-card">
    <div class="card-body">
        <span class="error-code">403</span>
        <h1>Forbidden</h1>
        <p class="muted"><?= Security::e($errorMessage ?? 'Access denied.') ?></p>
        <a href="<?= Security::e(Security::url('/products')) ?>" class="btn btn-primary">Return Home</a>
    </div>
</section>
