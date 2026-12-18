<?php
declare(strict_types=1);

$config = require dirname(__DIR__) . '/config/database.php';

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

Security::configureErrorHandling($config['env'] ?? 'production');
Security::applyHeaders();
Security::startSecureSession();

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$baseUrl = preg_replace('#(/public)?/index\.php$#', '', $scriptName);
define('APP_BASE_URL', rtrim((string) $baseUrl, '/'));

$auth = new Auth();
$auth->enforceSessionLifecycle();

$router = new Router();

// Default route
$router->get('/', [ProductController::class, 'index']);

// Auth & User Profile routes
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/profile', [UserController::class, 'showProfile']);
$router->post('/profile/update', [UserController::class, 'updateProfile']);
$router->post('/profile/password', [UserController::class, 'changePassword']);

// Standard Product routes (progressive enhancement fallback)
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

// JSON API routes (consumed by jQuery AJAX)
$router->get('/api/products', [ApiController::class, 'getProducts']);
$router->post('/api/products', [ApiController::class, 'createProduct']);
$router->delete('/api/products/{id}', [ApiController::class, 'deleteProduct']);
$router->get('/api/categories', [ApiController::class, 'getCategories']);

$router->dispatch();
