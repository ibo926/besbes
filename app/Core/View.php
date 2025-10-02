<?php
namespace App\Core;

/**
 * Simple View Renderer with layout support and caching
 */
class View
{
    private static $layout = 'layouts/main';
    private static $data = [];

    public static function setLayout($layout)
    {
        self::$layout = $layout;
    }

    public static function render($view, $data = [])
    {
        self::$data = $data;
        extract($data);

        $viewPath = __DIR__ . '/../Views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            throw new \Exception("View {$view} not found");
        }

        // Start output buffering for content
        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        // Render layout
        if (self::$layout) {
            $layoutPath = __DIR__ . '/../Views/' . self::$layout . '.php';
            if (file_exists($layoutPath)) {
                require $layoutPath;
            } else {
                echo $content;
            }
        } else {
            echo $content;
        }
    }

    public static function renderPartial($view, $data = [])
    {
        extract($data);
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';

        if (file_exists($viewPath)) {
            require $viewPath;
        }
    }
}
