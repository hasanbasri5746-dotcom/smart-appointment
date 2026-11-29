<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Helpers\Database;

/**
 * IP + e-posta bazlı giriş denemesi ve kilit mekanizması.
 */
final class LoginAttempt extends Model
{
    protected static string $table = 'login_attempts';

    private static function key(string $email): string
    {
        return mb_strtolower(trim($email)) . '|' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    }

    public static function lockedFor(string $email): int
    {
        $row = self::one('SELECT locked_until FROM login_attempts WHERE attempt_key = :key LIMIT 1', ['key' => self::key($email)]);
        if ($row === null || empty($row['locked_until'])) {
            return 0;
        }
        $until = strtotime($row['locked_until']);
        return $until > time() ? $until - time() : 0;
    }

    public static function fail(string $email): void
    {
        $key = self::key($email);
        $max = LOGIN_MAX_ATTEMPTS;
        $lockMinutes = LOGIN_LOCK_MINUTES;

        Database::execute(
            'INSERT INTO login_attempts (attempt_key, attempts) VALUES (:key, 1)
             ON DUPLICATE KEY UPDATE attempts = IF(locked_until > NOW(), attempts, attempts + 1)',
            ['key' => $key]
        );

        $row = self::one('SELECT attempts FROM login_attempts WHERE attempt_key = :key', ['key' => $key]);
        if ((int) ($row['attempts'] ?? 0) >= $max) {
            Database::execute(
                'UPDATE login_attempts SET locked_until = DATE_ADD(NOW(), INTERVAL :minutes MINUTE), attempts = 0
                 WHERE attempt_key = :key',
                ['key' => $key, 'minutes' => $lockMinutes]
            );
        }
    }

    public static function clear(string $email): void
    {
        Database::execute('DELETE FROM login_attempts WHERE attempt_key = :key', ['key' => self::key($email)]);
    }
}
