<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Holiday extends Model
{
    protected static string $table = 'holidays';

    public static function allWithStaff(): array
    {
        return self::q(
            'SELECT h.*, COALESCE(s.full_name, \'Tüm personel\') AS staff_name
             FROM holidays h LEFT JOIN staff s ON s.id = h.staff_id
             ORDER BY h.holiday_date DESC'
        );
    }

    public static function upcoming(int $limit = 20): array
    {
        return self::q(
            'SELECT * FROM holidays WHERE holiday_date >= CURDATE() ORDER BY holiday_date ASC LIMIT ' . max(1, (int) $limit)
        );
    }

    public static function existsFor(int $staffId, string $date): bool
    {
        return self::count(
            'SELECT COUNT(*) FROM holidays
             WHERE holiday_date = :date AND (staff_id IS NULL OR staff_id = :staff_id)',
            ['date' => $date, 'staff_id' => $staffId]
        ) > 0;
    }
}
