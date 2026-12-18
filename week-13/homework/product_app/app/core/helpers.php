<?php
declare(strict_types=1);

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = '/', array $query = []): string
{
    return APP_BASE_PATH . $path . ($query ? '?' . http_build_query($query) : '');
}

function redirect(string $path): never
{
    header('Location: ' . url($path), true, $_SERVER['REQUEST_METHOD'] === 'POST' ? 303 : 302);
    exit;
}

function render(string $view, string $title, array $data = [], int $status = 200): void
{
    http_response_code($status);
    $user = Auth::user();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    $template = dirname(__DIR__) . '/views/' . $view . '.php';
    extract($data, EXTR_SKIP);
    require dirname(__DIR__) . '/views/layout.php';
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function csrfToken(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function input(array $source, string $key): string
{
    return is_string($source[$key] ?? null) ? $source[$key] : '';
}

function positiveId(string $value): ?int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

function secureRequest(): bool
{
    return getenv('INS3064_FORCE_SECURE_COOKIES') === '1'
        || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
}

function cookieOptions(): array
{
    return [
        'path' => APP_BASE_PATH === '' ? '/' : APP_BASE_PATH . '/',
        'secure' => secureRequest(),
        'httponly' => true,
        'samesite' => 'Lax',
    ];
}

function validPassword(string $password): bool
{
    return mb_strlen($password, 'UTF-8') >= 8
        && strlen($password) <= 72 && !str_contains($password, "\0");
}
