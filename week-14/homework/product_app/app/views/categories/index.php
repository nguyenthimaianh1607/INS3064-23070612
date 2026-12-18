<?php require dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="page-header">
    <div>
        <h1>Categories</h1>
        <p class="muted">Organize products into structured groups.</p>
    </div>
    <a href="<?= Security::e(Security::url('/categories/create')) ?>" class="btn btn-primary">+ Add Category</a>
</div>

<section class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th class="text-center">Products</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                    <tr>
                        <td colspan="4" class="empty-cell">No categories yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td><strong><?= Security::e($cat['name']) ?></strong></td>
                            <td><?= Security::e($cat['description'] ?? '') ?></td>
                            <td class="text-center"><span class="badge"><?= Security::e($cat['product_count']) ?></span></td>
                            <td class="text-right actions-cell">
                                <a href="<?= Security::e(Security::url('/categories/edit?id=' . (int) $cat['id'])) ?>" class="btn btn-sm btn-secondary">Edit</a>
                                <form action="<?= Security::e(Security::url('/categories/delete')) ?>" method="POST" class="inline-form">
                                    <?= Csrf::inputField() ?>
                                    <input type="hidden" name="id" value="<?= Security::e($cat['id']) ?>">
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
