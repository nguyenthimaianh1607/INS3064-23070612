<div class="page-heading"><h1><?= e($title) ?></h1></div>
<section class="panel narrow">
    <?php require dirname(__DIR__) . '/errors.php'; ?>
    <?php $values = $old ?: ($product ?? []); ?>
    <form class="stack" method="post" action="<?= e($action) ?>" enctype="multipart/form-data">
        <?= csrfField() ?>
        <label for="name">Name</label>
        <input type="text" name="name" id="name" maxlength="200" required value="<?= e($values['name'] ?? '') ?>">
        <label for="description">Description</label>
        <textarea name="description" id="description" rows="4" maxlength="5000"><?= e($values['description'] ?? '') ?></textarea>
        <label for="price">Price</label>
        <input type="number" name="price" id="price" min="0" max="99999999.99" step="0.01" required
               value="<?= e($values['price'] ?? '') ?>">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id">
            <option value="">Uncategorized</option>
            <?php foreach ($categories as $entry): ?>
                <option value="<?= e($entry['id']) ?>"
                        <?= (string) ($values['category_id'] ?? '') === (string) $entry['id'] ? 'selected' : '' ?>>
                    <?= e($entry['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <label for="image"><?= empty($product['image']) ? 'Image' : 'Replace image' ?> <span class="muted">(JPEG, PNG or GIF, up to 2 MB)</span></label>
        <?php if (!empty($product['image'])): ?>
            <img class="thumbnail" src="<?= e(url('/photos/' . rawurlencode($product['image']))) ?>" alt="Current product image">
        <?php endif; ?>
        <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.gif">
        <div class="actions">
            <button class="button primary" type="submit">Save product</button>
            <a class="button secondary" href="<?= e(url($product ? '/products/' . $product['id'] : '/products')) ?>">Cancel</a>
        </div>
    </form>
</section>
