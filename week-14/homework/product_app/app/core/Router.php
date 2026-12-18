<?php

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    /**
     * Resolve the current HTTP request, apply security middleware, and dispatch.
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // Enforce CSRF validation globally on every POST request
        if ($method === 'POST') {
            Csrf::verifyOrAbort();
        }

        $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = defined('APP_BASE_URL') ? APP_BASE_URL : '';

        if ($base !== '' && str_starts_with($uriPath, $base)) {
            $uriPath = substr($uriPath, strlen($base));
        }

        if ($uriPath === '' || $uriPath === '/index.php') {
            $uriPath = '/';
        }

        $uriPath = rtrim($uriPath, '/') ?: '/';

        if (isset($this->routes[$method][$uriPath])) {
            [$controllerClass, $action] = $this->routes[$method][$uriPath];
            $controller = new $controllerClass();
            $controller->$action();
            return;
        }

        http_response_code(404);
        $pageTitle = '404 Not Found';
        require dirname(__DIR__) . '/views/errors/404.php';
    }
}
