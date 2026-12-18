<div class="page-heading"><h1>My profile</h1></div>
<section class="panel narrow">
    <dl class="details">
        <div><dt>Username</dt><dd><?= e($user['username']) ?></dd></div>
        <div><dt>Registered</dt><dd><?= e($user['created_at']) ?></dd></div>
    </dl>
    <?php require dirname(__DIR__) . '/errors.php'; ?>
    <form class="stack" method="post" action="<?= e(url('/profile')) ?>">
        <?= csrfField() ?>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required maxlength="100" autocomplete="email"
               value="<?= e($email ?? $user['email']) ?>">
        <div class="actions">
            <button class="button primary" type="submit">Save email</button>
            <a class="button secondary" href="<?= e(url('/change-password')) ?>">Change password</a>
        </div>
    </form>
</section>
