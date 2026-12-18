<?php

class Auth
{
    private const REMEMBER_COOKIE = 'pms_remember';
    private const REMEMBER_DAYS = 14;

    private RateLimiter $rateLimiter;
    private User $userModel;
    private int $sessionTimeout;

    public function __construct()
    {
        $config = require dirname(__DIR__, 2) . '/config/database.php';
        $this->rateLimiter = new RateLimiter(5, 900);
        $this->userModel = new User();
        $this->sessionTimeout = (int) ($config['session_timeout'] ?? 1800);
    }

    /**
     * Check session timeout and restore session from remember-me cookie if valid.
     */
    public function enforceSessionLifecycle(): void
    {
        if (isset($_SESSION['user_id'])) {
            $lastActivity = (int) ($_SESSION['last_activity'] ?? 0);
            if ($lastActivity > 0 && (time() - $lastActivity) > $this->sessionTimeout) {
                $this->logout();
                $_SESSION['flash_error'] = 'Your session expired due to inactivity. Please log in again.';
                return;
            }
            $_SESSION['last_activity'] = time();
            return;
        }

        // Attempt auto-login via hashed remember-me token
        if (!empty($_COOKIE[self::REMEMBER_COOKIE])) {
            $rawToken = $_COOKIE[self::REMEMBER_COOKIE];
            $tokenHash = hash('sha256', $rawToken);
            $record = $this->userModel->findByRememberToken($tokenHash);

            if ($record && hash_equals($record['token_hash'], $tokenHash)) {
                $this->establishSession($record);
            } else {
                $this->clearRememberCookie();
            }
        }
    }

    /**
     * Attempt login with rate-limiting and constant-time password verification.
     *
     * @return array{ok: bool, error?: string}
     */
    public function attemptLogin(string $email, string $password, bool $remember = false): array
    {
        $ip = $this->rateLimiter->getClientIp();

        if ($this->rateLimiter->isBlocked($ip)) {
            $minutes = $this->rateLimiter->getRemainingMinutes($ip);
            return [
                'ok'    => false,
                'error' => "Too many login attempts. Please try again in {$minutes} minute(s).",
            ];
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->rateLimiter->recordFailure($ip);

            if ($this->rateLimiter->isBlocked($ip)) {
                $minutes = $this->rateLimiter->getRemainingMinutes($ip);
                return [
                    'ok'    => false,
                    'error' => "Too many login attempts. Please try again in {$minutes} minute(s).",
                ];
            }

            $remaining = $this->rateLimiter->getRemainingAttempts($ip);
            return [
                'ok'    => false,
                'error' => "Invalid email or password. ({$remaining} attempt(s) remaining before temporary lockout.)",
            ];
        }

        // Successful login: reset rate limiter and regenerate session ID
        $this->rateLimiter->clear($ip);
        $this->establishSession($user);

        if ($remember) {
            $this->issueRememberToken((int) $user['id']);
        }

        return ['ok' => true];
    }

    /**
     * Populate authenticated session state and rotate session & CSRF tokens.
     */
    private function establishSession(array $user): void
    {
        session_regenerate_id(true);
        Csrf::regenerate();

        $_SESSION['user_id']       = (int) $user['id'];
        $_SESSION['user_name']     = $user['full_name'];
        $_SESSION['user_email']    = $user['email'];
        $_SESSION['user_role']     = $user['role'] ?? 'user';
        $_SESSION['last_activity'] = time();
    }

    /**
     * Create a remember-me cookie and store only its SHA-256 hash in the database.
     */
    private function issueRememberToken(int $userId): void
    {
        $rawToken = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);
        $expiresAt = date('Y-m-d H:i:s', time() + (self::REMEMBER_DAYS * 86400));

        $this->userModel->saveRememberToken($userId, $tokenHash, $expiresAt);

        $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        setcookie(self::REMEMBER_COOKIE, $rawToken, [
            'expires'  => time() + (self::REMEMBER_DAYS * 86400),
            'path'     => '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    /**
     * Clear the remember-me cookie.
     */
    private function clearRememberCookie(): void
    {
        $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        setcookie(self::REMEMBER_COOKIE, '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    /**
     * Check whether a user is logged in.
     */
    public static function check(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    /**
     * Return the currently authenticated user summary from session.
     */
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        return [
            'id'    => $_SESSION['user_id'],
            'name'  => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role'  => $_SESSION['user_role'],
        ];
    }

    /**
     * Redirect unauthenticated users to the login page.
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            $_SESSION['flash_error'] = 'Please log in to continue.';
            header('Location: ' . Security::url('/login'));
            exit;
        }
    }

    /**
     * Destroy session and revoke any remember-me token.
     */
    public function logout(): void
    {
        if (!empty($_COOKIE[self::REMEMBER_COOKIE])) {
            $tokenHash = hash('sha256', $_COOKIE[self::REMEMBER_COOKIE]);
            $this->userModel->clearRememberToken($tokenHash);
            $this->clearRememberCookie();
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        Security::startSecureSession();
        Csrf::regenerate();
    }
}
