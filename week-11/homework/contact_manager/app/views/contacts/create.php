<?php
/**
 * File: app/views/contacts/create.php
 * Description: Add New Contact form view with sticky inputs and validation errors.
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
        <h1>Add New Contact</h1>
        <a href="index.php?route=/" class="btn btn-outline">&larr; Back to List</a>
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

    <form action="index.php?route=/store" method="POST" class="card contact-form" novalidate>
        <div class="form-group">
            <label for="name">Name <span class="required">*</span></label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="100"
                required
                value="<?= e($formData['name']) ?>"
                class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                placeholder="e.g., Nguyen Van An"
            >
            <?php if (isset($errors['name'])): ?>
                <small class="field-error"><?= e($errors['name']) ?></small>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Email <span class="required">*</span></label>
            <input
                type="email"
                id="email"
                name="email"
                maxlength="150"
                required
                value="<?= e($formData['email']) ?>"
                class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                placeholder="e.g., an.nguyen@example.com"
            >
            <?php if (isset($errors['email'])): ?>
                <small class="field-error"><?= e($errors['email']) ?></small>
            <?php endif; ?>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="phone">Phone</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    maxlength="20"
                    value="<?= e($formData['phone']) ?>"
                    class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                    placeholder="e.g., 0901234567"
                >
                <?php if (isset($errors['phone'])): ?>
                    <small class="field-error"><?= e($errors['phone']) ?></small>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="group_name">Group</label>
                <select id="group_name" name="group_name" class="form-control">
                    <?php foreach ($allowedGroups as $group): ?>
                        <option value="<?= e($group) ?>" <?= $formData['group_name'] === $group ? 'selected' : '' ?>>
                            <?= e($group) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="notes">Notes</label>
            <textarea
                id="notes"
                name="notes"
                rows="4"
                class="form-control"
                placeholder="Additional details about this contact..."
            ><?= e($formData['notes']) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Contact</button>
            <a href="index.php?route=/" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</section>
