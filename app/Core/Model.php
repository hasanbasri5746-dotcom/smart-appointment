<?php

declare(strict_types=1);

namespace App\Core;

use App\Helpers\Database;

/**
 * Ortak veritabanı işlemleri için temel model.
 */
abstract class Model
{
    protected static string $table = '';
    protected static string $primaryKey = 'id';

    protected static function q(string $sql, array $params = []): array
    {
        return Database::all($sql, $params);
    }

    protected static function one(string $sql, array $params = []): ?array
    {
        return Database::one($sql, $params);
    }

    protected static function count(string $sql, array $params = []): int
    {
        return Database::count($sql, $params);
    }

    public static function find(int|string $id): ?array
    {
        $table = static::$table;
        return self::one("SELECT * FROM `{$table}` WHERE id = :id LIMIT 1", ['id' => (int) $id]);
    }

    public static function all(string $order = 'id DESC', int $limit = 0): array
    {
        $table = static::$table;
        $sql = "SELECT * FROM `{$table}` ORDER BY {$order}";
        if ($limit > 0) {
            $sql .= ' LIMIT ' . max(1, (int) $limit);
        }
        return self::q($sql);
    }

    public static function where(string $column, mixed $value, string $order = 'id DESC'): array
    {
        $table = static::$table;
        $column = preg_replace('/[^a-zA-Z0-9_]/', '', $column);
        return self::q("SELECT * FROM `{$table}` WHERE `{$column}` = :value ORDER BY {$order}", ['value' => $value]);
    }

    public static function insert(array $data): int
    {
        $table = static::$table;
        $columns = array_keys($data);
        $columns = array_map(static fn ($c) => '`' . preg_replace('/[^a-zA-Z0-9_]/', '', (string) $c) . '`', $columns);
        $placeholders = array_map(static fn ($c) => ':' . trim($c, '`'), $columns);

        $sql = sprintf(
            'INSERT INTO `%s` (%s) VALUES (%s)',
            $table,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );
        return (int) Database::insert($sql, $data);
    }

    public static function update(int|string $id, array $data): int
    {
        $table = static::$table;
        $sets = [];
        foreach (array_keys($data) as $column) {
            $safe = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $column);
            $sets[] = "`{$safe}` = :{$safe}";
        }
        $sql = sprintf('UPDATE `%s` SET %s WHERE id = :id', $table, implode(', ', $sets));
        $data['id'] = (int) $id;
        return Database::execute($sql, $data);
    }

    public static function delete(int|string $id): int
    {
        $table = static::$table;
        return Database::execute("DELETE FROM `{$table}` WHERE id = :id", ['id' => (int) $id]);
    }
}
