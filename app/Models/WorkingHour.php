<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Helpers\Database;

final class WorkingHour extends Model
{
    protected static string $table = 'working_hours';

    public static function forStaff(int $staffId): array
    {
        return self::q(
            'SELECT * FROM working_hours WHERE staff_id = :id ORDER BY day_of_week ASC, start_time ASC',
            ['id' => $staffId]
        );
    }

    public static function allWithStaff(): array
    {
        return self::q(
            'SELECT w.*, s.full_name AS staff_name FROM working_hours w
             JOIN staff s ON s.id = w.staff_id
             ORDER BY s.full_name ASC, w.day_of_week ASC'
        );
    }

    public static function forStaffAndDay(int $staffId, int $dayOfWeek): array
    {
        return self::q(
            'SELECT * FROM working_hours
             WHERE staff_id = :staff_id AND day_of_week = :day AND is_active = 1
             ORDER BY start_time ASC',
            ['staff_id' => $staffId, 'day' => $dayOfWeek]
        );
    }

    public static function replaceForStaff(int $staffId, array $rows): void
    {
        Database::transaction(static function () use ($staffId, $rows): void {
            Database::execute('DELETE FROM working_hours WHERE staff_id = :id', ['id' => $staffId]);
            $stmt = Database::connection()->prepare(
                'INSERT INTO working_hours (staff_id, day_of_week, start_time, end_time, is_active)
                 VALUES (:staff_id, :day, :start, :end, :active)
                 ON DUPLICATE KEY UPDATE start_time = VALUES(start_time), end_time = VALUES(end_time), is_active = VALUES(is_active)'
            );
            foreach ($rows as $row) {
                $stmt->execute([
                    'staff_id' => $staffId,
                    'day' => (int) $row['day_of_week'],
                    'start' => $row['start_time'],
                    'end' => $row['end_time'],
                    'active' => isset($row['is_active']) ? (int) $row['is_active'] : 1,
                ]);
            }
        });
    }
}
