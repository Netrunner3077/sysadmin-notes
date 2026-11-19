<?php

declare(strict_types=1);

namespace App\Core;

use Closure;

final class Router
{
    /** @var array<string, Closure|string> */
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->routes[$path] = Closure::fromCallable($handler);
    }

    public function redirect(string $from, string $to): void
    {
        $this->routes[$from] = $to;
    }

    public function dispatch(string $uri, string $method, callable $notFound): void
    {
        [$requestPath, $query] = explode('?', $uri, 2) + [1 => ''];
        $path = rtrim($requestPath, '/') ?: '/';
        $route = $this->routes[$path] ?? null;

        if ($route === null) {
            http_response_code(404);
            $notFound();
            return;
        }

        if ($method !== 'GET' && $method !== 'HEAD') {
            http_response_code(405);
            header('Allow: GET, HEAD');
            header('Content-Type: text/plain; charset=UTF-8');
            echo 'Метод запроса не поддерживается.';
            return;
        }

        if (is_string($route) || $path !== $requestPath) {
            $destination = is_string($route) ? $route : $path;
            if ($query !== '' && strpbrk($query, "\r\n") === false) {
                $destination .= '?' . $query;
            }
            header('Location: ' . $destination, true, 301);
            return;
        }

        $route();
    }
}
