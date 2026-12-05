<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Exceptions\ValidationException;
use App\Helpers\Database;
use DateTimeImmutable;
use PDO;

/**
 * Randevu iş kuralları: müsaitlik, çakışma, transaction ve kilitleme.
 */
final class Appointment extends Model
{
    protected static string $table = 'appointments';

    public const STATUSES = ['pending', 'confirmed', 'cancelled', 'completed', 'rejected', 'no_show'];
    public const ACTIVE_STATUSES = ['pending', 'confirmed'];

    private static function fromSql(): string
    {
        return 'FROM appointments a
                JOIN users u ON u.id = a.user_id
                JOIN services s ON s.id = a.service_id
                JOIN categories c ON c.id = s.category_id
                LEFT JOIN staff st ON st.id = a.staff_id';
    }

    private static function selectSql(): string
    {
        return 'SELECT a.*,
                       u.full_name AS user_name, u.email AS user_email, u.phone AS user_phone,
                       s.name AS service_name, s.duration_minutes, s.price,
                       c.name AS category_name,
                       st.full_name AS staff_name, st.email AS staff_email
                ' . self::fromSql();
    }

    // -----------------------------------------------------------------
    // Okuma / listeleme
    // -----------------------------------------------------------------

    public static function findDetailed(int $id): ?array
    {
        return self::one(self::selectSql() . ' WHERE a.id = :id LIMIT 1', ['id' => $id]);
    }

    /** Kullanıcı yalnızca kendi randevusunu okuyabilir. */
    public static function findOwned(int $id, int $userId): ?array
    {
        return self::one(
            self::selectSql() . ' WHERE a.id = :id AND a.user_id = :user_id LIMIT 1',
            ['id' => $id, 'user_id' => $userId]
        );
    }

    public static function forUser(int $userId, array $filters = [], int $limit = 0, int $offset = 0): array
    {
        [$where, $params] = self::userFilters($userId, $filters);
        $sql = self::selectSql() . ' ' . $where . ' ORDER BY a.appointment_date DESC, a.start_time DESC';
        if ($limit > 0) {
            $sql .= ' LIMIT :lim OFFSET :off';
            $params['lim'] = $limit;
            $params['off'] = $offset;
        }
        return self::q($sql, $params);
    }

    public static function countForUser(int $userId, array $filters = []): int
    {
        [$where, $params] = self::userFilters($userId, $filters);
        $sql = 'SELECT COUNT(*) ' . self::fromSql() . ' ' . $where;
        return self::count($sql, $params);
    }

    public static function allAdmin(array $filters = [], int $limit = 0, int $offset = 0): array
    {
        [$where, $params] = self::adminFilters($filters);
        $sql = self::selectSql() . ' ' . $where . ' ORDER BY a.appointment_date DESC, a.start_time DESC';
        if ($limit > 0) {
            $sql .= ' LIMIT :lim OFFSET :off';
            $params['lim'] = $limit;
            $params['off'] = $offset;
        }
        return self::q($sql, $params);
    }

    public static function countAdmin(array $filters = []): int
    {
        [$where, $params] = self::adminFilters($filters);
        return self::count('SELECT COUNT(*) ' . self::fromSql() . ' ' . $where, $params);
    }

    /** Takvim görünümü için tarih aralığındaki randevular. */
    public static function calendarRows(string $from, string $to): array
    {
        $sql = self::selectSql()
            . ' WHERE a.appointment_date BETWEEN :date_from AND :date_to'
            . ' ORDER BY a.appointment_date ASC, a.start_time ASC';

        return self::q($sql, ['date_from' => $from, 'date_to' => $to]);
    }

    /** Kullanıcının kendi takvimi için yalnızca kendi randevuları. */
    public static function calendarRowsForUser(int $userId, string $from, string $to): array
    {
        $sql = self::selectSql()
            . ' WHERE a.user_id = :uid AND a.appointment_date BETWEEN :date_from AND :date_to'
            . ' ORDER BY a.appointment_date ASC, a.start_time ASC';

        return self::q($sql, ['uid' => $userId, 'date_from' => $from, 'date_to' => $to]);
    }

    public static function userFilters(int $userId, array $filters): array
    {
        $clauses = ['a.user_id = :uid'];
        $params = ['uid' => $userId];

        if (!empty($filters['status']) && in_array($filters['status'], self::STATUSES, true)) {
            $clauses[] = 'a.status = :status';
            $params['status'] = $filters['status'];
        }
        if (($filters['period'] ?? '') === 'upcoming') {
            $clauses[] = "a.status IN ('pending','confirmed')";
            $clauses[] = "(a.appointment_date > CURDATE() OR (a.appointment_date = CURDATE() AND a.start_time >= CURTIME()))";
        } elseif (($filters['period'] ?? '') === 'past') {
            $clauses[] = '(a.appointment_date < CURDATE() OR (a.appointment_date = CURDATE() AND a.start_time < CURTIME()))';
        }
        if (!empty($filters['q'])) {
            $like = '%' . $filters['q'] . '%';
            $clauses[] = '(a.appointment_code LIKE :q_code OR s.name LIKE :q_service)';
            $params['q_code'] = $like;
            $params['q_service'] = $like;
        }
        if (!empty($filters['date_from'])) {
            $clauses[] = 'a.appointment_date >= :date_from';
            $params['date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $clauses[] = 'a.appointment_date <= :date_to';
            $params['date_to'] = $filters['date_to'];
        }

        return ['WHERE ' . implode(' AND ', $clauses), $params];
    }

    public static function adminFilters(array $filters): array
    {
        $clauses = ['1 = 1'];
        $params = [];

        if (!empty($filters['q'])) {
            $like = '%' . $filters['q'] . '%';
            $clauses[] = '(a.appointment_code LIKE :q_code OR u.full_name LIKE :q_name OR u.phone LIKE :q_phone OR u.email LIKE :q_email)';
            $params['q_code'] = $like;
            $params['q_name'] = $like;
            $params['q_phone'] = $like;
            $params['q_email'] = $like;
        }
        if (!empty($filters['date_from'])) {
            $clauses[] = 'a.appointment_date >= :date_from';
            $params['date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $clauses[] = 'a.appointment_date <= :date_to';
            $params['date_to'] = $filters['date_to'];
        }
        if (!empty($filters['user_id'])) {
            $clauses[] = 'a.user_id = :user_id';
            $params['user_id'] = (int) $filters['user_id'];
        }
        if (!empty($filters['service_id'])) {
            $clauses[] = 'a.service_id = :service_id';
            $params['service_id'] = (int) $filters['service_id'];
        }
        if (!empty($filters['staff_id'])) {
            $clauses[] = 'a.staff_id = :staff_id';
            $params['staff_id'] = (int) $filters['staff_id'];
        }
        if (!empty($filters['status']) && in_array($filters['status'], self::STATUSES, true)) {
            $clauses[] = 'a.status = :status';
            $params['status'] = $filters['status'];
        }

        return ['WHERE ' . implode(' AND ', $clauses), $params];
    }

    public static function statsForUser(int $userId): array
    {
        $row = self::one(
            'SELECT COUNT(*) AS total,
                    SUM(status = \'pending\') AS pending,
                    SUM(status = \'confirmed\') AS confirmed,
                    SUM(status = \'completed\') AS completed,
                    SUM(status = \'cancelled\') AS cancelled,
                    SUM(status IN (\'pending\',\'confirmed\') AND
                        (appointment_date > CURDATE() OR
                         (appointment_date = CURDATE() AND start_time >= CURTIME()))) AS upcoming
             FROM appointments WHERE user_id = :uid',
            ['uid' => $userId]
        );
        return array_map('intval', $row ?? []);
    }

    public static function statsForAdmin(): array
    {
        $row = self::one(
            'SELECT COUNT(*) AS total,
                    SUM(a.appointment_date = CURDATE()) AS today,
                    SUM(a.status = \'pending\') AS pending,
                    SUM(a.status = \'confirmed\') AS confirmed,
                    SUM(a.status = \'cancelled\') AS cancelled,
                    SUM(a.status = \'completed\') AS completed,
                    SUM(a.status = \'rejected\') AS rejected,
                    SUM(a.status = \'no_show\') AS no_show,
                    COALESCE(SUM(CASE WHEN a.status = \'completed\' THEN s.price ELSE 0 END), 0) AS revenue
             FROM appointments a JOIN services s ON s.id = a.service_id'
        );
        return array_map(static fn ($v) => (float) $v, $row ?? []);
    }

    // -----------------------------------------------------------------
    // Müsaitlik hesaplama
    // -----------------------------------------------------------------

    /**
     * Belirtilen tarih/hizmet/personel için saat dilimlerini döndürür.
     * İptal edilen, reddedilen ve tamamlanan randevular engel teşkil etmez.
     */
    public static function availableSlots(string $date, int $serviceId, ?int $staffId = null, ?int $userId = null): array
    {
        $service = Service::findActive($serviceId);
        if ($service === null) {
            return [];
        }

        $dateObj = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if ($dateObj === false || $dateObj->format('Y-m-d') !== $date) {
            return [];
        }

        $duration = max(1, (int) $service['duration_minutes']);
        $interval = max(5, (int) (setting('default_slot_interval', '30') ?: 30));
        $dayOfWeek = (int) $dateObj->format('N');
        $isToday = $date === date('Y-m-d');

        $staffList = $staffId !== null && $staffId > 0
            ? array_filter([Staff::findActive($staffId)])
            : Service::staffForService($serviceId);

        $result = [];
        foreach ($staffList as $person) {
            if (Holiday::existsFor((int) $person['id'], $date)) {
                continue;
            }

            $hours = WorkingHour::forStaffAndDay((int) $person['id'], $dayOfWeek);
            foreach ($hours as $hour) {
                $cursor = strtotime($date . ' ' . $hour['start_time']);
                $dayEnd = strtotime($date . ' ' . $hour['end_time']);
                if ($cursor === false || $dayEnd === false) {
                    continue;
                }

                while ($cursor + ($duration * 60) <= $dayEnd) {
                    if ($isToday && $cursor < time()) {
                        $cursor += $interval * 60;
                        continue;
                    }
                    $start = date('H:i:s', $cursor);
                    $end = date('H:i:s', $cursor + ($duration * 60));
                    $available = !self::hasConflict((int) $person['id'], $date, $start, $end, $userId);

                    $key = $start;
                    if (!isset($result[$key]) || ($available && !$result[$key]['available'])) {
                        $result[$key] = [
                            'staff_id' => (int) $person['id'],
                            'staff_name' => $person['full_name'],
                            'start_time' => $start,
                            'end_time' => $end,
                            'available' => $available,
                        ];
                    }
                    $cursor += $interval * 60;
                }
            }
        }

        ksort($result);
        return array_values($result);
    }

    private static function hasConflict(int $staffId, string $date, string $start, string $end, ?int $userId): bool
    {
        $sql = 'SELECT COUNT(*) FROM appointments
                WHERE appointment_date = :date
                  AND status IN (\'pending\',\'confirmed\')
                  AND start_time < :end_time AND end_time > :start_time';
        $params = ['date' => $date, 'end_time' => $end, 'start_time' => $start];

        if ($userId !== null && $userId > 0) {
            // Aynı kullanıcının farklı personellerle çakışan randevusu olmamalı.
            return Database::count($sql . ' AND (staff_id = :staff_id OR user_id = :user_id)', $params + [
                'staff_id' => $staffId,
                'user_id' => $userId,
            ]) > 0;
        }

        return Database::count($sql . ' AND staff_id = :staff_id', $params + ['staff_id' => $staffId]) > 0;
    }

    // -----------------------------------------------------------------
    // Randevu oluşturma (transaction + FOR UPDATE kilitleme)
    // -----------------------------------------------------------------

    public static function createBooking(array $input): array
    {
        $userId = (int) $input['user_id'];
        $serviceId = (int) $input['service_id'];
        $staffId = (int) $input['staff_id'];
        $date = (string) $input['appointment_date'];
        $start = (string) $input['start_time'];
        $note = trim((string) ($input['user_note'] ?? ''));

        return Database::transaction(static function (PDO $pdo) use ($userId, $serviceId, $staffId, $date, $start, $note): array {
            // 1) Hizmet ve personel satırlarını kilitle.
            $stmt = $pdo->prepare('SELECT * FROM services WHERE id = :id AND is_active = 1 FOR UPDATE');
            $stmt->execute(['id' => $serviceId]);
            $service = $stmt->fetch();
            if (!$service) {
                throw new ValidationException('Seçilen hizmet aktif değil.');
            }

            $stmt = $pdo->prepare('SELECT * FROM staff WHERE id = :id AND is_active = 1 FOR UPDATE');
            $stmt->execute(['id' => $staffId]);
            $staff = $stmt->fetch();
            if (!$staff) {
                throw new ValidationException('Seçilen personel aktif değil.');
            }

            $stmt = $pdo->prepare('SELECT 1 FROM staff_services WHERE staff_id = :sid AND service_id = :service FOR UPDATE');
            $stmt->execute(['sid' => $staffId, 'service' => $serviceId]);
            if (!$stmt->fetchColumn()) {
                throw new ValidationException('Bu personel seçilen hizmeti vermiyor.');
            }

            // 2) Tarih doğrulama.
            [$dateObj, $startTs, $endTs] = self::validateTiming($pdo, $date, $start, (int) $service['duration_minutes']);
            $dayOfWeek = (int) $dateObj->format('N');
            $end = date('H:i:s', $endTs);

            // 3) Tatil kontrolü (kilitli okuma).
            $stmt = $pdo->prepare(
                'SELECT id FROM holidays
                 WHERE holiday_date = :date AND (staff_id IS NULL OR staff_id = :sid) FOR UPDATE'
            );
            $stmt->execute(['date' => $date, 'sid' => $staffId]);
            if ($stmt->fetchColumn()) {
                throw new ValidationException('Seçilen tarih tatil veya kapalı gün olarak işaretli.');
            }

            // 4) Çalışma saati kontrolü (kilitli okuma).
            $stmt = $pdo->prepare(
                'SELECT * FROM working_hours
                 WHERE staff_id = :sid AND day_of_week = :day AND is_active = 1
                 ORDER BY start_time FOR UPDATE'
            );
            $stmt->execute(['sid' => $staffId, 'day' => $dayOfWeek]);
            $withinWorkingHours = false;
            while ($hour = $stmt->fetch()) {
                $whStart = strtotime($date . ' ' . $hour['start_time']);
                $whEnd = strtotime($date . ' ' . $hour['end_time']);
                if ($startTs >= $whStart && $endTs <= $whEnd) {
                    $withinWorkingHours = true;
                    break;
                }
            }
            if (!$withinWorkingHours) {
                throw new ValidationException('Seçilen saat personelin çalışma saatleri dışında.');
            }

            // 5) Çakışma kontrolü (kilitli okuma).
            self::assertNoConflict($pdo, $staffId, $userId, $date, $start, $end);

            // 6) Kayıt + bildirim + log.
            $code = generate_appointment_code($pdo);
            $stmt = $pdo->prepare(
                'INSERT INTO appointments
                 (appointment_code, user_id, service_id, staff_id, appointment_date, start_time, end_time, status, user_note)
                 VALUES (:code, :uid, :service, :staff, :date, :start, :end, \'pending\', :note)'
            );
            $stmt->execute([
                'code' => $code,
                'uid' => $userId,
                'service' => $serviceId,
                'staff' => $staffId,
                'date' => $date,
                'start' => $start,
                'end' => $end,
                'note' => $note !== '' ? $note : null,
            ]);
            $appointmentId = (int) $pdo->lastInsertId();

            $stmt = $pdo->prepare(
                'INSERT INTO notifications (user_id, appointment_id, title, message, type)
                 VALUES (:uid, :aid, :title, :message, \'appointment\')'
            );
            $stmt->execute([
                'uid' => $userId,
                'aid' => $appointmentId,
                'title' => 'Randevu talebiniz alındı',
                'message' => sprintf(
                    '%s numaralı randevunuz %s tarihinde %s - %s saatleri için oluşturuldu. Onay bekliyor.',
                    $code,
                    format_date($date),
                    format_time($start),
                    format_time($end)
                ),
            ]);

            $stmt = $pdo->prepare(
                'INSERT INTO appointment_logs (appointment_id, user_id, action, new_status, description)
                 VALUES (:aid, :uid, \'created\', \'pending\', :description)'
            );
            $stmt->execute([
                'aid' => $appointmentId,
                'uid' => $userId,
                'description' => 'Randevu kullanıcı tarafından oluşturuldu.',
            ]);

            return [
                'id' => $appointmentId,
                'code' => $code,
                'date' => $date,
                'start_time' => $start,
                'end_time' => $end,
            ];
        });
    }

    /** Tarih, saat ve ileri tarih sınırını doğrular; timestamps döner. */
    private static function validateTiming(PDO $pdo, string $date, string $start, int $duration): array
    {
        $dateObj = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if ($dateObj === false || $dateObj->format('Y-m-d') !== $date) {
            throw new ValidationException('Geçerli bir tarih seçin.');
        }
        if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d(:00)?$/', $start)) {
            throw new ValidationException('Geçerli bir saat seçin.');
        }

        $today = new DateTimeImmutable('today');
        if ($dateObj < $today) {
            throw new ValidationException('Geçmiş tarihe randevu oluşturulamaz.');
        }

        $advance = max(1, (int) (setting('appointment_advance_days', '60') ?: 60));
        $maxDate = $today->modify('+' . $advance . ' days');
        if ($dateObj > $maxDate) {
            throw new ValidationException("En fazla {$advance} gün ilerisi için randevu alabilirsiniz.");
        }

        $startTs = strtotime($date . ' ' . substr($start, 0, 5) . ':00');
        if ($startTs < time()) {
            throw new ValidationException('Geçmiş saate randevu oluşturulamaz.');
        }
        $endTs = $startTs + ($duration * 60);
        if (date('Y-m-d', $endTs) !== $date) {
            throw new ValidationException('Randevu süresi çalışma gününü aşıyor.');
        }

        return [$dateObj, $startTs, $endTs];
    }

    private static function assertNoConflict(PDO $pdo, int $staffId, int $userId, string $date, string $start, string $end, ?int $excludeId = null): void
    {
        $sql = 'SELECT id FROM appointments
                WHERE appointment_date = :date
                  AND status IN (\'pending\',\'confirmed\')
                  AND start_time < :end_time AND end_time > :start_time
                  AND (staff_id = :staff_id OR user_id = :user_id)';
        $params = [
            'date' => $date,
            'end_time' => $end,
            'start_time' => $start,
            'staff_id' => $staffId,
            'user_id' => $userId,
        ];
        if ($excludeId !== null) {
            $sql .= ' AND id <> :exclude_id';
            $params['exclude_id'] = $excludeId;
        }
        $sql .= ' FOR UPDATE';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        if ($stmt->fetchColumn()) {
            throw new ValidationException('Seçilen saat dolu veya çakışan bir randevunuz var. Lütfen başka bir saat seçin.');
        }
    }

    // -----------------------------------------------------------------
    // İptal, değiştirme, durum güncelleme
    // -----------------------------------------------------------------

    public static function cancel(int $id, int $actorId, string $reason, bool $byAdmin = false): array
    {
        return Database::transaction(static function (PDO $pdo) use ($id, $actorId, $reason, $byAdmin): array {
            $stmt = $pdo->prepare(self::selectSql() . ' WHERE a.id = :id FOR UPDATE');
            $stmt->execute(['id' => $id]);
            $appointment = $stmt->fetch();
            if (!$appointment) {
                throw new ValidationException('Randevu bulunamadı.');
            }
            if (!$byAdmin && (int) $appointment['user_id'] !== $actorId) {
                throw new ValidationException('Bu randevuyu iptal etme yetkiniz yok.');
            }
            if (!in_array($appointment['status'], self::ACTIVE_STATUSES, true)) {
                throw new ValidationException('Bu randevu zaten iptal edilmiş veya sonuçlanmış.');
            }

            if (!$byAdmin) {
                $limit = max(0, (int) (setting('appointment_cancellation_limit', '24') ?: 0));
                $appointmentAt = strtotime($appointment['appointment_date'] . ' ' . $appointment['start_time']);
                if ($limit > 0 && ($appointmentAt - time()) < ($limit * 3600)) {
                    throw new ValidationException("Randevunuzu başlangıçtan en az {$limit} saat önce iptal edebilirsiniz.");
                }
            }

            $reason = $reason !== '' ? mb_substr($reason, 0, 500) : 'Kullanıcı tarafından iptal edildi.';
            $stmt = $pdo->prepare(
                'UPDATE appointments
                 SET status = \'cancelled\', cancellation_reason = :reason,
                     cancelled_by = :actor, cancelled_at = NOW()
                 WHERE id = :id'
            );
            $stmt->execute(['reason' => $reason, 'actor' => $actorId, 'id' => $id]);

            self::insertNotification(
                $pdo,
                (int) $appointment['user_id'],
                $id,
                'Randevunuz iptal edildi',
                sprintf('%s numaralı randevunuz iptal edildi. Neden: %s', $appointment['appointment_code'], $reason),
                'cancellation'
            );
            self::insertLog($pdo, $id, $actorId, 'cancelled', $appointment['status'], 'cancelled', $reason);

            return ['id' => $id, 'code' => $appointment['appointment_code']];
        });
    }

    public static function reschedule(int $id, int $userId, string $date, string $start): array
    {
        return Database::transaction(static function (PDO $pdo) use ($id, $userId, $date, $start): array {
            $stmt = $pdo->prepare(self::selectSql() . ' WHERE a.id = :id AND a.user_id = :uid FOR UPDATE');
            $stmt->execute(['id' => $id, 'uid' => $userId]);
            $appointment = $stmt->fetch();
            if (!$appointment) {
                throw new ValidationException('Randevu bulunamadı veya size ait değil.');
            }
            if (!in_array($appointment['status'], self::ACTIVE_STATUSES, true)) {
                throw new ValidationException('Bu randevu değiştirilemez.');
            }

            [$dateObj, $startTs, $endTs] = self::validateTiming($pdo, $date, $start, (int) $appointment['duration_minutes']);
            $end = date('H:i:s', $endTs);
            $staffId = (int) $appointment['staff_id'];

            $stmt = $pdo->prepare(
                'SELECT id FROM holidays
                 WHERE holiday_date = :date AND (staff_id IS NULL OR staff_id = :sid) FOR UPDATE'
            );
            $stmt->execute(['date' => $date, 'sid' => $staffId]);
            if ($stmt->fetchColumn()) {
                throw new ValidationException('Seçilen tarih tatil veya kapalı gün.');
            }

            $stmt = $pdo->prepare(
                'SELECT * FROM working_hours
                 WHERE staff_id = :sid AND day_of_week = :day AND is_active = 1 FOR UPDATE'
            );
            $stmt->execute(['sid' => $staffId, 'day' => (int) $dateObj->format('N')]);
            $valid = false;
            while ($hour = $stmt->fetch()) {
                if ($startTs >= strtotime($date . ' ' . $hour['start_time'])
                    && $endTs <= strtotime($date . ' ' . $hour['end_time'])) {
                    $valid = true;
                    break;
                }
            }
            if (!$valid) {
                throw new ValidationException('Yeni saat çalışma saatleri dışında.');
            }

            self::assertNoConflict($pdo, $staffId, $userId, $date, $start, $end, $id);

            $stmt = $pdo->prepare(
                'UPDATE appointments
                 SET appointment_date = :date, start_time = :start, end_time = :end, status = \'pending\'
                 WHERE id = :id'
            );
            $stmt->execute(['date' => $date, 'start' => $start, 'end' => $end, 'id' => $id]);

            self::insertNotification(
                $pdo,
                $userId,
                $id,
                'Randevunuz güncellendi',
                sprintf(
                    '%s numaralı randevunuz %s %s olarak değiştirildi. Yeniden onay bekliyor.',
                    $appointment['appointment_code'],
                    format_date($date),
                    format_time($start)
                ),
                'appointment'
            );
            self::insertLog(
                $pdo,
                $id,
                $userId,
                'rescheduled',
                $appointment['status'],
                'pending',
                sprintf('%s %s -> %s %s', $appointment['appointment_date'], format_time($appointment['start_time']), $date, format_time($start))
            );

            return ['id' => $id, 'code' => $appointment['appointment_code']];
        });
    }

    public static function changeStatus(int $id, string $status, int $actorId, ?string $note = null): array
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new ValidationException('Geçersiz randevu durumu.');
        }

        return Database::transaction(static function (PDO $pdo) use ($id, $status, $actorId, $note): array {
            $stmt = $pdo->prepare(self::selectSql() . ' WHERE a.id = :id FOR UPDATE');
            $stmt->execute(['id' => $id]);
            $appointment = $stmt->fetch();
            if (!$appointment) {
                throw new ValidationException('Randevu bulunamadı.');
            }

            $params = ['status' => $status, 'id' => $id];
            $extra = '';
            if ($status === 'cancelled') {
                $extra = ', cancellation_reason = :reason, cancelled_by = :actor, cancelled_at = NOW()';
                $params['reason'] = $note !== '' && $note !== null ? mb_substr($note, 0, 500) : 'Yönetici tarafından iptal edildi.';
                $params['actor'] = $actorId;
            }
            if ($note !== null && $note !== '') {
                $extra .= ', admin_note = :admin_note';
                $params['admin_note'] = mb_substr($note, 0, 1000);
            }

            $stmt = $pdo->prepare("UPDATE appointments SET status = :status{$extra} WHERE id = :id");
            $stmt->execute($params);

            $messages = [
                'confirmed' => 'Randevunuz onaylandı.',
                'rejected' => 'Randevu talebiniz reddedildi.',
                'cancelled' => 'Randevunuz yönetici tarafından iptal edildi.',
                'completed' => 'Randevunuz tamamlandı olarak işaretlendi.',
                'no_show' => 'Randevunuza gelmediğiniz kaydedildi.',
                'pending' => 'Randevunuz yeniden onaya gönderildi.',
            ];

            self::insertNotification(
                $pdo,
                (int) $appointment['user_id'],
                $id,
                'Randevu durumu güncellendi',
                sprintf('%s numaralı randevu: %s', $appointment['appointment_code'], $messages[$status] ?? 'Durum güncellendi.'),
                $status === 'cancelled' ? 'cancellation' : 'appointment'
            );
            self::insertLog($pdo, $id, $actorId, 'status_changed', $appointment['status'], $status, $note);

            return ['id' => $id, 'code' => $appointment['appointment_code'], 'status' => $status];
        });
    }

    private static function insertNotification(PDO $pdo, int $userId, int $appointmentId, string $title, string $message, string $type): void
    {
        $stmt = $pdo->prepare(
            'INSERT INTO notifications (user_id, appointment_id, title, message, type)
             VALUES (:uid, :aid, :title, :message, :type)'
        );
        $stmt->execute([
            'uid' => $userId,
            'aid' => $appointmentId,
            'title' => mb_substr($title, 0, 200),
            'message' => $message,
            'type' => in_array($type, Notification::TYPES, true) ? $type : 'system',
        ]);
    }

    private static function insertLog(PDO $pdo, int $appointmentId, ?int $userId, string $action, ?string $old, ?string $new, ?string $description): void
    {
        $stmt = $pdo->prepare(
            'INSERT INTO appointment_logs (appointment_id, user_id, action, old_status, new_status, description)
             VALUES (:aid, :uid, :action, :old, :new, :description)'
        );
        $stmt->execute([
            'aid' => $appointmentId,
            'uid' => $userId,
            'action' => $action,
            'old' => $old,
            'new' => $new,
            'description' => $description,
        ]);
    }

    // -----------------------------------------------------------------
    // Raporlama / grafikler
    // -----------------------------------------------------------------

    public static function chartData(): array
    {
        $dailyRows = self::q(
            'SELECT DATE_FORMAT(appointment_date, \'%Y-%m-%d\') AS label, COUNT(*) AS total
             FROM appointments
             WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
             GROUP BY label ORDER BY label ASC'
        );

        $weeklyRows = self::q(
            'SELECT DATE_FORMAT(DATE_SUB(appointment_date, INTERVAL WEEKDAY(appointment_date) DAY), \'%Y-%m-%d\') AS label,
                    COUNT(*) AS total
             FROM appointments
             WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 49 DAY)
             GROUP BY label ORDER BY label ASC'
        );

        $monthlyRows = self::q(
            'SELECT DATE_FORMAT(appointment_date, \'%Y-%m\') AS label, COUNT(*) AS total
             FROM appointments
             WHERE appointment_date >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH)
             GROUP BY label ORDER BY label ASC'
        );

        $services = self::q(
            'SELECT s.name AS label, COUNT(a.id) AS total
             FROM services s LEFT JOIN appointments a ON a.service_id = s.id
             GROUP BY s.id, s.name HAVING total > 0 ORDER BY total DESC LIMIT 8'
        );

        $statuses = self::q(
            'SELECT status AS label, COUNT(*) AS total FROM appointments GROUP BY status ORDER BY total DESC'
        );

        return [
            'daily' => self::fillSeries($dailyRows, 7, 'Y-m-d', 'd.m'),
            'weekly' => self::fillSeries($weeklyRows, 7, 'Y-m-d', 'd.m', 7),
            'monthly' => self::fillSeries($monthlyRows, 6, 'Y-m', 'm.Y'),
            'services' => $services,
            'statuses' => $statuses,
        ];
    }

    private static function fillSeries(array $rows, int $count, string $format, string $displayFormat, int $stepDays = 1): array
    {
        $map = [];
        foreach ($rows as $row) {
            $map[$row['label']] = (int) $row['total'];
        }

        $result = [];
        if ($format === 'Y-m') {
            $cursor = new DateTimeImmutable('first day of -' . ($count - 1) . ' months');
            for ($i = 0; $i < $count; $i++) {
                $key = $cursor->format($format);
                $result[] = ['label' => $cursor->format($displayFormat), 'total' => $map[$key] ?? 0];
                $cursor = $cursor->modify('+1 month');
            }
        } else {
            $cursor = (new DateTimeImmutable('today'))->modify('-' . (($count - 1) * $stepDays) . ' days');
            if ($stepDays > 1) {
                $cursor = $cursor->modify('-' . (int) $cursor->format('N') . ' +1 day'); // pazartesiye hizala
            }
            for ($i = 0; $i < $count; $i++) {
                $key = $cursor->format($format);
                $result[] = ['label' => $cursor->format($displayFormat), 'total' => $map[$key] ?? 0];
                $cursor = $cursor->modify('+' . $stepDays . ' days');
            }
        }

        return $result;
    }

    public static function exportRows(array $filters): array
    {
        $rows = [['Randevu Kodu', 'Kullanıcı', 'Telefon', 'Hizmet', 'Personel', 'Tarih', 'Başlangıç', 'Bitiş', 'Durum', 'Not']];
        foreach (self::allAdmin($filters) as $row) {
            $rows[] = [
                $row['appointment_code'],
                $row['user_name'],
                $row['user_phone'],
                $row['service_name'],
                $row['staff_name'] ?? '-',
                $row['appointment_date'],
                format_time($row['start_time']),
                format_time($row['end_time']),
                status_label($row['status']),
                str_replace(["\r", "\n"], ' ', (string) $row['user_note']),
            ];
        }
        return $rows;
    }
}
