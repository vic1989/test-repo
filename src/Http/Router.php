<?php

declare(strict_types=1);

namespace App\Http;

final class Router
{
    private array $routes = [];

    /**
     * Registers a route
     */
    public function get(string $pattern, callable $handler): void
    {
        $this->routes[$pattern] = $handler;
    }

    /**
     * Runs the handler that matches the request path
     */
    public function dispatch(string $uri): string
    {
        $path = rtrim((string) parse_url($uri, PHP_URL_PATH), '/') ?: '/';

        foreach ($this->routes as $pattern => $handler) {
            if (preg_match('#^' . $pattern . '$#', $path, $matches)) {
                return $handler(...array_map('intval', array_slice($matches, 1)));
            }
        }

        throw new NotFoundException();
    }
}
