<?php

declare(strict_types=1);

namespace App\Helpers;

/**
 * CSRF token yönetimi.
 */
final class Csrf
{
    public static function token(): string
    {
        if (!session()->has('csrf_token') || !is_string(session()->get('csrf_token'))) {
            session()->set('csrf_token', bin2hex(random_bytes(32)));
        }

        return (string) session()->get('csrf_token');
    }

    public static function field(): string
    {
        return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . e(self::token()) . '">';
    }

    public static function verify(?string $token): bool
    {
        return is_string($token) && hash_equals(self::token(), $token);
    }

    public static function regenerate(): void
    {
        session()->set('csrf_token', bin2hex(random_bytes(32)));
    }
}
