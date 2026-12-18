<?php
/**
 * File: app/views/categories/index.php
 * Description: Lists all categories with product counts and Edit/Delete actions.
 */

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
?>

<section class="page-toolbar">
    <div class="toolbar-title">
        <h1>Categories</h1>
        <span class="badge-count">Total: <?= count($categories) ?></span>
    </div>

    <div class="toolbar-actions">
        <a href="index.php?route=/categories/create" class="btn btn-primary">+ Add New Category</a>
    </div>
</section>

<?php if (empty($categories)): ?>
    <div class="card empty-state">
        <p>No categories found. Create one to organize your products.</p>
        <a href="index.php?route=/categories/create" class="btn btn-primary">+ Add First Category</a>
    </div>
<?php else: ?>
    <div class="table-responsive card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th>Products</th>
                    <th>Created At</th>
                    <th class="actions-col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td class="muted">#<?= (int)$cat['id'] ?></td>
                        <td class="font-semibold"><?= e($cat['name']) ?></td>
                        <td><?= !empty($cat['description']) ? e($cat['description']) : '<span class="muted">&mdash;</span>' ?></td>
                        <td>
                            <a href="index.php?route=/products&amp;category_id=<?= (int)$cat['id'] ?>" class="badge-pill">
                                <?= (int)$cat['product_count'] ?> <?= (int)$cat['product_count'] === 1 ? 'product' : 'products' ?>
                            </a>
                        </td>
                        <td class="nowrap"><?= e(date('M d, Y', strtotime($cat['created_at']))) ?></td>
                        <td class="actions-cell nowrap">
                            <a href="index.php?route=/categories/edit&amp;id=<?= (int)$cat['id'] ?>" class="btn btn-sm btn-edit">Edit</a>
                            <form
                                action="index.php?route=/categories/delete"
                                method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Delete category &quot;<?= e($cat['name']) ?>&quot;?<?= (int)$cat['product_count'] > 0 ? ' Its ' . (int)$cat['product_count'] . ' product(s) will become Uncategorized (category_id = NULL).' : '' ?>');"
                            >
                                <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
