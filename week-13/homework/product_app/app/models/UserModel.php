<?php
declare(strict_types=1);

final class UserModel
{
    public static function create(string $username, string $email, string $passwordHash): void
    {
        Database::run('INSERT INTO users (username, email, password) VALUES (?, ?, ?)', [
            $username, $email, $passwordHash,
        ]);
    }

    public static function find(int $id): ?array
    {
        return Database::run('SELECT * FROM users WHERE id = ?', [$id])->fetch() ?: null;
    }

    public static function findByUsername(string $username): ?array
    {
        return Database::run('SELECT * FROM users WHERE username = ?', [$username])->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        return Database::run('SELECT * FROM users WHERE email = ?', [$email])->fetch() ?: null;
    }

    public static function updateEmail(int $id, string $email): void
    {
        Database::run('UPDATE users SET email = ? WHERE id = ?', [$email, $id]);
    }

    public static function updatePassword(int $id, string $oldHash, string $newHash): bool
    {
        return Database::run(
            'UPDATE users SET password = ?, remember_token = NULL, remember_expires_at = NULL
             WHERE id = ? AND password = ?',
            [$newHash, $id, $oldHash]
        )->rowCount() === 1;
    }

    public static function setRememberToken(int $id, string $hash, string $expires): void
    {
        Database::run('UPDATE users SET remember_token = ?, remember_expires_at = ? WHERE id = ?',
            [$hash, $expires, $id]);
    }

    public static function clearRememberToken(int $id, string $hash): void
    {
        Database::run('UPDATE users SET remember_token = NULL, remember_expires_at = NULL
                       WHERE id = ? AND remember_token = ?', [$id, $hash]);
    }
}
