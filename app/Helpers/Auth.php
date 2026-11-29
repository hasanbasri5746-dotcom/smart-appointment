<?php

declare(strict_types=1);

namespace App\Helpers;

/**
 * Session tabanlı kullanıcı kimlik doğrulama.
 */
final class Auth
{
    private ?array $cachedUser = null;
    private bool $loaded = false;

    public function user(): ?array
    {
        if ($this->loaded) {
            return $this->cachedUser;
        }

        $this->loaded = true;
        $id = (int) session()->get('user_id');

        if ($id <= 0) {
            return null;
        }

        $user = Database::one('SELECT * FROM users WHERE id = :id AND is_active = 1 LIMIT 1', ['id' => $id]);

        if ($user === null) {
            $this->logout();
            return null;
        }

        $this->cachedUser = $user;
        return $user;
    }

    public function check(): bool
    {
        return $this->user() !== null;
    }

    public function guest(): bool
    {
        return !$this->check();
    }

    public function id(): ?int
    {
        return $this->user() !== null ? (int) $this->user()['id'] : null;
    }

    public function role(): ?string
    {
        return $this->user()['role'] ?? null;
    }

    public function isAdmin(): bool
    {
        return $this->role() === 'admin';
    }

    public function login(array $user): void
    {
        session()->regenerate();
        Csrf::regenerate();
        session()->set('user_id', (int) $user['id']);
        session()->set('user_name', $user['full_name']);
        session()->set('user_role', $user['role']);
        session()->set('login_time', time());
        $this->cachedUser = $user;
        $this->loaded = true;
    }

    public function logout(): void
    {
        session()->destroy();
        $this->cachedUser = null;
        $this->loaded = false;
    }

    public function name(): string
    {
        return (string) ($this->user()['full_name'] ?? '');
    }
}
