<?php
/**
 * File: public/index.php
 * Description: Front Controller — single entry point for the Contact Manager MVC app.
 *              Initializes session, registers PSR-4-style autoloader, defines routes,
 *              and dispatches the incoming request.
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Autoloader mapping App\* namespaces to app/<lowercase-subdir>/<ClassName>.php
 * Example: App\Controllers\ContactController -> app/controllers/ContactController.php
 */
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $parts = explode('\\', $relativeClass);
    $className = array_pop($parts);

    // Lowercase directory segments to match folder names (core, models, controllers)
    $subDir = implode(DIRECTORY_SEPARATOR, array_map('strtolower', $parts));
    $baseDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app';

    $file = $baseDir
        . ($subDir !== '' ? DIRECTORY_SEPARATOR . $subDir : '')
        . DIRECTORY_SEPARATOR . $className . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Controllers\ContactController;
use App\Core\Router;

$router = new Router();

// Primary routes
$router->add('/', ContactController::class, 'index');
$router->add('/create', ContactController::class, 'create');
$router->add('/store', ContactController::class, 'store');
$router->add('/edit', ContactController::class, 'edit');
$router->add('/update', ContactController::class, 'update');
$router->add('/delete', ContactController::class, 'delete');

// Resource-prefixed aliases (e.g., /contacts/edit)
$router->add('/contacts', ContactController::class, 'index');
$router->add('/contacts/create', ContactController::class, 'create');
$router->add('/contacts/store', ContactController::class, 'store');
$router->add('/contacts/edit', ContactController::class, 'edit');
$router->add('/contacts/update', ContactController::class, 'update');
$router->add('/contacts/delete', ContactController::class, 'delete');

$router->dispatch();
