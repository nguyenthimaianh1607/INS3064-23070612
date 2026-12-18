<?php
declare(strict_types=1);

// Load application configuration
$config = require dirname(__DIR__) . '/config/database.php';

// Autoload core, models, and controllers
spl_autoload_register(function (string $class): void {
    $baseDir = dirname(__DIR__) . '/app/';
    foreach (['core/', 'models/', 'controllers/'] as $folder) {
        $file = $baseDir . $folder . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

// Configure production-safe error logging and send HTTP security headers on every response
Security::configureErrorHandling($config['env'] ?? 'production');
Security::applyHeaders();
Security::startSecureSession();

// Detect base URL automatically (works under /INS3064/product_app or root)
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$baseUrl = preg_replace('#(/public)?/index\.php$#', '', $scriptName);
define('APP_BASE_URL', rtrim((string) $baseUrl, '/'));

// Enforce session timeout & remember-me auto-login
$auth = new Auth();
$auth->enforceSessionLifecycle();

// Register application routes
$router = new Router();

// Default route
$router->get('/', [ProductController::class, 'index']);

// Auth & Account routes
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/profile', [AuthController::class, 'showProfile']);
$router->post('/profile/update', [AuthController::class, 'updateProfile']);
$router->post('/profile/password', [AuthController::class, 'changePassword']);

// Product CRUD routes
$router->get('/products', [ProductController::class, 'index']);
$router->get('/products/create', [ProductController::class, 'create']);
$router->post('/products/store', [ProductController::class, 'store']);
$router->get('/products/edit', [ProductController::class, 'edit']);
$router->post('/products/update', [ProductController::class, 'update']);
$router->post('/products/delete', [ProductController::class, 'delete']);

// Category CRUD routes
$router->get('/categories', [CategoryController::class, 'index']);
$router->get('/categories/create', [CategoryController::class, 'create']);
$router->post('/categories/store', [CategoryController::class, 'store']);
$router->get('/categories/edit', [CategoryController::class, 'edit']);
$router->post('/categories/update', [CategoryController::class, 'update']);
$router->post('/categories/delete', [CategoryController::class, 'delete']);

$router->dispatch();
