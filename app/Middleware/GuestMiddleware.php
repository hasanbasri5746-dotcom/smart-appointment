<?php

declare(strict_types=1);

namespace App\Middleware;

/**
 * Giriş yapmış kullanıcıların auth sayfalarına erişmesini engeller.
 */
final class GuestMiddleware
{
    public function handle(): void
    {
        if (app()->auth()->check()) {
            redirect(app()->auth()->isAdmin() ? '/admin' : '/dashboard');
        }
    }
}
