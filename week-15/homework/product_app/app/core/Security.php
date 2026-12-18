<?php

class Security
{
    /**
     * Send HTTP security headers on every response.
     * CSP permits jQuery CDN (code.jquery.com) alongside self and jsdelivr.
     */
    public static function applyHeaders(): void
    {
        if (headers_sent()) {
            return;
        }

        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; script-src 'self' https://code.jquery.com https://cdn.jsdelivr.net");
    }

    /**
     * Configure error logging and hide raw errors in production.
     */
    public static function configureErrorHandling(string $env): void
    {
        $logFile = dirname(__DIR__, 2) . '/storage/logs/app_errors.log';
        ini_set('log_errors', '1');
        ini_set('error_log', $logFile);

        if ($env === 'production') {
            ini_set('display_errors', '0');
            ini_set('display_startup_errors', '0');
            error_reporting(E_ALL);
        } else {
            ini_set('display_errors', '1');
            error_reporting(E_ALL);
        }
    }

    /**
     * Start a hardened PHP session.
     */
    public static function startSecureSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        ini_set('session.use_strict_mode', '1');
        session_start();
    }

    /**
     * Detect whether the current request is an AJAX / JSON API request.
     */
    public static function isAjaxRequest(): bool
    {
        $requestedWith = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '');
        if ($requestedWith === 'xmlhttprequest') {
            return true;
        }

        $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = defined('APP_BASE_URL') ? APP_BASE_URL : '';
        if ($base !== '' && str_starts_with($uriPath, $base)) {
            $uriPath = substr($uriPath, strlen($base));
        }

        return str_starts_with($uriPath, '/api/');
    }

    /**
     * Send a JSON response with proper headers and status code.
     */
    public static function jsonResponse(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /**
     * Escape dynamic output to prevent XSS.
     */
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Render a view inside the shared layout.php wrapper.
     */
    public static function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewPath = dirname(__DIR__) . '/views/' . ltrim($view, '/') . '.php';
        require dirname(__DIR__) . '/views/layout.php';
    }

    /**
     * Build an application URL relative to APP_BASE_URL.
     */
    public static function url(string $path = '/'): string
    {
        $base = defined('APP_BASE_URL') ? APP_BASE_URL : '';
        return $base . '/' . ltrim($path, '/');
    }

    /**
     * Build a public asset or upload URL.
     */
    public static function asset(string $path): string
    {
        $base = defined('APP_BASE_URL') ? APP_BASE_URL : '';
        return $base . '/' . ltrim($path, '/');
    }
}
