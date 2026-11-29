<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Helpers\Response;

/**
 * Yalnızca admin rolü erişebilir.
 */
final class AdminMiddleware
{
    public function handle(): void
    {
        $auth = app()->auth();

        if (!$auth->check()) {
            if (is_api_request()) {
                Response::json(['error' => 'Bu işlem için giriş yapmalısınız.'], 401);
            }
            app()->session()->setIntended(request_path());
            flash('warning', 'Yönetim paneline giriş yapmalısınız.');
            redirect('/login');
        }

        if (!$auth->isAdmin()) {
            Response::abort(403, 'Bu sayfaya erişim yetkiniz bulunmuyor. Yönetici olarak giriş yapın.');
        }
    }
}
