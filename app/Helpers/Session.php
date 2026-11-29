<?php

declare(strict_types=1);

namespace App\Helpers;

/**
 * Güvenli oturum yönetimi ve flash mesajları.
 */
final class Session
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

            session_set_cookie_params([
                'lifetime' => 0,
                'path' => BASE_URL !== '' ? BASE_URL : '/',
                'domain' => '',
                'secure' => $secure,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);

            session_name(SESSION_NAME);
            session_start();
        }

        // Flash değerleri bir sonraki istekte okunur, sonrasında silinir.
        if (isset($_SESSION['_flash'])) {
            $_SESSION['_old_flash'] = $_SESSION['_flash'];
            unset($_SESSION['_flash']);
        } else {
            unset($_SESSION['_old_flash']);
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function flash(string $key, mixed $value): void
    {
        $_SESSION['_flash'][$key] = $value;
    }

    public function getFlash(string $key, mixed $default = null): mixed
    {
        return $_SESSION['_old_flash'][$key] ?? $default;
    }

    public function hasFlash(string $key): bool
    {
        return isset($_SESSION['_old_flash'][$key]);
    }

    public function flashInput(array $input): void
    {
        $_SESSION['_flash']['old'] = $input;
    }

    public function old(string $key, mixed $default = ''): mixed
    {
        return $_SESSION['_old_flash']['old'][$key] ?? $default;
    }

    public function errors(): array
    {
        $errors = $this->getFlash('errors', []);
        return is_array($errors) ? $errors : [];
    }

    public function regenerate(): void
    {
        session_regenerate_id(true);
    }

    public function destroy(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }

        session_destroy();
    }

    public function setIntended(string $url): void
    {
        $this->set('intended', $url);
    }

    public function pullIntended(): ?string
    {
        $intended = $this->get('intended');
        $this->forget('intended');
        return is_string($intended) && $intended !== '' ? $intended : null;
    }
}
