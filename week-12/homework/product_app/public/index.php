<?php
/**
 * File: public/index.php
 * Description: Front controller for the Product Management System.
 *              Registers PSR-4-style autoloading and routes for Categories & Products.
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $parts = explode('\\', $relativeClass);
    $className = array_pop($parts);

    $subDir  = implode(DIRECTORY_SEPARATOR, array_map('strtolower', $parts));
    $baseDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app';

    $file = $baseDir
        . ($subDir !== '' ? DIRECTORY_SEPARATOR . $subDir : '')
        . DIRECTORY_SEPARATOR . $className . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Core\Router;

$router = new Router();

// Default home route -> Product List
$router->add('/', ProductController::class, 'index');

// Product routes
$router->add('/products', ProductController::class, 'index');
$router->add('/products/show', ProductController::class, 'show');
$router->add('/products/create', ProductController::class, 'create');
$router->add('/products/store', ProductController::class, 'store');
$router->add('/products/edit', ProductController::class, 'edit');
$router->add('/products/update', ProductController::class, 'update');
$router->add('/products/delete', ProductController::class, 'delete');

// Category routes
$router->add('/categories', CategoryController::class, 'index');
$router->add('/categories/create', CategoryController::class, 'create');
$router->add('/categories/store', CategoryController::class, 'store');
$router->add('/categories/edit', CategoryController::class, 'edit');
$router->add('/categories/update', CategoryController::class, 'update');
$router->add('/categories/delete', CategoryController::class, 'delete');

$router->dispatch();
