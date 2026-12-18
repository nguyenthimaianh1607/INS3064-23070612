<?php
declare(strict_types=1);

final class Router
{
    private array $routes = [];

    public function add(string $method, string $path, callable $handler, string $access = 'protected'): void
    {
        $this->routes[] = [$method, '~^' . $path . '$~D', $handler, $access];
    }

    public function dispatch(string $method, string $path): void
    {
        $allowed = [];
        foreach ($this->routes as [$verb, $pattern, $handler, $access]) {
            if (!preg_match($pattern, $path, $matches)) {
                continue;
            }
            if ($method !== $verb && !($method === 'HEAD' && $verb === 'GET')) {
                $allowed[] = $verb;
                continue;
            }
            if ($access === 'protected' && !Auth::check()) {
                redirect('/login');
            }
            if ($access === 'guest' && Auth::check()) {
                redirect('/products');
            }
            if ($method === 'POST' && !hash_equals(csrfToken(), input($_POST, 'csrf'))) {
                render('error', 'Form expired', [
                    'message' => 'Reload the form and try again. For an image upload, select the file again.',
                ], 403);
                return;
            }
            $handler(...array_slice($matches, 1));
            return;
        }
        if ($allowed) {
            header('Allow: ' . implode(', ', array_unique($allowed)));
            render('error', 'Method not allowed', ['message' => 'This action requires a form submission.'], 405);
            return;
        }
        render('error', 'Page not found', ['message' => 'The requested page could not be found.'], 404);
    }
}
