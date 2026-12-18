<div class="page-heading">
    <h1>Products</h1>
    <a class="button primary" href="<?= e(url('/products/create')) ?>">New product</a>
</div>
<form class="panel filters" method="get" action="<?= e(url('/products')) ?>">
    <div>
        <label for="q">Search by name</label>
        <input type="search" name="q" id="q" maxlength="200" value="<?= e($search) ?>">
    </div>
    <div>
        <label for="category">Category</label>
        <select name="category" id="category">
            <option value="">All categories</option>
            <?php foreach ($categories as $entry): ?>
                <option value="<?= e($entry['id']) ?>" <?= $category === (int) $entry['id'] ? 'selected' : '' ?>>
                    <?= e($entry['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="actions">
        <button class="button primary" type="submit">Apply</button>
        <?php if ($search !== '' || $category !== null): ?>
            <a class="button secondary" href="<?= e(url('/products')) ?>">Clear filters</a>
        <?php endif; ?>
    </div>
</form>
<p class="results"><?= e($total) ?> <?= $total === 1 ? 'product' : 'products' ?></p>
<?php if (!$products): ?>
    <p class="panel empty">No products match your selection.</p>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <?php $productUrl = '/products/' . $product['id']; ?>
            <article class="panel product-card">
                <?php if ($product['image']): ?>
                    <img src="<?= e(url('/photos/' . rawurlencode($product['image']))) ?>"
                         alt="<?= e($product['name']) ?>" loading="lazy">
                <?php endif; ?>
                <p class="category-label"><?= e($product['category_name'] ?? 'Uncategorized') ?></p>
                <h2><a href="<?= e(url($productUrl)) ?>"><?= e($product['name']) ?></a></h2>
                <p class="price"><?= e(number_format((float) $product['price'], 2)) ?></p>
                <div class="actions">
                    <a class="button secondary" href="<?= e(url($productUrl)) ?>">Details</a>
                    <a class="button secondary" href="<?= e(url($productUrl . '/edit')) ?>">Edit</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php if ($pages > 1): ?>
    <?php
    $filters = array_filter(['q' => $search, 'category' => $category],
        static fn($value) => $value !== '' && $value !== null);
    $numbers = array_unique([1, ...range(max(1, $page - 2), min($pages, $page + 2)), $pages]);
    $previous = 0;
    ?>
    <nav class="pagination" aria-label="Product pages">
        <?php if ($page > 1): ?>
            <a class="button secondary" rel="prev" href="<?= e(url('/products', $filters + ['page' => $page - 1])) ?>">Previous</a>
        <?php endif; ?>
        <?php foreach ($numbers as $number): ?>
            <?php if ($number - $previous > 1): ?><span aria-hidden="true">…</span><?php endif; ?>
            <a class="button <?= $page === $number ? 'primary' : 'secondary' ?>"
               <?= $page === $number ? 'aria-current="page"' : '' ?>
               href="<?= e(url('/products', $filters + ['page' => $number])) ?>"><?= e($number) ?></a>
            <?php $previous = $number; ?>
        <?php endforeach; ?>
        <?php if ($page < $pages): ?>
            <a class="button secondary" rel="next" href="<?= e(url('/products', $filters + ['page' => $page + 1])) ?>">Next</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
