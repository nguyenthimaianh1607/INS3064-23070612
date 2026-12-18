<?php
/**
 * File: app/core/Router.php
 * Description: Simple front-controller Router that parses the incoming URL/route
 *              and dispatches it to the matching Controller action.
 */

namespace App\Core;

class Router
{
    /** @var array<string, array{0: class-string, 1: string}> */
    private array $routes = [];

    /**
     * Registers a route path and its [ControllerClass, method] handler.
     */
    public function add(string $path, string $controller, string $action): void
    {
        $normalized = $this->normalizePath($path);
        $this->routes[$normalized] = [$controller, $action];
    }

    /**
     * Resolves the current request path and invokes the matched controller method.
     */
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

    /**
     * Determines the requested route from $_GET['route'] or $_SERVER['REQUEST_URI'].
     */
    private function resolvePath(): string
    {
        // Priority 1: Explicit query parameter (e.g., index.php?route=/edit&id=1)
        if (isset($_GET['route']) && is_string($_GET['route']) && $_GET['route'] !== '') {
            return $this->normalizePath($_GET['route']);
        }

        // Priority 2: Clean URL path from REQUEST_URI (e.g., /contacts/edit?id=1)
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        $uriPath = parse_url($requestUri, PHP_URL_PATH) ?: '/';

        // Strip base directory (e.g., /INS3064/contact_manager/public)
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $scriptDir = rtrim($scriptDir, '/');

        if ($scriptDir !== '' && str_starts_with($uriPath, $scriptDir)) {
            $uriPath = substr($uriPath, strlen($scriptDir));
        }

        // Strip /index.php if present in path
        if (str_starts_with($uriPath, '/index.php')) {
            $uriPath = substr($uriPath, strlen('/index.php'));
        }

        return $this->normalizePath($uriPath);
    }

    /**
     * Normalizes a route path to always start with '/' and have no trailing slash (except '/').
     */
    private function normalizePath(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '' ? '/' : $path;
    }

    /**
     * Renders a clean 404 page for unmatched routes.
     */
    private function renderNotFound(string $path): void
    {
        $pageTitle = '404 Not Found';
        $safePath = htmlspecialchars($path, ENT_QUOTES, 'UTF-8');
        $content = <<<HTML
<section class="form-wrapper">
    <div class="card empty-state">
        <h1>404 &mdash; Page Not Found</h1>
        <p>The requested route <strong>{$safePath}</strong> does not exist.</p>
        <a href="index.php?route=/" class="btn btn-primary">&larr; Back to Contacts</a>
    </div>
</section>
HTML;
        require dirname(__DIR__) . '/views/layout.php';
    }
}
