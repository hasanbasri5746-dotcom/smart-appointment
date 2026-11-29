<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Helpers\Database;

final class PasswordReset extends Model
{
    protected static string $table = 'password_resets';

    public static function createToken(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        self::insert([
            'user_id' => $userId,
            'token_hash' => hash('sha256', $token),
            'expires_at' => date('Y-m-d H:i:s', time() + 3600),
        ]);
        return $token;
    }

    public static function findValid(string $token): ?array
    {
        return self::one(
            'SELECT * FROM password_resets
             WHERE token_hash = :hash AND used_at IS NULL AND expires_at > NOW()
             ORDER BY id DESC LIMIT 1',
            ['hash' => hash('sha256', $token)]
        );
    }

    public static function markUsed(int $id): void
    {
        Database::execute('UPDATE password_resets SET used_at = NOW() WHERE id = :id', ['id' => $id]);
    }

    public static function invalidateForUser(int $userId): void
    {
        Database::execute('UPDATE password_resets SET used_at = NOW() WHERE user_id = :id AND used_at IS NULL', ['id' => $userId]);
    }
}
