<?php
/**
 * File: app/views/products/show.php
 * Description: Product detail view displaying full product metadata and image.
 */

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
?>

<section class="detail-wrapper">
    <div class="page-header-row">
        <h1>Product Details</h1>
        <a href="index.php?route=/products" class="btn btn-outline">&larr; Back to Products</a>
    </div>

    <div class="card product-detail-card">
        <div class="detail-image-col">
            <?php if (!empty($product['image']) && is_file(dirname(__DIR__, 3) . '/public/uploads/' . basename($product['image']))): ?>
                <img
                    src="uploads/<?= e(basename($product['image'])) ?>"
                    alt="<?= e($product['name']) ?>"
                    class="detail-image"
                >
            <?php else: ?>
                <div class="detail-image placeholder-detail">No Product Image</div>
            <?php endif; ?>
        </div>

        <div class="detail-info-col">
            <div class="detail-meta-top">
                <?php if (!empty($product['category_name'])): ?>
                    <span class="badge-pill"><?= e($product['category_name']) ?></span>
                <?php else: ?>
                    <span class="badge-pill badge-muted">Uncategorized</span>
                <?php endif; ?>
                <span class="muted">ID #<?= (int)$product['id'] ?></span>
            </div>

            <h2 class="detail-title"><?= e($product['name']) ?></h2>
            <div class="detail-price">$<?= e(number_format((float)$product['price'], 2)) ?></div>

            <p class="detail-description">
                <?= !empty($product['description']) ? nl2br(e($product['description'])) : '<span class="muted">No description provided.</span>' ?>
            </p>

            <div class="detail-timestamps">
                <span>Created: <?= e(date('M d, Y H:i', strtotime($product['created_at']))) ?></span>
                <span>Updated: <?= e(date('M d, Y H:i', strtotime($product['updated_at']))) ?></span>
            </div>

            <div class="form-actions">
                <a href="index.php?route=/products/edit&amp;id=<?= (int)$product['id'] ?>" class="btn btn-primary">Edit Product</a>
                <form
                    action="index.php?route=/products/delete"
                    method="POST"
                    class="inline-form"
                    onsubmit="return confirm('Delete &quot;<?= e($product['name']) ?>&quot;?');"
                >
                    <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                    <button type="submit" class="btn btn-danger">Delete Product</button>
                </form>
            </div>
        </div>
    </div>
</section>
