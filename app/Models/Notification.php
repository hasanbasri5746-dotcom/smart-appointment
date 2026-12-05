<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Helpers\Database;

final class Notification extends Model
{
    protected static string $table = 'notifications';

    public const TYPES = ['appointment', 'cancellation', 'reminder', 'system'];

    public static function create(
        int $userId,
        string $title,
        string $message,
        string $type = 'system',
        ?int $appointmentId = null
    ): int {
        return self::insert([
            'user_id' => $userId,
            'appointment_id' => $appointmentId,
            'title' => mb_substr($title, 0, 200),
            'message' => $message,
            'type' => in_array($type, self::TYPES, true) ? $type : 'system',
            'is_read' => 0,
        ]);
    }

    public static function forUser(int $userId, int $limit = 50): array
    {
        return self::q(
            'SELECT * FROM notifications WHERE user_id = :id ORDER BY is_read ASC, created_at DESC LIMIT ' . max(1, (int) $limit),
            ['id' => $userId]
        );
    }

    public static function unreadCount(int $userId): int
    {
        return self::count(
            'SELECT COUNT(*) FROM notifications WHERE user_id = :id AND is_read = 0',
            ['id' => $userId]
        );
    }

    public static function markRead(int $id, int $userId): bool
    {
        // rowCount() sadece değişen satırı saydığı için, zaten okunmuş bir
        // bildirimi "bulunamadı" sanmamak adına önce sahiplik kontrol edilir.
        if (self::findOwned($id, $userId) === null) {
            return false;
        }

        Database::execute(
            'UPDATE notifications SET is_read = 1 WHERE id = :id AND user_id = :user_id',
            ['id' => $id, 'user_id' => $userId]
        );

        return true;
    }

    public static function markAllRead(int $userId): void
    {
        Database::execute(
            'UPDATE notifications SET is_read = 1 WHERE user_id = :id AND is_read = 0',
            ['id' => $userId]
        );
    }

    public static function findOwned(int $id, int $userId): ?array
    {
        return self::one(
            'SELECT * FROM notifications WHERE id = :id AND user_id = :user_id LIMIT 1',
            ['id' => $id, 'user_id' => $userId]
        );
    }

    public static function deleteOwned(int $id, int $userId): bool
    {
        return Database::execute(
            'DELETE FROM notifications WHERE id = :id AND user_id = :user_id',
            ['id' => $id, 'user_id' => $userId]
        ) > 0;
    }

    public static function allRecent(int $limit = 100): array
    {
        return self::q(
            'SELECT n.*, u.full_name AS user_name FROM notifications n
             JOIN users u ON u.id = n.user_id ORDER BY n.created_at DESC LIMIT ' . max(1, (int) $limit)
        );
    }
}
