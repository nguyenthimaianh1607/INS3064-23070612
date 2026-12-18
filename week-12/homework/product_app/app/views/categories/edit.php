<?php
/**
 * File: app/views/categories/edit.php
 * Description: Form view for editing an existing category.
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
        <h1>Edit Category</h1>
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

    <form action="index.php?route=/categories/update" method="POST" class="card app-form" novalidate>
        <input type="hidden" name="id" value="<?= (int)$id ?>">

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
            ><?= e($formData['description']) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Category</button>
            <a href="index.php?route=/categories" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</section>
