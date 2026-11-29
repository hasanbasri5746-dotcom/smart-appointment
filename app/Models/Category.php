<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Helpers\Database;

final class Category extends Model
{
    protected static string $table = 'categories';

    public static function active(): array
    {
        return self::q('SELECT * FROM categories WHERE is_active = 1 ORDER BY name ASC');
    }

    public static function activeWithServiceCount(): array
    {
        return self::q(
            'SELECT c.*, (SELECT COUNT(*) FROM services s WHERE s.category_id = c.id AND s.is_active = 1) AS service_count
             FROM categories c WHERE c.is_active = 1 ORDER BY c.name ASC'
        );
    }

    public static function allOrdered(): array
    {
        return self::all('name ASC');
    }

    public static function deactivate(int $id): void
    {
        Database::execute('UPDATE categories SET is_active = 0 WHERE id = :id', ['id' => $id]);
        Database::execute('UPDATE services SET is_active = 0 WHERE category_id = :id', ['id' => $id]);
    }
}
