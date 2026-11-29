<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Helpers\Auth;
use App\Helpers\Response;

/**
 * Giriş yapmış kullanıcı zorunluluğu.
 */
final class AuthMiddleware
{
    public function __construct(private ?Auth $auth = null)
    {
        $this->auth ??= app()->auth();
    }

    public function handle(): void
    {
        if ($this->auth->check()) {
            return;
        }

        if (is_api_request()) {
            Response::json(['error' => 'Bu işlem için giriş yapmalısınız.'], 401);
        }

        app()->session()->setIntended(request_path());
        flash('warning', 'Bu sayfayı görüntülemek için giriş yapmalısınız.');
        redirect('/login');
    }
}
