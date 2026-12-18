<?php
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(string $val): string
{
    return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
}

function getPdo(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=127.0.0.1;dbname=auth_demo_db;charset=utf8mb4',
            'root',
            '',
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
        // Seed default admin and regular user if table is empty
        $count = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        if ($count === 0) {
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :p, :r)'
            );
            $stmt->execute([
                ':u' => 'admin',
                ':e' => 'admin@example.com',
                ':p' => password_hash('Admin123!', PASSWORD_DEFAULT),
                ':r' => 'admin',
            ]);
            $stmt->execute([
                ':u' => 'student',
                ':e' => 'student@example.com',
                ':p' => password_hash('Student123!', PASSWORD_DEFAULT),
                ':r' => 'user',
            ]);
        }
    }
    return $pdo;
}

// Exercise B: Auto-login via secure remember_me cookie
if (empty($_SESSION['user']) && !empty($_COOKIE['remember_me'])) {
    try {
        $tokenHash = hash('sha256', (string) $_COOKIE['remember_me']);
        $stmt = getPdo()->prepare(
            'SELECT id, username, email, role FROM users WHERE remember_token = :t LIMIT 1'
        );
        $stmt->execute([':t' => $tokenHash]);
        $found = $stmt->fetch();
        if ($found) {
            session_regenerate_id(true);
            $_SESSION['user'] = $found;
        }
    } catch (PDOException $ex) {
        // Ignore auto-login failure if DB is not initialized yet
    }
}

function requireLogin(): void
{
    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}

// Exercise C: Role-Based Access Control helper
function requireRole(string $role): void
{
    requireLogin();
    if (($_SESSION['user']['role'] ?? 'user') !== $role) {
        header('Location: unauthorized.php');
        exit;
    }
}
