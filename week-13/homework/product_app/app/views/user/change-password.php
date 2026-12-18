<div class="page-heading"><h1>Change password</h1></div>
<section class="panel narrow">
    <?php require dirname(__DIR__) . '/errors.php'; ?>
    <form class="stack" method="post" action="<?= e(url('/change-password')) ?>">
        <?= csrfField() ?>
        <label for="current_password">Current password</label>
        <input id="current_password" name="current_password" type="password" required autocomplete="current-password">
        <label for="new_password">New password <span class="muted">(at least 8 characters)</span></label>
        <input id="new_password" name="new_password" type="password" required minlength="8" autocomplete="new-password">
        <label for="confirm_password">Confirm new password</label>
        <input id="confirm_password" name="confirm_password" type="password" required minlength="8"
               autocomplete="new-password">
        <div class="actions">
            <button class="button primary" type="submit">Save password</button>
            <a class="button secondary" href="<?= e(url('/profile')) ?>">Cancel</a>
        </div>
    </form>
</section>
