<?php require dirname(__DIR__) . '/layouts/header.php'; ?>

<section class="auth-card card">
    <div class="card-head">
        <h1>Create Account</h1>
        <p>Register to manage products and categories securely.</p>
    </div>

    <div class="card-body">
        <form action="<?= Security::e(Security::url('/register')) ?>" method="POST" novalidate>
            <?= Csrf::inputField() ?>

            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="<?= Security::e($fullName) ?>"
                    placeholder="Nguyen Thi Mai Anh"
                    required
                    class="<?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                >
                <?php if (isset($errors['full_name'])): ?>
                    <span class="field-error"><?= Security::e($errors['full_name']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= Security::e($email) ?>"
                    placeholder="student@vnu.edu.vn"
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
                    placeholder="Minimum 8 characters"
                    minlength="8"
                    required
                    class="<?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                >
                <?php if (isset($errors['password'])): ?>
                    <span class="field-error"><?= Security::e($errors['password']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Re-enter password"
                    minlength="8"
                    required
                    class="<?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                >
                <?php if (isset($errors['confirm_password'])): ?>
                    <span class="field-error"><?= Security::e($errors['confirm_password']) ?></span>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Create Account</button>
        </form>

        <p class="auth-switch">
            Already have an account? <a href="<?= Security::e(Security::url('/login')) ?>">Sign in</a>
        </p>
    </div>
</section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
