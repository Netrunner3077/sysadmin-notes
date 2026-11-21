<?php

declare(strict_types=1);

namespace App\Core;

use Closure;

final class Router
{
    /** @var array<string, array<string, Closure|string>> */
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function add(string $method, string $path, callable $handler): void
    {
        $this->routes[$method][$path] = Closure::fromCallable($handler);
    }

    public function redirect(string $from, string $to): void
    {
        $this->routes['GET'][$from] = $to;
    }

    public function dispatch(string $uri, string $method, callable $notFound): void
    {
        [$requestPath, $query] = explode('?', $uri, 2) + [1 => ''];
        $path = rtrim($requestPath, '/') ?: '/';
        $route = $this->routes[$method][$path] ?? null;
        if ($method === 'HEAD' && $route === null) {
            $route = $this->routes['GET'][$path] ?? null;
        }

        if ($route === null) {
            http_response_code(404);
            $notFound();
            return;
        }

        $canonicalRedirect = ($method === 'GET' || $method === 'HEAD') && $path !== $requestPath;
        if (is_string($route) || $canonicalRedirect) {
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
