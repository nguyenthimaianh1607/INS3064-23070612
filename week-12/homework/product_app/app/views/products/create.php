<?php
/**
 * File: app/views/products/create.php
 * Description: Form view for adding a new product with category dropdown & image upload.
 */

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
?>

<section class="form-wrapper">
    <div class="page-header-row">
        <h1>Add New Product</h1>
        <a href="index.php?route=/products" class="btn btn-outline">&larr; Back to Products</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="flash flash-error" role="alert">
            <strong>Please fix the following errors:</strong>
            <ul class="error-list">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="index.php?route=/products/store" method="POST" enctype="multipart/form-data" class="card app-form" novalidate>
        <div class="form-group">
            <label for="name">Product Name <span class="required">*</span></label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="200"
                required
                value="<?= e($formData['name']) ?>"
                class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                placeholder="e.g., Wireless Gaming Mouse"
            >
            <?php if (isset($errors['name'])): ?>
                <small class="field-error"><?= e($errors['name']) ?></small>
            <?php endif; ?>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price">Price (USD) <span class="required">*</span></label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    step="0.01"
                    min="0"
                    required
                    value="<?= e($formData['price']) ?>"
                    class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                    placeholder="0.00"
                >
                <?php if (isset($errors['price'])): ?>
                    <small class="field-error"><?= e($errors['price']) ?></small>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" class="form-control <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>">
                    <option value="">-- Uncategorized --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>" <?= ((string)$formData['category_id'] === (string)$cat['id']) ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['category_id'])): ?>
                    <small class="field-error"><?= e($errors['category_id']) ?></small>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                class="form-control"
                placeholder="Product features, specs, or details..."
            ><?= e($formData['description']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="image">Product Image (JPEG, PNG, GIF &mdash; max 2 MB)</label>
            <input
                type="file"
                id="image"
                name="image"
                accept="image/jpeg,image/png,image/gif"
                class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>"
            >
            <?php if (isset($errors['image'])): ?>
                <small class="field-error"><?= e($errors['image']) ?></small>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Create Product</button>
            <a href="index.php?route=/products" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</section>
