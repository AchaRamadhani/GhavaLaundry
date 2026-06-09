<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $page, array $handler): void
    {
        $this->routes['GET'][$page] = $handler;
    }

    public function post(string $page, array $handler): void
    {
        $this->routes['POST'][$page] = $handler;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $page = $_GET['page'] ?? (is_admin() ? 'dashboard' : 'home');
        $handler = $this->routes[$method][$page] ?? $this->routes['GET']['home'];

        [$class, $action] = $handler;
        (new $class())->{$action}();
    }
}
