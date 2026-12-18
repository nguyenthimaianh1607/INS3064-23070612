<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Product Catalog</title>
    <link rel="stylesheet" href="<?= e(url('/assets/style.css')) ?>">
</head>
<body>
<a class="skip-link" href="#content">Skip to content</a>
<header class="site-header">
    <div class="shell header-inner">
        <a class="brand" href="<?= e(url($user ? '/products' : '/login')) ?>">Product Catalog</a>
        <?php if ($user): ?>
            <nav class="site-nav" aria-label="Main navigation">
                <a href="<?= e(url('/products')) ?>">Products</a>
                <a href="<?= e(url('/categories')) ?>">Categories</a>
                <a href="<?= e(url('/profile')) ?>"><?= e($user['username']) ?></a>
                <form method="post" action="<?= e(url('/logout')) ?>">
                    <?= csrfField() ?>
                    <button class="button secondary sign-out" type="submit">Sign out</button>
                </form>
            </nav>
        <?php else: ?>
            <nav class="site-nav" aria-label="Account navigation">
                <a href="<?= e(url('/login')) ?>">Sign in</a>
                <a href="<?= e(url('/register')) ?>">Create account</a>
            </nav>
        <?php endif; ?>
    </div>
</header>
<main id="content" class="shell main-content<?= $user ? '' : ' guest' ?>">
    <?php if ($flash): ?>
        <div class="notice <?= $flash['type'] === 'success' ? 'success' : 'error' ?>" role="status">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>
    <?php require $template; ?>
</main>
</body>
</html>
