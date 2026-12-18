<?php

class Csrf
{
    private const SESSION_KEY = 'csrf_token';

    public static function token(): string
    {
        if (empty($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::SESSION_KEY];
    }

    public static function inputField(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . Security::e(self::token()) . '">';
    }

    public static function validate(?string $submittedToken): bool
    {
        if (empty($submittedToken) || empty($_SESSION[self::SESSION_KEY])) {
            return false;
        }
        return hash_equals($_SESSION[self::SESSION_KEY], $submittedToken);
    }

    /**
     * Validate CSRF on state-changing HTTP methods (POST, PUT, PATCH, DELETE).
     * Returns JSON 403 for AJAX/API requests or HTML 403 for standard browser requests.
     */
    public static function verifyOrAbort(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if (!in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return;
        }

        $submitted = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;

        if (!self::validate(is_string($submitted) ? $submitted : null)) {
            if (Security::isAjaxRequest()) {
                Security::jsonResponse([
                    'success' => false,
                    'errors'  => ['csrf' => 'Invalid or missing CSRF token.'],
                    'message' => 'Security token mismatch. Please refresh the page and try again.',
                ], 403);
            }

            http_response_code(403);
            Security::render('errors/403', [
                'pageTitle'    => '403 Forbidden',
                'errorMessage' => 'Invalid or missing CSRF security token. Your request was rejected.',
            ]);
            exit;
        }
    }

    public static function regenerate(): void
    {
        $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
    }
}
