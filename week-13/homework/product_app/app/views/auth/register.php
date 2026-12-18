<section class="panel account">
    <h1>Create account</h1>
    <?php require dirname(__DIR__) . '/errors.php'; ?>
    <form class="stack" method="post" action="<?= e(url('/register')) ?>">
        <?= csrfField() ?>
        <label for="username">Username</label>
        <input id="username" name="username" value="<?= e($username ?? '') ?>" required maxlength="50"
               pattern="[a-zA-Z0-9_.\-]{1,50}" autocomplete="username" autocapitalize="none">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= e($email ?? '') ?>" required maxlength="100"
               autocomplete="email">
        <label for="password">Password <span class="muted">(at least 8 characters)</span></label>
        <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
        <label for="confirm_password">Confirm password</label>
        <input id="confirm_password" name="confirm_password" type="password" required minlength="8"
               autocomplete="new-password">
        <button class="button primary" type="submit">Create account</button>
    </form>
    <p class="account-link">Already have an account? <a href="<?= e(url('/login')) ?>">Sign in</a></p>
</section>
