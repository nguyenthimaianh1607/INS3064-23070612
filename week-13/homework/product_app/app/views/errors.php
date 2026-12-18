<?php if (!empty($errors)): ?>
    <ul class="notice error" role="alert">
        <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
