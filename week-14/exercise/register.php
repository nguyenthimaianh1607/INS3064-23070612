<?php
require_once __DIR__ . '/config.php';

$errors = [];
$username = $email = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!verifyCsrf()) {
        $errors[] = 'Invalid CSRF token.';
    }
    $username = trim((string) ($_POST['username'] ?? ''));
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
        $errors[] = 'Username must be 3-30 alphanumeric/underscore characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }

    if (empty($errors)) {
        try {
            $stmt = getPdo()->prepare(
                'INSERT INTO users (username, email, password_hash) VALUES (:u, :e, :p)'
            );
            $stmt->execute([
                ':u' => $username,
                ':e' => $email,
                ':p' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            header('Location: login.php?registered=1');
            exit;
        } catch (PDOException $ex) {
            $errors[] = 'Unable to register with those details.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Register — Session 14</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; background: #f4f6f9; max-width: 460px; margin: 48px auto; padding: 0 16px; }
        .card { background: #fff; padding: 26px; border-radius: 10px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.08); }
        label { display: block; font-weight: 600; margin: 12px 0 4px; }
        input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        button { margin-top: 16px; width: 100%; padding: 11px; background: #2563eb; color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; }
        .err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Secure Registration</h1>
        <?php if (!empty($errors)): ?><div class="err"><?php echo e(implode(' ', $errors)); ?></div><?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
            <label>Username</label><input type="text" name="username" value="<?php echo e($username); ?>" required>
            <label>Email</label><input type="email" name="email" value="<?php echo e($email); ?>" required>
            <label>Password (min 8 chars)</label><input type="password" name="password" required>
            <button type="submit">Create Account</button>
        </form>
        <p style="text-align:center;margin-top:14px;"><a href="login.php">Already have an account? Login</a></p>
    </div>
</body>
</html>
