<?php require dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="page-header">
    <div>
        <h1>Edit Category</h1>
        <p class="muted">Updating: <?= Security::e($form['name']) ?></p>
    </div>
    <a href="<?= Security::e(Security::url('/categories')) ?>" class="btn btn-secondary">&larr; Back</a>
</div>

<section class="card narrow-card">
    <div class="card-body">
        <form action="<?= Security::e(Security::url('/categories/update')) ?>" method="POST" novalidate>
            <?= Csrf::inputField() ?>
            <input type="hidden" name="id" value="<?= Security::e($form['id']) ?>">

            <div class="form-group">
                <label for="name">Category Name</label>
                <input type="text" id="name" name="name" value="<?= Security::e($form['name']) ?>" required class="<?= isset($errors['name']) ? 'is-invalid' : '' ?>">
                <?php if (isset($errors['name'])): ?>
                    <span class="field-error"><?= Security::e($errors['name']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"><?= Security::e($form['description'] ?? '') ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Category</button>
            </div>
        </form>
    </div>
</section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
