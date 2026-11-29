<?php

declare(strict_types=1);

namespace App\Helpers;

use PDO;
use PDOException;
use PDOStatement;
use Throwable;

/**
 * PDO veritabanı yardımcısı (Singleton).
 * Tüm sorgular prepared statement ile çalıştırılır.
 */
final class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            $config = require APP_ROOT . '/config/database.php';
            $dsn = sprintf(
                '%s:host=%s;port=%d;dbname=%s;charset=%s',
                $config['driver'],
                $config['host'],
                $config['port'],
                $config['database'],
                $config['charset']
            );

            try {
                self::$pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);
            } catch (PDOException $e) {
                write_log('database', 'Bağlantı hatası: ' . $e->getMessage());
                throw new PDOException(
                    APP_DEBUG ? $e->getMessage() : 'Veritabanına bağlanılamadı. Lütfen .env ayarlarını kontrol edin.',
                    (int) $e->getCode()
                );
            }
        }

        return self::$pdo;
    }

    public static function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::connection()->prepare($sql);

        foreach ($params as $key => $value) {
            $placeholder = is_int($key)
                ? $key + 1
                : (str_starts_with((string) $key, ':') ? $key : ':' . $key);

            $type = match (true) {
                is_int($value) => PDO::PARAM_INT,
                is_bool($value) => PDO::PARAM_BOOL,
                $value === null => PDO::PARAM_NULL,
                default => PDO::PARAM_STR,
            };

            $stmt->bindValue($placeholder, $value, $type);
        }

        $stmt->execute();
        return $stmt;
    }

    public static function all(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function one(string $sql, array $params = []): ?array
    {
        $row = self::query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public static function scalar(string $sql, array $params = []): mixed
    {
        return self::query($sql, $params)->fetchColumn();
    }

    public static function count(string $sql, array $params = []): int
    {
        return (int) self::scalar($sql, $params);
    }

    public static function insert(string $sql, array $params = []): string
    {
        self::query($sql, $params);
        return self::connection()->lastInsertId();
    }

    public static function execute(string $sql, array $params = []): int
    {
        return self::query($sql, $params)->rowCount();
    }

    public static function transaction(callable $callback): mixed
    {
        $pdo = self::connection();
        $pdo->beginTransaction();

        try {
            $result = $callback($pdo);
            $pdo->commit();
            return $result;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            write_log('transaction', $e->getMessage());
            throw $e;
        }
    }
}
