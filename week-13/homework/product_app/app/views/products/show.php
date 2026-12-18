<div class="page-heading">
    <h1><?= e($product['name']) ?></h1>
    <a class="button secondary" href="<?= e(url('/products')) ?>">All products</a>
</div>
<article class="panel product-detail">
    <?php if ($product['image']): ?>
        <img src="<?= e(url('/photos/' . rawurlencode($product['image']))) ?>" alt="<?= e($product['name']) ?>">
    <?php endif; ?>
    <div>
        <p class="category-label"><?= e($product['category_name'] ?? 'Uncategorized') ?></p>
        <p class="price"><?= e(number_format((float) $product['price'], 2)) ?></p>
        <?php if ($product['description']): ?><p class="description"><?= e($product['description']) ?></p><?php endif; ?>
        <dl class="details">
            <div><dt>Created</dt><dd><?= e($product['created_at']) ?></dd></div>
            <div><dt>Updated</dt><dd><?= e($product['updated_at']) ?></dd></div>
        </dl>
        <div class="actions">
            <a class="button secondary" href="<?= e(url('/products/' . $product['id'] . '/edit')) ?>">Edit product</a>
            <form method="post" action="<?= e(url('/products/' . $product['id'] . '/delete')) ?>">
                <?= csrfField() ?>
                <button class="button danger" type="submit">Delete product</button>
            </form>
        </div>
    </div>
</article>
