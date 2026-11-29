<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Helpers\Database;

final class Staff extends Model
{
    protected static string $table = 'staff';

    public static function allWithServices(): array
    {
        $staff = self::all('id DESC');
        foreach ($staff as &$person) {
            $person['services'] = self::q(
                'SELECT s.id, s.name FROM services s
                 JOIN staff_services ss ON ss.service_id = s.id
                 WHERE ss.staff_id = :id ORDER BY s.name',
                ['id' => $person['id']]
            );
        }
        unset($person);
        return $staff;
    }

    public static function active(): array
    {
        return self::q('SELECT * FROM staff WHERE is_active = 1 ORDER BY full_name ASC');
    }

    public static function findActive(int $id): ?array
    {
        return self::one('SELECT * FROM staff WHERE id = :id AND is_active = 1 LIMIT 1', ['id' => $id]);
    }

    public static function servicesOf(int $staffId): array
    {
        return array_map(
            static fn (array $row): int => (int) $row['service_id'],
            self::q('SELECT service_id FROM staff_services WHERE staff_id = :id', ['id' => $staffId])
        );
    }

    public static function syncServices(int $staffId, array $serviceIds): void
    {
        $validIds = array_map(
            'intval',
            array_column(Database::all('SELECT id FROM services'), 'id')
        );
        $serviceIds = array_values(array_intersect(array_map('intval', $serviceIds), $validIds));

        Database::transaction(static function () use ($staffId, $serviceIds): void {
            Database::execute('DELETE FROM staff_services WHERE staff_id = :id', ['id' => $staffId]);
            $stmt = Database::connection()->prepare(
                'INSERT IGNORE INTO staff_services (staff_id, service_id) VALUES (:staff_id, :service_id)'
            );
            foreach (array_unique($serviceIds) as $serviceId) {
                $stmt->execute(['staff_id' => $staffId, 'service_id' => $serviceId]);
            }
        });
    }

    public static function countActive(): int
    {
        return self::count('SELECT COUNT(*) FROM staff WHERE is_active = 1');
    }
}
