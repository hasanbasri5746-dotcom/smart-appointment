<?php

declare(strict_types=1);

namespace App\Helpers;

/**
 * Görünüm (view) render yardımcısı.
 */
final class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'app'): void
    {
        $file = APP_ROOT . '/resources/views/' . str_replace('.', '/', $view) . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException("Görünüm bulunamadı: {$view}");
        }

        $content = self::capture($file, $data);
        $title = $data['title'] ?? APP_NAME;
        $layoutName = $layout ?? 'app';

        if ($layout === null) {
            echo $content;
            return;
        }

        $layoutFile = APP_ROOT . '/resources/views/layouts/' . $layoutName . '.php';
        if (!is_file($layoutFile)) {
            throw new \RuntimeException("Layout bulunamadı: {$layoutName}");
        }

        $viewData = $data;
        extract($viewData, EXTR_SKIP);
        require $layoutFile;
    }

    public static function partial(string $view, array $data = []): void
    {
        $file = APP_ROOT . '/resources/views/' . str_replace('.', '/', $view) . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException("Parça bulunamadı: {$view}");
        }
        echo self::capture($file, $data);
    }

    private static function capture(string $file, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }
}
