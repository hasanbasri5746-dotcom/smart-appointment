<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Helpers\Database;

final class User extends Model
{
    protected static string $table = 'users';

    public static function findByEmail(string $email): ?array
    {
        return self::one('SELECT * FROM users WHERE email = :email LIMIT 1', ['email' => mb_strtolower(trim($email))]);
    }

    public static function findActiveByEmail(string $email): ?array
    {
        return self::one(
            'SELECT * FROM users WHERE email = :email AND is_active = 1 LIMIT 1',
            ['email' => mb_strtolower(trim($email))]
        );
    }

    public static function register(array $data): int
    {
        return self::insert([
            'full_name' => trim($data['full_name']),
            'email' => mb_strtolower(trim($data['email'])),
            'phone' => trim($data['phone']),
            'password' => password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]),
            'role' => 'user',
            'is_active' => 1,
        ]);
    }

    public static function updatePassword(int $id, string $newPassword): void
    {
        self::update($id, ['password' => password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12])]);
    }

    public static function verifyPassword(array $user, string $password): bool
    {
        return password_verify($password, $user['password']);
    }

    public static function needsRehash(array $user): bool
    {
        return password_needs_rehash($user['password'], PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public static function updateProfile(int $id, array $data): void
    {
        $allowed = array_intersect_key($data, array_flip(['full_name', 'email', 'phone', 'profile_image']));
        if (isset($allowed['email'])) {
            $allowed['email'] = mb_strtolower(trim($allowed['email']));
        }
        self::update($id, $allowed);
    }

    public static function allWithFilters(array $filters = [], int $limit = 0, int $offset = 0): array
    {
        [$where, $params] = self::filterQuery($filters);
        $sql = 'SELECT * FROM users ' . $where . ' ORDER BY id DESC';
        if ($limit > 0) {
            $sql .= ' LIMIT :limit OFFSET :offset';
            $params['limit'] = $limit;
            $params['offset'] = $offset;
        }
        return self::q($sql, $params);
    }

    public static function countWithFilters(array $filters = []): int
    {
        [$where, $params] = self::filterQuery($filters);
        return self::count('SELECT COUNT(*) FROM users ' . $where, $params);
    }

    private static function filterQuery(array $filters): array
    {
        $clauses = [];
        $params = [];

        if (!empty($filters['q'])) {
            $like = '%' . $filters['q'] . '%';
            $clauses[] = '(full_name LIKE :q_name OR email LIKE :q_email OR phone LIKE :q_phone)';
            $params['q_name'] = $like;
            $params['q_email'] = $like;
            $params['q_phone'] = $like;
        }
        if (isset($filters['role']) && in_array($filters['role'], ['user', 'admin'], true)) {
            $clauses[] = 'role = :role';
            $params['role'] = $filters['role'];
        }
        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $clauses[] = 'is_active = :active';
            $params['active'] = (int) $filters['is_active'];
        }

        return [$clauses ? 'WHERE ' . implode(' AND ', $clauses) : '', $params];
    }

    public static function setActive(int $id, bool $active): void
    {
        self::update($id, ['is_active' => $active ? 1 : 0]);
    }

    public static function setRole(int $id, string $role): void
    {
        self::update($id, ['role' => in_array($role, ['user', 'admin'], true) ? $role : 'user']);
    }

    public static function countAll(): int
    {
        return self::count('SELECT COUNT(*) FROM users');
    }

    public static function countAdmins(): int
    {
        return self::count("SELECT COUNT(*) FROM users WHERE role = 'admin' AND is_active = 1");
    }

    public static function admins(): array
    {
        return self::q("SELECT id, full_name, email FROM users WHERE role = 'admin' AND is_active = 1");
    }
}
