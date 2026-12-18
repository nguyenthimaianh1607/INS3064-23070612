<?php
declare(strict_types=1);

$base = getenv('INS3064_APP_BASE');
if ($base === false) {
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $base = PHP_SAPI === 'cli-server' ? '' : preg_replace('~/(?:public/)?index\.php$~', '', $script);
}
define('APP_BASE_PATH', rtrim($base, '/'));

spl_autoload_register(static function (string $class): void {
    foreach (['core', 'controllers', 'models'] as $directory) {
        $path = dirname(__DIR__) . '/app/' . $directory . '/' . $class . '.php';
        if (is_file($path)) {
            require $path;
            return;
        }
    }
});
require dirname(__DIR__) . '/app/core/helpers.php';

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (APP_BASE_PATH !== '' && $requestPath !== APP_BASE_PATH
    && !str_starts_with($requestPath, APP_BASE_PATH . '/')) {
    http_response_code(404);
    exit;
}
$path = rtrim(substr($requestPath, strlen(APP_BASE_PATH)), '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
if ($path === '/assets/style.css' && in_array($method, ['GET', 'HEAD'], true)) {
    header('Content-Type: text/css; charset=UTF-8');
    readfile(__DIR__ . '/css/style.css');
    exit;
}

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('INS3064SESSID');
session_set_cookie_params(['lifetime' => 0] + cookieOptions());
session_start();
header('Cache-Control: no-store');

$router = new Router();
$auth = new AuthController();
$user = new UserController();
$products = new ProductController();
$categories = new CategoryController();
$id = '([1-9][0-9]{0,9})';

$router->add('GET', '/', static fn() => redirect('/products'));
$router->add('GET', '/login', [$auth, 'login'], 'guest');
$router->add('POST', '/login', [$auth, 'authenticate'], 'guest');
$router->add('GET', '/register', [$auth, 'register'], 'guest');
$router->add('POST', '/register', [$auth, 'store'], 'guest');
$router->add('POST', '/logout', [$auth, 'logout']);
$router->add('GET', '/profile', [$user, 'profile']);
$router->add('POST', '/profile', [$user, 'updateEmail']);
$router->add('GET', '/change-password', [$user, 'changePassword']);
$router->add('POST', '/change-password', [$user, 'updatePassword']);

$router->add('GET', '/products', [$products, 'index']);
$router->add('GET', '/products/create', [$products, 'create']);
$router->add('POST', '/products', [$products, 'store']);
$router->add('GET', '/products/' . $id, [$products, 'show']);
$router->add('GET', '/products/' . $id . '/edit', [$products, 'edit']);
$router->add('POST', '/products/' . $id, [$products, 'update']);
$router->add('POST', '/products/' . $id . '/delete', [$products, 'delete']);
$router->add('GET', '/photos/([A-Za-z0-9_-]+\.(?:[Jj][Pp][Ee]?[Gg]|[Pp][Nn][Gg]|[Gg][Ii][Ff]))',
    [$products, 'image']);

$router->add('GET', '/categories', [$categories, 'index']);
$router->add('GET', '/categories/create', [$categories, 'create']);
$router->add('POST', '/categories', [$categories, 'store']);
$router->add('GET', '/categories/' . $id . '/edit', [$categories, 'edit']);
$router->add('POST', '/categories/' . $id, [$categories, 'update']);
$router->add('POST', '/categories/' . $id . '/delete', [$categories, 'delete']);

try {
    $router->dispatch($method, $path);
} catch (Throwable $exception) {
    error_log((string) $exception);
    render('error', 'Application unavailable', [
        'message' => 'Check that the database is running and that the configuration matches the imported schema.',
    ], 500);
}
