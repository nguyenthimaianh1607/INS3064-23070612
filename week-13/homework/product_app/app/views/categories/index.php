<div class="page-heading">
    <h1>Categories</h1>
    <a class="button primary" href="<?= e(url('/categories/create')) ?>">New category</a>
</div>
<div class="panel table-scroll" role="region" aria-label="Categories" tabindex="0">
    <?php if (!$categories): ?>
        <p class="empty">No categories yet.</p>
    <?php else: ?>
        <table>
            <thead><tr><th scope="col">Name</th><th scope="col">Description</th>
                <th scope="col">Products</th><th scope="col">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($categories as $entry): ?>
                <tr>
                    <th scope="row"><?= e($entry['name']) ?></th>
                    <td><?= e($entry['description'] ?: '—') ?></td>
                    <td><?= e($entry['product_count']) ?></td>
                    <td><div class="actions">
                        <a class="button secondary" href="<?= e(url('/categories/' . $entry['id'] . '/edit')) ?>">Edit</a>
                        <form method="post" action="<?= e(url('/categories/' . $entry['id'] . '/delete')) ?>">
                            <?= csrfField() ?>
                            <button class="button danger" type="submit" aria-label="Delete <?= e($entry['name']) ?>">Delete</button>
                        </form>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<p class="muted">Deleting a category keeps its products and clears their category.</p>
