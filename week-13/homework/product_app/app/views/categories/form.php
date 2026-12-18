<div class="page-heading"><h1><?= e($title) ?></h1></div>
<section class="panel narrow">
    <?php require dirname(__DIR__) . '/errors.php'; ?>
    <form class="stack" method="post" action="<?= e($action) ?>">
        <?= csrfField() ?>
        <label for="name">Name</label>
        <input type="text" name="name" id="name" maxlength="100" required
               value="<?= e($name ?? $category['name'] ?? '') ?>">
        <label for="description">Description</label>
        <textarea name="description" id="description" rows="5" maxlength="5000"><?= e($description ?? $category['description'] ?? '') ?></textarea>
        <div class="actions">
            <button class="button primary" type="submit">Save category</button>
            <a class="button secondary" href="<?= e(url('/categories')) ?>">Cancel</a>
        </div>
    </form>
</section>
