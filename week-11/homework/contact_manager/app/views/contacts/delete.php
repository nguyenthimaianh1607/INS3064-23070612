<?php
/**
 * File: app/views/contacts/delete.php
 * Description: Delete confirmation view displaying contact details before POST deletion.
 */

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
?>

<section class="form-wrapper">
    <div class="card confirm-card">
        <div class="confirm-header">
            <span class="warning-icon">&#9888;</span>
            <h1>Delete Contact</h1>
        </div>

        <p class="confirm-prompt">Are you sure you want to delete this contact? This action cannot be undone.</p>

        <dl class="detail-list">
            <div class="detail-row">
                <dt>Name:</dt>
                <dd><strong><?= e($contact['name']) ?></strong></dd>
            </div>
            <div class="detail-row">
                <dt>Email:</dt>
                <dd><?= e($contact['email']) ?></dd>
            </div>
            <div class="detail-row">
                <dt>Phone:</dt>
                <dd><?= !empty($contact['phone']) ? e($contact['phone']) : '&mdash;' ?></dd>
            </div>
            <div class="detail-row">
                <dt>Group:</dt>
                <dd><?= e($contact['group_name']) ?></dd>
            </div>
            <?php if (!empty($contact['notes'])): ?>
                <div class="detail-row">
                    <dt>Notes:</dt>
                    <dd><?= e($contact['notes']) ?></dd>
                </div>
            <?php endif; ?>
        </dl>

        <form action="index.php?route=/delete&amp;id=<?= (int)$contact['id'] ?>" method="POST" class="form-actions">
            <input type="hidden" name="id" value="<?= (int)$contact['id'] ?>">
            <button type="submit" class="btn btn-danger">Yes, Delete Contact</button>
            <a href="index.php?route=/" class="btn btn-outline">Cancel</a>
        </form>
    </div>
</section>
