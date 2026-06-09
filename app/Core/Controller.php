<?php

namespace App\Core;

class Controller
{
    protected function view(string $view, array $data = [], ?string $layout = null): void
    {
        View::render($view, $data, $layout);
    }

    protected function redirect(string $page, array $params = []): void
    {
        redirect_to($page, $params);
    }

    protected function requireAdmin(): void
    {
        require_admin();
    }
}
