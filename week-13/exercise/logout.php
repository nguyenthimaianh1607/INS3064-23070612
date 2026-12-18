<?php
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user']['id'])) {
    try {
        $stmt = getPdo()->prepare('UPDATE users SET remember_token = NULL WHERE id = :id');
        $stmt->execute([':id' => (int) $_SESSION['user']['id']]);
    } catch (PDOException $ex) {
    }
}

setcookie('remember_me', '', [
    'expires'  => time() - 3600,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;
