<?php
/**
 * Server-side partial for rendering a single product row (used for progressive enhancement / <noscript> fallback).
 * Expects $product array in scope.
 */
?>
<tr data-product-id="<?= Security::e($product['id']) ?>">
    <td>
        <?php if (!empty($product['image_path'])): ?>
            <img src="<?= Security::e(Security::asset($product['image_path'])) ?>" alt="<?= Security::e($product['name']) ?>" class="thumb">
        <?php else: ?>
            <div class="thumb-placeholder">No Img</div>
        <?php endif; ?>
    </td>
    <td>
        <strong><?= Security::e($product['name']) ?></strong>
        <?php if (!empty($product['description'])): ?>
            <div class="sub-text"><?= Security::e(mb_strimwidth($product['description'], 0, 70, '...')) ?></div>
        <?php endif; ?>
    </td>
    <td><span class="code-pill"><?= Security::e($product['sku']) ?></span></td>
    <td><span class="badge"><?= Security::e($product['category_name']) ?></span></td>
    <td class="text-right">$<?= Security::e(number_format((float) $product['price'], 2)) ?></td>
    <td class="text-center"><?= Security::e($product['stock']) ?></td>
    <td class="text-right actions-cell">
        <a href="<?= Security::e(Security::url('/products/edit?id=' . (int) $product['id'])) ?>" class="btn btn-sm btn-secondary">Edit</a>
        <form action="<?= Security::e(Security::url('/products/delete')) ?>" method="POST" class="inline-form">
            <?= Csrf::inputField() ?>
            <input type="hidden" name="id" value="<?= Security::e($product['id']) ?>">
            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
        </form>
    </td>
</tr>
