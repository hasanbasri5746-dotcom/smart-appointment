<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Helpers\Database;

final class Setting extends Model
{
    protected static string $table = 'settings';

    public static function allGrouped(): array
    {
        $grouped = [];
        foreach (self::all('id ASC') as $row) {
            $grouped[$row['setting_key']] = $row['setting_value'];
        }
        return $grouped;
    }

    public static function save(array $values, array $allowed): void
    {
        Database::transaction(static function () use ($values, $allowed): void {
            $stmt = Database::connection()->prepare(
                'INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value)
                 ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
            );
            foreach ($allowed as $key) {
                $stmt->execute(['key' => $key, 'value' => $values[$key] ?? '']);
            }
        });
    }
}
