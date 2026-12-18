<?php require dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="page-header">
    <div>
        <h1>Products</h1>
        <p class="muted">Manage inventory with XSS-safe rendering, CSRF tokens, and prepared SQL queries.</p>
    </div>
    <a href="<?= Security::e(Security::url('/products/create')) ?>" class="btn btn-primary">+ Add Product</a>
</div>

<section class="card filter-card">
    <form action="<?= Security::e(Security::url('/products')) ?>" method="GET" class="filter-bar">
        <input
            type="text"
            name="q"
            value="<?= Security::e($search) ?>"
            placeholder="Search by product name or SKU..."
        >
        <select name="category">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= Security::e($cat['id']) ?>" <?= ((int) $categoryId === (int) $cat['id']) ? 'selected' : '' ?>>
                    <?= Security::e($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
    </form>
</section>

<section class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Category</th>
                    <th class="text-right">Price</th>
                    <th class="text-center">Stock</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="7" class="empty-cell">No products found matching your criteria.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <?php if (!empty($product['image_path'])): ?>
                                    <img
                                        src="<?= Security::e(Security::asset($product['image_path'])) ?>"
                                        alt="<?= Security::e($product['name']) ?>"
                                        class="thumb"
                                    >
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
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
