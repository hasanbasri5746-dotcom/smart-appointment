<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Helpers\Csrf;
use App\Helpers\Response;

/**
 * POST/PUT/PATCH/DELETE isteklerinde CSRF doğrulaması.
 */
final class CsrfMiddleware
{
    public function handle(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if (in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) {
            return;
        }

        $token = $_POST[CSRF_TOKEN_NAME]
            ?? $_SERVER['HTTP_X_CSRF_TOKEN']
            ?? null;

        if (!Csrf::verify(is_string($token) ? $token : null)) {
            write_log('security', 'CSRF doğrulaması başarısız: ' . ($_SERVER['REQUEST_URI'] ?? '?') . ' IP:' . ($_SERVER['REMOTE_ADDR'] ?? '?'));
            Response::abort(419, 'Güvenlik doğrulaması başarısız. Sayfayı yenileyip tekrar deneyin.');
        }
    }
}
