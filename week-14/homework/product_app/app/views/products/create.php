<?php require dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="page-header">
    <div>
        <h1>Add New Product</h1>
        <p class="muted">Image uploads are validated by extension, finfo MIME type, size (&le; 2 MB), and getimagesize().</p>
    </div>
    <a href="<?= Security::e(Security::url('/products')) ?>" class="btn btn-secondary">&larr; Back</a>
</div>

<section class="card">
    <div class="card-body">
        <form action="<?= Security::e(Security::url('/products/store')) ?>" method="POST" enctype="multipart/form-data" novalidate>
            <?= Csrf::inputField() ?>

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Product Name</label>
                    <input type="text" id="name" name="name" value="<?= Security::e($form['name']) ?>" required class="<?= isset($errors['name']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($errors['name'])): ?>
                        <span class="field-error"><?= Security::e($errors['name']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="sku">SKU</label>
                    <input type="text" id="sku" name="sku" value="<?= Security::e($form['sku']) ?>" placeholder="e.g., ELEC-009" required class="<?= isset($errors['sku']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($errors['sku'])): ?>
                        <span class="field-error"><?= Security::e($errors['sku']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id" required class="<?= isset($errors['category_id']) ? 'is-invalid' : '' ?>">
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= Security::e($cat['id']) ?>" <?= ((int) $form['category_id'] === (int) $cat['id']) ? 'selected' : '' ?>>
                                <?= Security::e($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['category_id'])): ?>
                        <span class="field-error"><?= Security::e($errors['category_id']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="price">Price (USD)</label>
                    <input type="number" step="0.01" min="0" id="price" name="price" value="<?= Security::e($form['price']) ?>" required class="<?= isset($errors['price']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($errors['price'])): ?>
                        <span class="field-error"><?= Security::e($errors['price']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="stock">Stock Quantity</label>
                    <input type="number" min="0" id="stock" name="stock" value="<?= Security::e($form['stock']) ?>" required class="<?= isset($errors['stock']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($errors['stock'])): ?>
                        <span class="field-error"><?= Security::e($errors['stock']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="image">Product Image (JPG, PNG, GIF &ndash; max 2 MB)</label>
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.gif" class="<?= isset($errors['image']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($errors['image'])): ?>
                        <span class="field-error"><?= Security::e($errors['image']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group full-width">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"><?= Security::e($form['description']) ?></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Create Product</button>
            </div>
        </form>
    </div>
</section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
