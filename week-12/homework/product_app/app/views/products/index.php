<?php
/**
 * File: app/views/products/index.php
 * Description: Paginated product list with combined search + category filter,
 *              product thumbnails, and page navigation preserving filter state.
 */

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

$pageUrl = static function (int $pageNum) use ($search, $categoryId): string {
    $params = [
        'route' => '/products',
        'page'  => $pageNum,
    ];
    if ($search !== '') {
        $params['search'] = $search;
    }
    if ($categoryId !== null) {
        $params['category_id'] = $categoryId;
    }
    return 'index.php?' . http_build_query($params);
};
?>

<section class="page-toolbar">
    <div class="toolbar-title">
        <h1>Products</h1>
        <span class="badge-count">
            <?= (int)$totalProducts ?> <?= $totalProducts === 1 ? 'product' : 'products' ?>
            (Page <?= (int)$currentPage ?> / <?= (int)$totalPages ?>)
        </span>
    </div>

    <div class="toolbar-actions">
        <a href="index.php?route=/products/create" class="btn btn-primary">+ Add New Product</a>
    </div>
</section>

<!-- Combined Search & Category Filter Bar -->
<section class="card filter-bar">
    <form action="index.php" method="GET" class="filter-form">
        <input type="hidden" name="route" value="/products">

        <div class="filter-field filter-search">
            <input
                type="text"
                name="search"
                value="<?= e($search) ?>"
                placeholder="Search products by name..."
                aria-label="Search products by name"
                class="form-control"
            >
        </div>

        <div class="filter-field filter-category">
            <select name="category_id" aria-label="Filter by category" class="form-control">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= ($categoryId === (int)$cat['id']) ? 'selected' : '' ?>>
                        <?= e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-buttons">
            <button type="submit" class="btn btn-secondary">Apply Filter</button>
            <?php if ($search !== '' || $categoryId !== null): ?>
                <a href="index.php?route=/products" class="btn btn-outline">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<?php if (empty($products)): ?>
    <div class="card empty-state">
        <?php if ($search !== '' || $categoryId !== null): ?>
            <p>No products matched your current search/filter criteria.</p>
            <a href="index.php?route=/products" class="btn btn-secondary">Clear Filters</a>
        <?php else: ?>
            <p>No products in the catalog yet.</p>
            <a href="index.php?route=/products/create" class="btn btn-primary">+ Add First Product</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="table-responsive card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Updated</th>
                    <th class="actions-col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td>
                            <a href="index.php?route=/products/show&amp;id=<?= (int)$product['id'] ?>" class="thumb-link">
                                <?php if (!empty($product['image']) && is_file(dirname(__DIR__, 3) . '/public/uploads/' . basename($product['image']))): ?>
                                    <img
                                        src="uploads/<?= e(basename($product['image'])) ?>"
                                        alt="<?= e($product['name']) ?>"
                                        class="product-thumb"
                                    >
                                <?php else: ?>
                                    <div class="product-thumb placeholder-thumb">No Img</div>
                                <?php endif; ?>
                            </a>
                        </td>
                        <td>
                            <a href="index.php?route=/products/show&amp;id=<?= (int)$product['id'] ?>" class="product-title-link">
                                <?= e($product['name']) ?>
                            </a>
                            <?php if (!empty($product['description'])): ?>
                                <div class="product-excerpt"><?= e($product['description']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($product['category_name'])): ?>
                                <span class="badge-pill"><?= e($product['category_name']) ?></span>
                            <?php else: ?>
                                <span class="badge-pill badge-muted">Uncategorized</span>
                            <?php endif; ?>
                        </td>
                        <td class="price-cell nowrap">$<?= e(number_format((float)$product['price'], 2)) ?></td>
                        <td class="nowrap muted"><?= e(date('M d, Y', strtotime($product['updated_at']))) ?></td>
                        <td class="actions-cell nowrap">
                            <a href="index.php?route=/products/show&amp;id=<?= (int)$product['id'] ?>" class="btn btn-sm btn-outline">View</a>
                            <a href="index.php?route=/products/edit&amp;id=<?= (int)$product['id'] ?>" class="btn btn-sm btn-edit">Edit</a>
                            <form
                                action="index.php?route=/products/delete"
                                method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete &quot;<?= e($product['name']) ?>&quot;?');"
                            >
                                <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination Navigation -->
    <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Product pagination">
            <?php if ($currentPage > 1): ?>
                <a href="<?= e($pageUrl($currentPage - 1)) ?>" class="page-link">&laquo; Previous</a>
            <?php else: ?>
                <span class="page-link disabled">&laquo; Previous</span>
            <?php endif; ?>

            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <?php if ($p === $currentPage): ?>
                    <span class="page-link active" aria-current="page"><?= $p ?></span>
                <?php else: ?>
                    <a href="<?= e($pageUrl($p)) ?>" class="page-link"><?= $p ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <a href="<?= e($pageUrl($currentPage + 1)) ?>" class="page-link">Next &raquo;</a>
            <?php else: ?>
                <span class="page-link disabled">Next &raquo;</span>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>
