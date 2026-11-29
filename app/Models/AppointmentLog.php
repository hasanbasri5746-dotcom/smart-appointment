<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class AppointmentLog extends Model
{
    protected static string $table = 'appointment_logs';

    public static function add(
        int $appointmentId,
        ?int $userId,
        string $action,
        ?string $oldStatus = null,
        ?string $newStatus = null,
        ?string $description = null
    ): void {
        self::insert([
            'appointment_id' => $appointmentId,
            'user_id' => $userId,
            'action' => mb_substr($action, 0, 100),
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'description' => $description,
        ]);
    }

    public static function forAppointment(int $appointmentId): array
    {
        return self::q(
            'SELECT l.*, COALESCE(u.full_name, \'Sistem\') AS user_name
             FROM appointment_logs l LEFT JOIN users u ON u.id = l.user_id
             WHERE l.appointment_id = :id ORDER BY l.created_at DESC',
            ['id' => $appointmentId]
        );
    }
}
