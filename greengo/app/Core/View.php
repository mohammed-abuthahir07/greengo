<?php

namespace App\Core;

final class View
{
    public static function render(string $template, array $data = [], ?string $layout = null): void
    {
        $viewFile = BASE_PATH . '/app/Views/' . $template . '.php';
        if (!is_file($viewFile)) {
            throw new \RuntimeException("View not found: {$template}");
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout) {
            $layoutFile = BASE_PATH . '/app/Views/' . $layout . '.php';
            require $layoutFile;
            return;
        }

        echo $content;
    }

    public static function partial(string $name, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require BASE_PATH . '/app/Views/' . $name . '.php';
    }
}
