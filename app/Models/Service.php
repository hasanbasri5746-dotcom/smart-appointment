<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Helpers\Database;

final class Service extends Model
{
    protected static string $table = 'services';

    public static function activeWithCategory(): array
    {
        return self::q(
            'SELECT s.*, c.name AS category_name, c.id AS category_id
             FROM services s
             JOIN categories c ON c.id = s.category_id
             WHERE s.is_active = 1 AND c.is_active = 1
             ORDER BY c.name ASC, s.name ASC'
        );
    }

    public static function activeByCategory(int $categoryId): array
    {
        return self::q(
            'SELECT * FROM services WHERE is_active = 1 AND category_id = :id ORDER BY name ASC',
            ['id' => $categoryId]
        );
    }

    public static function allWithCategory(): array
    {
        return self::q(
            'SELECT s.*, c.name AS category_name,
                    (SELECT COUNT(*) FROM staff_services ss WHERE ss.service_id = s.id) AS staff_count
             FROM services s JOIN categories c ON c.id = s.category_id
             ORDER BY s.id DESC'
        );
    }

    public static function findActive(int $id): ?array
    {
        return self::one('SELECT * FROM services WHERE id = :id AND is_active = 1 LIMIT 1', ['id' => $id]);
    }

    public static function findWithCategory(int $id): ?array
    {
        return self::one(
            'SELECT s.*, c.name AS category_name FROM services s
             JOIN categories c ON c.id = s.category_id WHERE s.id = :id LIMIT 1',
            ['id' => $id]
        );
    }

    public static function staffForService(int $serviceId): array
    {
        return self::q(
            'SELECT st.id, st.full_name, st.description
             FROM staff st
             JOIN staff_services ss ON ss.staff_id = st.id
             WHERE ss.service_id = :id AND st.is_active = 1
             ORDER BY st.full_name ASC',
            ['id' => $serviceId]
        );
    }

    public static function syncStaff(int $serviceId, array $staffIds): void
    {
        $validIds = array_map(
            'intval',
            array_column(Database::all('SELECT id FROM staff'), 'id')
        );
        $staffIds = array_values(array_intersect(array_map('intval', $staffIds), $validIds));

        Database::transaction(static function () use ($serviceId, $staffIds): void {
            Database::execute('DELETE FROM staff_services WHERE service_id = :id', ['id' => $serviceId]);
            $stmt = Database::connection()->prepare(
                'INSERT IGNORE INTO staff_services (staff_id, service_id) VALUES (:staff_id, :service_id)'
            );
            foreach (array_unique($staffIds) as $staffId) {
                $stmt->execute(['staff_id' => $staffId, 'service_id' => $serviceId]);
            }
        });
    }

    public static function allOrdered(): array
    {
        return self::all('name ASC');
    }

    public static function countActive(): int
    {
        return self::count('SELECT COUNT(*) FROM services WHERE is_active = 1');
    }
}
