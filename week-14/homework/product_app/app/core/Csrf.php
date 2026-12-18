<?php

class Csrf
{
    private const SESSION_KEY = 'csrf_token';

    /**
     * Return the current session CSRF token, generating one if needed.
     */
    public static function token(): string
    {
        if (empty($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::SESSION_KEY];
    }

    /**
     * Render a hidden input field containing the CSRF token.
     */
    public static function inputField(): string
    {
        $token = Security::e(self::token());
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    /**
     * Validate a submitted token against the session token using hash_equals().
     */
    public static function validate(?string $submittedToken): bool
    {
        if (empty($submittedToken) || empty($_SESSION[self::SESSION_KEY])) {
            return false;
        }

        return hash_equals($_SESSION[self::SESSION_KEY], $submittedToken);
    }

    /**
     * Verify CSRF token on POST requests; abort with HTTP 403 if missing or invalid.
     */
    public static function verifyOrAbort(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            return;
        }

        $submitted = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;

        if (!self::validate(is_string($submitted) ? $submitted : null)) {
            http_response_code(403);
            $pageTitle = '403 Forbidden';
            $errorMessage = 'Invalid or missing CSRF security token. Your request was rejected to protect your session.';
            require dirname(__DIR__) . '/views/errors/403.php';
            exit;
        }
    }

    /**
     * Rotate the CSRF token (e.g., after login or password change).
     */
    public static function regenerate(): void
    {
        $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
    }
}
