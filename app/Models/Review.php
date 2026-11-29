<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * Tamamlanan randevulara verilen puan ve yorumlar.
 */
final class Review extends Model
{
    protected static string $table = 'appointment_reviews';

    private static function selectSql(): string
    {
        return 'SELECT r.*,
                       a.appointment_code, a.appointment_date,
                       u.full_name AS user_name,
                       s.name AS service_name
                FROM appointment_reviews r
                JOIN appointments a ON a.id = r.appointment_id
                JOIN users u ON u.id = r.user_id
                JOIN services s ON s.id = a.service_id';
    }

    public static function forAppointment(int $appointmentId): ?array
    {
        return self::one(
            self::selectSql() . ' WHERE r.appointment_id = :id LIMIT 1',
            ['id' => $appointmentId]
        );
    }

    /** Yorum ekleme veya güncelleme (randevu başına tek kayıt). */
    public static function save(int $appointmentId, int $userId, int $rating, ?string $comment): int
    {
        $rating = max(1, min(5, $rating));
        $comment = $comment !== null && trim($comment) !== '' ? mb_substr(trim($comment), 0, 1000) : null;
        $existing = self::one(
            'SELECT id FROM appointment_reviews WHERE appointment_id = :id LIMIT 1',
            ['id' => $appointmentId]
        );

        if ($existing !== null) {
            return self::update((int) $existing['id'], [
                'rating' => $rating,
                'comment' => $comment,
            ]);
        }

        return self::insert([
            'appointment_id' => $appointmentId,
            'user_id' => $userId,
            'rating' => $rating,
            'comment' => $comment,
        ]);
    }

    public static function allDetailed(int $limit = 100): array
    {
        return self::q(
            self::selectSql() . ' ORDER BY r.created_at DESC LIMIT ' . max(1, $limit)
        );
    }

    public static function averageRating(): ?float
    {
        $row = self::one('SELECT AVG(rating) AS ort FROM appointment_reviews');
        if ($row === null || $row['ort'] === null) {
            return null;
        }
        return round((float) $row['ort'], 1);
    }
}
