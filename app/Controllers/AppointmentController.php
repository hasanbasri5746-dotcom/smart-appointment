<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Exceptions\ValidationException;
use App\Helpers\Validator;
use App\Models\Appointment;
use App\Models\AppointmentLog;
use App\Models\Category;
use App\Models\Review;
use App\Models\Service;
use App\Models\Staff;
use DateTimeImmutable;

final class AppointmentController extends Controller
{
    // -------------------------------------------------------------
    // Sihirbaz
    // -------------------------------------------------------------
    public function create(): void
    {
        $serviceId = (int) ($_GET['service_id'] ?? 0);
        $this->view('appointments.wizard', [
            'title' => 'Randevu Oluştur',
            'categories' => Category::active(),
            'services' => $serviceId > 0 ? Service::activeByCategory((int) (Service::find($serviceId)['category_id'] ?? 0)) : [],
            'staff' => $serviceId > 0 ? Service::staffForService($serviceId) : [],
            'preselectedService' => $serviceId,
            'preselectedDate' => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_GET['date'] ?? '')) ? (string) $_GET['date'] : date('Y-m-d'),
            'maxDate' => date('Y-m-d', strtotime('+' . max(1, (int) $this->setting('appointment_advance_days', '60')) . ' days')),
            'edit' => null,
        ]);
    }

    public function createPost(): void
    {
        $validator = Validator::make($_POST, [
            'service_id' => 'required|integer',
            'staff_id' => 'required|integer',
            'appointment_date' => 'required|date',
            'start_time' => 'required|time',
            'user_note' => 'max:1000',
        ]);

        if ($validator->fails()) {
            flash('errors', $validator->errors());
            flash('input', $validator->validated());
            $this->backToWizard($validator->validated());
        }

        $data = $validator->validated();
        $data['user_id'] = auth()->id();

        try {
            $appointment = Appointment::createBooking($data);
            flash('success', "Randevunuz oluşturuldu ({$appointment['code']}). Onaylandığında bildirim alacaksınız.");
            redirect('/randevularim?highlight=' . urlencode($appointment['code']));
        } catch (ValidationException $e) {
            flash('error', $e->getMessage());
            flash('input', $data);
            $this->backToWizard($data);
        }
    }

    private function backToWizard(array $input): never
    {
        $query = http_build_query(array_filter([
            'service_id' => $input['service_id'] ?? null,
            'date' => $input['appointment_date'] ?? null,
        ]));
        redirect('/randevu-olustur' . ($query ? '?' . $query : ''));
    }

    // -------------------------------------------------------------
    // AJAX uç noktaları
    // -------------------------------------------------------------
    public function services(): void
    {
        $categoryId = (int) ($_GET['category_id'] ?? 0);
        $this->json([
            'data' => $categoryId > 0 ? Service::activeByCategory($categoryId) : [],
        ]);
    }

    public function staff(): void
    {
        $serviceId = (int) ($_GET['service_id'] ?? 0);
        $this->json(['data' => $serviceId > 0 ? Service::staffForService($serviceId) : []]);
    }

    public function slots(): void
    {
        $serviceId = (int) ($_GET['service_id'] ?? 0);
        $staffId = (int) ($_GET['staff_id'] ?? 0);
        $date = (string) ($_GET['date'] ?? '');

        if ($serviceId <= 0 || $date === '') {
            $this->json(['data' => []], 422);
        }

        $this->json([
            'data' => Appointment::availableSlots($date, $serviceId, $staffId > 0 ? $staffId : null, auth()->id()),
        ]);
    }

    // -------------------------------------------------------------
    // Kullanıcı randevuları
    // -------------------------------------------------------------
    public function index(): void
    {
        $this->renderAppointments('Randevularım', '/randevularim', $_GET);
    }

    public function history(): void
    {
        $query = $_GET;
        $query['period'] = 'past';
        $this->renderAppointments('Geçmiş Randevular', '/gecmis-randevular', $query);
    }

    /** Kullanıcının kendi randevularını gösteren aylık takvim. */
    public function calendar(): void
    {
        $raw = trim((string) ($_GET['ay'] ?? ''));
        $month = DateTimeImmutable::createFromFormat('!Y-m', $raw);
        if ($month === false || $month->format('Y-m') !== $raw) {
            $month = new DateTimeImmutable('first day of this month');
        }

        $rows = Appointment::calendarRowsForUser(auth()->id(), $month->format('Y-m-d'), $month->format('Y-m-t'));
        $byDate = [];
        foreach ($rows as $row) {
            $byDate[$row['appointment_date']][] = $row;
        }

        $cells = [];
        for ($i = 0, $startWeekday = (int) $month->format('N') - 1; $i < $startWeekday; $i++) {
            $cells[] = null; // Pazartesi = 0
        }
        $daysInMonth = (int) $month->format('t');
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $cells[] = $month->setDate((int) $month->format('Y'), (int) $month->format('m'), $day);
        }
        while (count($cells) % 7 !== 0) {
            $cells[] = null;
        }

        $this->view('appointments.calendar', [
            'title' => 'Randevu Takvimim',
            'month' => $month,
            'prevMonth' => $month->modify('first day of previous month')->format('Y-m'),
            'nextMonth' => $month->modify('first day of next month')->format('Y-m'),
            'weeks' => array_chunk($cells, 7),
            'byDate' => $byDate,
            'total' => count($rows),
        ]);
    }

    private function renderAppointments(string $title, string $listPath, array $query): void
    {
        $filters = [
            'status' => (string) ($query['status'] ?? ''),
            'period' => (string) ($query['period'] ?? ''),
            'q' => trim((string) ($query['q'] ?? '')),
        ];
        $perPage = max(5, (int) ($this->setting('items_per_page', '10') ?: 10));
        $page = max(1, (int) ($query['p'] ?? 1));
        $total = Appointment::countForUser(auth()->id(), $filters);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);

        $this->view('appointments.index', [
            'title' => $title,
            'listPath' => $listPath,
            'appointments' => Appointment::forUser(auth()->id(), $filters, $perPage, ($page - 1) * $perPage),
            'filters' => $filters,
            'stats' => Appointment::statsForUser(auth()->id()),
            'page' => $page,
            'pages' => $pages,
            'total' => $total,
            'perPage' => $perPage,
            'highlight' => (string) ($query['highlight'] ?? ''),
        ]);
    }

    public function show(int $id): void
    {
        $appointment = Appointment::findOwned($id, auth()->id());
        if ($appointment === null) {
            $this->abort(404, 'Randevu bulunamadı veya size ait değil.');
        }

        $this->view('appointments.show', [
            'title' => 'Randevu Detayı',
            'appointment' => $appointment,
            'logs' => AppointmentLog::forAppointment($id),
            'review' => Review::forAppointment($id),
            'cancellationLimit' => (int) ($this->setting('appointment_cancellation_limit', '24') ?: 0),
        ]);
    }

    public function cancelPost(int $id): void
    {
        try {
            $result = Appointment::cancel($id, auth()->id(), trim((string) ($_POST['cancellation_reason'] ?? '')));
            flash('success', "Randevunuz iptal edildi ({$result['code']}).");
        } catch (ValidationException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/randevularim/' . $id);
    }

    public function edit(int $id): void
    {
        $appointment = Appointment::findOwned($id, auth()->id());
        if ($appointment === null) {
            $this->abort(404, 'Randevu bulunamadı veya size ait değil.');
        }
        if (!in_array($appointment['status'], Appointment::ACTIVE_STATUSES, true)) {
            flash('error', 'Bu randevu değiştirilemez.');
            redirect('/randevularim/' . $id);
        }

        $this->view('appointments.edit', [
            'title' => 'Randevuyu Değiştir',
            'appointment' => $appointment,
            'maxDate' => date('Y-m-d', strtotime('+' . max(1, (int) $this->setting('appointment_advance_days', '60')) . ' days')),
        ]);
    }

    public function updatePost(int $id): void
    {
        $validator = Validator::make($_POST, [
            'appointment_date' => 'required|date',
            'start_time' => 'required|time',
        ]);

        if ($validator->fails()) {
            flash('errors', $validator->errors());
            redirect('/randevularim/' . $id . '/degistir');
        }

        try {
            Appointment::reschedule(
                $id,
                auth()->id(),
                (string) $_POST['appointment_date'],
                (string) $_POST['start_time']
            );
            flash('success', 'Randevunuz güncellendi. Yeni tarih için onay bekleniyor.');
            redirect('/randevularim/' . $id);
        } catch (ValidationException $e) {
            flash('error', $e->getMessage());
            redirect('/randevularim/' . $id . '/degistir');
        }
    }
}
