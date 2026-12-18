<?php
/**
 * File: app/views/categories/create.php
 * Description: Form view for creating a new category.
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
        <h1>Add New Category</h1>
        <a href="index.php?route=/categories" class="btn btn-outline">&larr; Back to Categories</a>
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

    <form action="index.php?route=/categories/store" method="POST" class="card app-form" novalidate>
        <div class="form-group">
            <label for="name">Category Name <span class="required">*</span></label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="100"
                required
                value="<?= e($formData['name']) ?>"
                class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                placeholder="e.g., Electronics"
            >
            <?php if (isset($errors['name'])): ?>
                <small class="field-error"><?= e($errors['name']) ?></small>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                class="form-control"
                placeholder="Brief description of this category..."
            ><?= e($formData['description']) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Category</button>
            <a href="index.php?route=/categories" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</section>
