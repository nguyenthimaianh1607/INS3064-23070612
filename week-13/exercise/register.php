<?php
require_once __DIR__ . '/config.php';

$errors = [];
$username = $email = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
        $errors[] = 'Invalid form token.';
    }
    $username = trim((string) ($_POST['username'] ?? ''));
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (strlen($username) < 3) $errors[] = 'Username must be at least 3 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';

    if (empty($errors)) {
        try {
            $stmt = getPdo()->prepare(
                'INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :p, "user")'
            );
            $stmt->execute([
                ':u' => $username,
                ':e' => $email,
                ':p' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            header('Location: login.php?registered=1');
            exit;
        } catch (PDOException $ex) {
            $errors[] = 'Username or email is already registered.';
        }
    }
}

$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h1>Create Account</h1>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error"><?php echo e(implode(' ', $errors)); ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
        <div class="form-group"><label>Username</label><input type="text" name="username" value="<?php echo e($username); ?>" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo e($email); ?>" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
        <button type="submit" class="btn">Register</button>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
