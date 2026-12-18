<?php
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$username = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
        $error = 'Invalid form token.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $remember = !empty($_POST['remember']);

        try {
            $pdo  = getPdo();
            $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :u LIMIT 1');
            $stmt->execute([':u' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id'       => $user['id'],
                    'username' => $user['username'],
                    'email'    => $user['email'],
                    'role'     => $user['role'],
                ];

                if ($remember) {
                    $rawToken = bin2hex(random_bytes(32));
                    $upd = $pdo->prepare('UPDATE users SET remember_token = :t WHERE id = :id');
                    $upd->execute([':t' => hash('sha256', $rawToken), ':id' => $user['id']]);
                    setcookie('remember_me', $rawToken, [
                        'expires'  => time() + 60 * 60 * 24 * 30,
                        'path'     => '/',
                        'httponly' => true,
                        'samesite' => 'Lax',
                    ]);
                }

                header('Location: dashboard.php');
                exit;
            }
            $error = 'Invalid username or password.';
        } catch (PDOException $ex) {
            $error = 'Database error. Please import setup.sql first.';
        }
    }
}

$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h1>Sign In</h1>
    <p style="color:#64748b;font-size:0.88rem;">Demo accounts: <code>admin / Admin123!</code> (admin) or <code>student / Student123!</code> (user)</p>
    <?php if (isset($_GET['registered'])): ?>
        <div class="alert alert-success">Account created. You may now sign in.</div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?php echo e($error); ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
        <div class="form-group"><label>Username</label><input type="text" name="username" value="<?php echo e($username); ?>" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
        <div class="form-group">
            <label style="font-weight:normal;">
                <input type="checkbox" name="remember" value="1"> Remember me for 30 days
            </label>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
