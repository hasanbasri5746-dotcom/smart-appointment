<?php

declare(strict_types=1);

namespace App\Core;

use App\Helpers\Response;
use App\Helpers\View;

/**
 * Tüm controller'ların temel sınıfı.
 */
abstract class Controller
{
    protected string $layout = 'app';

    protected function view(string $view, array $data = [], ?string $layout = null): void
    {
        View::render($view, $data, $layout ?? $this->layout);
    }

    protected function redirect(string $path): never
    {
        redirect($path);
    }

    protected function json(mixed $data, int $status = 200): never
    {
        Response::json($data, $status);
    }

    protected function abort(int $code = 404, string $message = ''): never
    {
        Response::abort($code, $message);
    }

    protected function setting(string $key, ?string $default = null): ?string
    {
        return setting($key, $default);
    }
}
