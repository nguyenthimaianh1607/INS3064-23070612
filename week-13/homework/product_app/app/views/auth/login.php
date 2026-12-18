<section class="panel account">
    <h1>Sign in</h1>
    <?php require dirname(__DIR__) . '/errors.php'; ?>
    <form class="stack" method="post" action="<?= e(url('/login')) ?>">
        <?= csrfField() ?>
        <label for="identifier">Username or email</label>
        <input id="identifier" name="identifier" value="<?= e($identifier ?? '') ?>" required
               maxlength="100" autocomplete="username" autocapitalize="none">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password">
        <label class="checkbox"><input name="remember_me" type="checkbox" value="1"
               <?= !empty($remember) ? 'checked' : '' ?>> Remember me for 30 days</label>
        <button class="button primary" type="submit">Sign in</button>
    </form>
    <p class="account-link">New to Product Catalog? <a href="<?= e(url('/register')) ?>">Create an account</a></p>
</section>
