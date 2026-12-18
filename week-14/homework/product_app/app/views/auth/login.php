<?php require dirname(__DIR__) . '/layouts/header.php'; ?>

<section class="auth-card card">
    <div class="card-head">
        <h1>Sign In</h1>
        <p>Access the Product Management System. Protected with CSRF &amp; login rate limiting.</p>
    </div>

    <div class="card-body">
        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-error" role="alert"><?= Security::e($errors['general']) ?></div>
        <?php endif; ?>

        <form action="<?= Security::e(Security::url('/login')) ?>" method="POST" novalidate>
            <?= Csrf::inputField() ?>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= Security::e($email) ?>"
                    placeholder="you@example.com"
                    required
                    class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                >
                <?php if (isset($errors['email'])): ?>
                    <span class="field-error"><?= Security::e($errors['email']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    class="<?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                >
                <?php if (isset($errors['password'])): ?>
                    <span class="field-error"><?= Security::e($errors['password']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group checkbox-row">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember" value="1">
                    <span>Remember me for 14 days</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
        </form>

        <p class="auth-switch">
            New here? <a href="<?= Security::e(Security::url('/register')) ?>">Create an account</a>
        </p>
    </div>
</section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
