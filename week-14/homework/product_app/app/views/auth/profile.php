<?php require dirname(__DIR__) . '/layouts/header.php'; ?>

<div class="page-header">
    <div>
        <h1>Account Settings</h1>
        <p class="muted">Update your profile details or rotate your password.</p>
    </div>
</div>

<div class="two-col">
    <!-- Profile Update Form -->
    <section class="card">
        <div class="card-head">
            <h2>Profile Information</h2>
        </div>
        <div class="card-body">
            <form action="<?= Security::e(Security::url('/profile/update')) ?>" method="POST" novalidate>
                <?= Csrf::inputField() ?>

                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        value="<?= Security::e($user['full_name'] ?? '') ?>"
                        required
                        class="<?= isset($profileErrors['full_name']) ? 'is-invalid' : '' ?>"
                    >
                    <?php if (isset($profileErrors['full_name'])): ?>
                        <span class="field-error"><?= Security::e($profileErrors['full_name']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= Security::e($user['email'] ?? '') ?>"
                        required
                        class="<?= isset($profileErrors['email']) ? 'is-invalid' : '' ?>"
                    >
                    <?php if (isset($profileErrors['email'])): ?>
                        <span class="field-error"><?= Security::e($profileErrors['email']) ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary">Save Profile</button>
            </form>
        </div>
    </section>

    <!-- Change Password Form -->
    <section class="card">
        <div class="card-head">
            <h2>Change Password</h2>
        </div>
        <div class="card-body">
            <form action="<?= Security::e(Security::url('/profile/password')) ?>" method="POST" novalidate>
                <?= Csrf::inputField() ?>

                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        required
                        class="<?= isset($passwordErrors['current_password']) ? 'is-invalid' : '' ?>"
                    >
                    <?php if (isset($passwordErrors['current_password'])): ?>
                        <span class="field-error"><?= Security::e($passwordErrors['current_password']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input
                        type="password"
                        id="new_password"
                        name="new_password"
                        minlength="8"
                        required
                        class="<?= isset($passwordErrors['new_password']) ? 'is-invalid' : '' ?>"
                    >
                    <?php if (isset($passwordErrors['new_password'])): ?>
                        <span class="field-error"><?= Security::e($passwordErrors['new_password']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        minlength="8"
                        required
                        class="<?= isset($passwordErrors['confirm_password']) ? 'is-invalid' : '' ?>"
                    >
                    <?php if (isset($passwordErrors['confirm_password'])): ?>
                        <span class="field-error"><?= Security::e($passwordErrors['confirm_password']) ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary">Update Password</button>
            </form>
        </div>
    </section>
</div>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
