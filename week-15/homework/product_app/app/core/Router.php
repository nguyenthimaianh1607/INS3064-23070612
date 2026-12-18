<?php

class Router
{
    private array $routes = [];

    public function get(string $pattern, array $handler): void
    {
        $this->addRoute('GET', $pattern, $handler);
    }

    public function post(string $pattern, array $handler): void
    {
        $this->addRoute('POST', $pattern, $handler);
    }

    public function delete(string $pattern, array $handler): void
    {
        $this->addRoute('DELETE', $pattern, $handler);
    }

    private function addRoute(string $method, string $pattern, array $handler): void
    {
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
        $this->routes[$method][] = [
            'pattern' => $pattern,
            'regex'   => '#^' . $regex . '$#',
            'handler' => $handler,
        ];
    }

    /**
     * Resolve HTTP method (supporting _method=DELETE override), enforce CSRF, and dispatch.
     */
    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if ($method === 'POST' && !empty($_POST['_method'])) {
            $override = strtoupper((string) $_POST['_method']);
            if (in_array($override, ['DELETE', 'PUT', 'PATCH'], true)) {
                $method = $override;
            }
        }

        // Enforce CSRF verification on all state-changing requests
        if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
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

        foreach ($this->routes[$method] ?? [] as $route) {
            if (preg_match($route['regex'], $uriPath, $matches)) {
                [$controllerClass, $action] = $route['handler'];
                $params = array_filter($matches, fn($k) => !is_int($k), ARRAY_FILTER_USE_KEY);
                $controller = new $controllerClass();
                call_user_func_array([$controller, $action], array_values($params));
                return;
            }
        }

        if (Security::isAjaxRequest()) {
            Security::jsonResponse([
                'success' => false,
                'errors'  => [],
                'message' => 'API endpoint not found.',
            ], 404);
        }

        http_response_code(404);
        Security::render('errors/404', ['pageTitle' => '404 Not Found']);
    }
}
