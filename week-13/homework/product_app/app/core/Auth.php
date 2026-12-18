<?php
declare(strict_types=1);

final class Auth
{
    private const REMEMBER_SECONDS = 30 * 86400;
    private const IDLE_SECONDS = 1800;
    private static ?array $current = null;
    private static bool $resolved = false;

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION = [
            'user_id' => (int) $user['id'],
            'username' => $user['username'],
            'password_stamp' => hash('sha256', $user['password']),
            'last_active' => time(),
        ];
        self::$current = $user;
        self::$resolved = true;
    }

    public static function logout(): void
    {
        $user = self::user();
        if ($user !== null && is_string($user['remember_token'])) {
            UserModel::clearRememberToken((int) $user['id'], $user['remember_token']);
        }
        self::forgetRememberCookie();
        $_SESSION = [];
        setcookie(session_name(), '', ['expires' => 1] + cookieOptions());
        session_destroy();
        self::$current = null;
        self::$resolved = true;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function user(): ?array
    {
        if (self::$resolved) {
            return self::$current;
        }
        self::$resolved = true;
        if (isset($_SESSION['user_id'])) {
            $user = UserModel::find((int) $_SESSION['user_id']);
            if ($user !== null
                && time() - (int) ($_SESSION['last_active'] ?? 0) <= self::IDLE_SECONDS
                && hash_equals(hash('sha256', $user['password']), $_SESSION['password_stamp'] ?? '')) {
                $_SESSION['last_active'] = time();
                return self::$current = $user;
            }
            $_SESSION = [];
            session_regenerate_id(true);
        }
        return self::validateRememberMe();
    }

    public static function rememberMe(array $user): void
    {
        $token = bin2hex(random_bytes(32));
        $expires = time() + self::REMEMBER_SECONDS;
        UserModel::setRememberToken((int) $user['id'], hash('sha256', $token),
            gmdate('Y-m-d H:i:s', $expires));
        setcookie('remember_me', $user['id'] . '.' . $token, ['expires' => $expires] + cookieOptions());
    }

    public static function validateRememberMe(): ?array
    {
        $cookie = input($_COOKIE, 'remember_me');
        if ($cookie === '') {
            return null;
        }
        $parts = self::rememberParts($cookie);
        $user = $parts === null ? null : UserModel::find($parts[0]);
        if ($user !== null && is_string($user['remember_token'])
            && $user['remember_expires_at'] > gmdate('Y-m-d H:i:s')
            && hash_equals($user['remember_token'], $parts[1])) {
            self::login($user);
            return $user;
        }
        self::forgetRememberCookie();
        return null;
    }

    public static function clearBrowserRememberMe(): void
    {
        $parts = self::rememberParts(input($_COOKIE, 'remember_me'));
        if ($parts !== null) {
            UserModel::clearRememberToken($parts[0], $parts[1]);
        }
        self::forgetRememberCookie();
    }

    public static function forgetRememberCookie(): void
    {
        setcookie('remember_me', '', ['expires' => 1] + cookieOptions());
        unset($_COOKIE['remember_me']);
    }

    private static function rememberParts(string $cookie): ?array
    {
        if (!preg_match('/^([1-9][0-9]{0,9})\.([a-f0-9]{64})$/D', $cookie, $matches)) {
            return null;
        }
        return [(int) $matches[1], hash('sha256', $matches[2])];
    }
}
