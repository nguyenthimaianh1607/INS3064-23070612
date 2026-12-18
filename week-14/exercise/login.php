<?php
require_once __DIR__ . '/config.php';

$error = '';
$username = '';
$_SESSION['login_attempts'] = $_SESSION['login_attempts'] ?? 0;
$_SESSION['lock_until']     = $_SESSION['lock_until'] ?? 0;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!verifyCsrf()) {
        $error = 'Invalid CSRF token.';
    } elseif (time() < $_SESSION['lock_until']) {
        $wait = $_SESSION['lock_until'] - time();
        $error = "Too many failed attempts. Please wait {$wait} seconds.";
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        try {
            $stmt = getPdo()->prepare('SELECT id, username, email, password_hash FROM users WHERE username = :u LIMIT 1');
            $stmt->execute([':u' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['login_attempts'] = 0;
                $_SESSION['user'] = [
                    'id'       => $user['id'],
                    'username' => $user['username'],
                    'email'    => $user['email'],
                ];
                header('Location: dashboard.php');
                exit;
            }
            $_SESSION['login_attempts']++;
            if ($_SESSION['login_attempts'] >= 5) {
                $_SESSION['lock_until'] = time() + 60;
                $_SESSION['login_attempts'] = 0;
            }
            $error = 'Invalid username or password.';
        } catch (PDOException $ex) {
            $error = 'Service temporarily unavailable. Please import setup.sql first.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Login — Session 14</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; background: #f4f6f9; max-width: 460px; margin: 48px auto; padding: 0 16px; }
        .card { background: #fff; padding: 26px; border-radius: 10px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.08); }
        label { display: block; font-weight: 600; margin: 12px 0 4px; }
        input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        button { margin-top: 16px; width: 100%; padding: 11px; background: #2563eb; color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; }
        .err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        .ok  { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Secure Login</h1>
        <?php if (isset($_GET['registered'])): ?><div class="ok">Registration successful. Please sign in.</div><?php endif; ?>
        <?php if ($error !== ''): ?><div class="err"><?php echo e($error); ?></div><?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
            <label>Username</label><input type="text" name="username" value="<?php echo e($username); ?>" required>
            <label>Password</label><input type="password" name="password" required>
            <button type="submit">Sign In</button>
        </form>
        <p style="text-align:center;margin-top:14px;"><a href="register.php">Create a new account</a></p>
    </div>
</body>
</html>
