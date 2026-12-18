<?php
/**
 * File: app/core/Router.php
 * Description: Front-controller Router supporting both ?route=... and clean REQUEST_URI paths.
 */

namespace App\Core;

class Router
{
    /** @var array<string, array{0: class-string, 1: string}> */
    private array $routes = [];

    public function add(string $path, string $controller, string $action): void
    {
        $this->routes[$this->normalizePath($path)] = [$controller, $action];
    }

    public function dispatch(): void
    {
        $path = $this->resolvePath();

        if (!isset($this->routes[$path])) {
            http_response_code(404);
            $this->renderNotFound($path);
            return;
        }

        [$controllerClass, $action] = $this->routes[$path];

        if (!class_exists($controllerClass)) {
            http_response_code(500);
            die('Controller not found: ' . htmlspecialchars($controllerClass, ENT_QUOTES, 'UTF-8'));
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $action)) {
            http_response_code(500);
            die('Action not found: ' . htmlspecialchars($action, ENT_QUOTES, 'UTF-8'));
        }

        $controller->$action();
    }

    private function resolvePath(): string
    {
        if (isset($_GET['route']) && is_string($_GET['route']) && $_GET['route'] !== '') {
            return $this->normalizePath($_GET['route']);
        }

        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        $uriPath = parse_url($requestUri, PHP_URL_PATH) ?: '/';

        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $scriptDir = rtrim($scriptDir, '/');

        if ($scriptDir !== '' && str_starts_with($uriPath, $scriptDir)) {
            $uriPath = substr($uriPath, strlen($scriptDir));
        }

        if (str_starts_with($uriPath, '/index.php')) {
            $uriPath = substr($uriPath, strlen('/index.php'));
        }

        return $this->normalizePath($uriPath);
    }

    private function normalizePath(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '' ? '/' : $path;
    }

    private function renderNotFound(string $path): void
    {
        $pageTitle = '404 Not Found';
        $activeNav = '';
        $safePath = htmlspecialchars($path, ENT_QUOTES, 'UTF-8');
        $content = <<<HTML
<section class="form-wrapper">
    <div class="card empty-state">
        <h1>404 &mdash; Page Not Found</h1>
        <p>The requested route <strong>{$safePath}</strong> does not exist.</p>
        <a href="index.php?route=/products" class="btn btn-primary">&larr; Back to Products</a>
    </div>
</section>
HTML;
        require dirname(__DIR__) . '/views/layout.php';
    }
}
