<section class="panel narrow">
    <h1><?= e($title) ?></h1>
    <p><?= e($message) ?></p>
    <a class="button secondary" href="<?= e(url($user ? '/products' : '/login')) ?>">Go back</a>
</section>
