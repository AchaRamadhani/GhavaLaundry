<?php

namespace App\Core;

class View
{
    public static function render(string $view, array $data = [], ?string $layout = null): void
    {
        extract($data, EXTR_SKIP);

        ob_start();
        require __DIR__ . '/../../resources/views/' . $view . '.php';
        $content = ob_get_clean();

        if ($layout) {
            require __DIR__ . '/../../resources/views/layouts/' . $layout . '.php';
            return;
        }

        echo $content;
    }
}
