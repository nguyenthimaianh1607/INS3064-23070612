<?php

class Security
{
    /**
     * Send required HTTP security headers on every response.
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
        header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; script-src 'self' https://cdn.jsdelivr.net");
    }

    /**
     * Configure error display based on environment (Off in production).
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
     * Start a hardened PHP session with secure cookie flags.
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
     * Escape any dynamic output to prevent XSS attacks.
     */
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Build an application URL relative to the detected base path.
     */
    public static function url(string $path = '/'): string
    {
        $base = defined('APP_BASE_URL') ? APP_BASE_URL : '';
        $cleanPath = '/' . ltrim($path, '/');
        return $base . $cleanPath;
    }

    /**
     * Build a static asset or upload URL.
     */
    public static function asset(string $path): string
    {
        $base = defined('APP_BASE_URL') ? APP_BASE_URL : '';
        return $base . '/' . ltrim($path, '/');
    }
}
