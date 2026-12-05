<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Exceptions\ValidationException;
use App\Helpers\Csrf;
use App\Helpers\Database;
use App\Helpers\Response;
use App\Helpers\Validator;
use App\Models\Appointment;
use App\Models\Category;
use App\Models\Holiday;
use App\Models\Review;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\User;
use App\Models\WorkingHour;
use DateTimeImmutable;

final class AdminController extends Controller
{
    protected string $layout = 'admin';

    // -----------------------------------------------------------------
    // Dashboard
    // -----------------------------------------------------------------
    public function dashboard(): void
    {
        $stats = Appointment::statsForAdmin();
        $charts = Appointment::chartData();

        $statusRows = [];
        foreach (Appointment::STATUSES as $status) {
            $statusRows[$status] = (int) ($stats[$status] ?? 0);
        }

        $this->view('admin.dashboard', [
            'title' => 'Yönetim Paneli',
            'stats' => $stats,
            'charts' => $charts,
            'statusRows' => $statusRows,
            'usersCount' => User::countAll(),
            'staffCount' => Staff::countActive(),
            'serviceCount' => Service::countActive(),
            'upcoming' => Appointment::allAdmin(['date_from' => date('Y-m-d')], 8),
            'recentUsers' => User::allWithFilters([], 6),
        ]);
    }

    public function calendar(): void
    {
        $raw = trim((string) ($_GET['ay'] ?? ''));
        $month = DateTimeImmutable::createFromFormat('!Y-m', $raw);
        if ($month === false || $month->format('Y-m') !== $raw) {
            $month = new DateTimeImmutable('first day of this month');
        }

        $rows = Appointment::calendarRows($month->format('Y-m-d'), $month->format('Y-m-t'));
        $byDate = [];
        foreach ($rows as $row) {
            $byDate[$row['appointment_date']][] = $row;
        }

        $cells = [];
        $startWeekday = (int) $month->format('N') - 1; // Pazartesi = 0
        for ($i = 0; $i < $startWeekday; $i++) {
            $cells[] = null;
        }
        $daysInMonth = (int) $month->format('t');
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $cells[] = $month->setDate((int) $month->format('Y'), (int) $month->format('m'), $day);
        }
        while (count($cells) % 7 !== 0) {
            $cells[] = null;
        }

        $this->view('admin.calendar', [
            'title' => 'Randevu Takvimi',
            'month' => $month,
            'prevMonth' => $month->modify('first day of previous month')->format('Y-m'),
            'nextMonth' => $month->modify('first day of next month')->format('Y-m'),
            'weeks' => array_chunk($cells, 7),
            'byDate' => $byDate,
            'total' => count($rows),
        ]);
    }

    public function reviews(): void
    {
        $this->view('admin.reviews', [
            'title' => 'Randevu Yorumları',
            'reviews' => Review::allDetailed(200),
        ]);
    }

    // -----------------------------------------------------------------
    // Randevu yönetimi
    // -----------------------------------------------------------------
    public function appointments(): void
    {
        $filters = $this->appointmentFilters();
        $perPage = max(5, (int) ($this->setting('items_per_page', '10') ?: 10));
        $page = max(1, (int) ($_GET['p'] ?? 1));
        $total = Appointment::countAdmin($filters);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);

        $this->view('admin.appointments', [
            'title' => 'Randevu Yönetimi',
            'appointments' => Appointment::allAdmin($filters, $perPage, ($page - 1) * $perPage),
            'filters' => $filters,
            'users' => User::allWithFilters([], 0),
            'services' => Service::allWithCategory(),
            'staff' => Staff::active(),
            'page' => $page,
            'pages' => $pages,
            'total' => $total,
            'perPage' => $perPage,
        ]);
    }

    public function appointmentShow(int $id): void
    {
        $appointment = Appointment::findDetailed($id);
        if ($appointment === null) {
            $this->abort(404, 'Randevu bulunamadı.');
        }

        $this->view('admin.appointment_show', [
            'title' => 'Randevu Detayı',
            'appointment' => $appointment,
            'logs' => \App\Models\AppointmentLog::forAppointment($id),
        ]);
    }

    public function updateStatus(int $id): void
    {
        $status = (string) ($_POST['status'] ?? '');
        try {
            $result = Appointment::changeStatus(
                $id,
                $status,
                auth()->id(),
                isset($_POST['admin_note']) ? trim((string) $_POST['admin_note']) : null
            );
            flash('success', 'Randevu durumu "' . status_label($result['status']) . '" olarak güncellendi.');
        } catch (ValidationException $e) {
            flash('error', $e->getMessage());
        }
        redirect('/admin/randevular/' . $id);
    }

    public function export(): void
    {
        $filters = [];
        foreach (['q', 'date_from', 'date_to', 'user_id', 'service_id', 'staff_id', 'status'] as $key) {
            if (isset($_POST[$key])) {
                $filters[$key] = trim((string) $_POST[$key]);
            }
        }
        Response::csv('randevular-' . date('Y-m-d-His') . '.csv', Appointment::exportRows($filters));
    }

    private function appointmentFilters(): array
    {
        return [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'date_from' => (string) ($_GET['date_from'] ?? ''),
            'date_to' => (string) ($_GET['date_to'] ?? ''),
            'user_id' => (int) ($_GET['user_id'] ?? 0),
            'service_id' => (int) ($_GET['service_id'] ?? 0),
            'staff_id' => (int) ($_GET['staff_id'] ?? 0),
            'status' => (string) ($_GET['status'] ?? ''),
        ];
    }

    // -----------------------------------------------------------------
    // Kullanıcı yönetimi
    // -----------------------------------------------------------------
    public function users(): void
    {
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'role' => (string) ($_GET['role'] ?? ''),
            'is_active' => (string) ($_GET['is_active'] ?? ''),
        ];
        $perPage = max(5, (int) ($this->setting('items_per_page', '10') ?: 10));
        $page = max(1, (int) ($_GET['p'] ?? 1));
        $total = User::countWithFilters($filters);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);

        $this->view('admin.users', [
            'title' => 'Kullanıcı Yönetimi',
            'users' => User::allWithFilters($filters, $perPage, ($page - 1) * $perPage),
            'filters' => $filters,
            'page' => $page,
            'pages' => $pages,
            'total' => $total,
        ]);
    }

    public function userEdit(int $id): void
    {
        $user = User::find($id);
        if ($user === null) {
            $this->abort(404, 'Kullanıcı bulunamadı.');
        }
        $this->view('admin.user_form', ['title' => 'Kullanıcı Düzenle', 'user' => $user]);
    }

    public function userUpdate(int $id): void
    {
        $user = User::find($id);
        if ($user === null) {
            $this->abort(404, 'Kullanıcı bulunamadı.');
        }

        $validator = Validator::make($_POST, [
            'full_name' => 'required|min:3|max:150',
            'email' => 'required|email|max:190|unique:users,email,' . $id,
            'phone' => 'required|phone|max:25',
            'role' => 'required|in:user,admin',
        ]);

        if ($validator->fails()) {
            flash('errors', $validator->errors());
            redirect('/admin/kullanicilar/' . $id);
        }

        $data = $validator->validated();
        if ($user['id'] == auth()->id() && $data['role'] !== 'admin') {
            flash('error', 'Kendi yönetici yetkinizi kaldıramazsınız.');
            redirect('/admin/kullanicilar/' . $id);
        }

        User::update($id, $data);
        flash('success', 'Kullanıcı bilgileri güncellendi.');
        redirect('/admin/kullanicilar');
    }

    public function userToggle(int $id): void
    {
        $user = User::find($id);
        if ($user === null) {
            $this->abort(404, 'Kullanıcı bulunamadı.');
        }
        if ($user['id'] == auth()->id()) {
            flash('error', 'Kendi hesabınızı pasife alamazsınız.');
            redirect('/admin/kullanicilar');
        }
        User::setActive($id, (int) $user['is_active'] !== 1);
        flash('success', 'Kullanıcı durumu güncellendi.');
        redirect('/admin/kullanicilar');
    }

    // -----------------------------------------------------------------
    // Kategori yönetimi
    // -----------------------------------------------------------------
    public function categories(): void
    {
        $this->view('admin.categories', [
            'title' => 'Hizmet Kategorileri',
            'categories' => Category::allOrdered(),
        ]);
    }

    public function categoryStore(): void
    {
        $validator = Validator::make($_POST, [
            'name' => 'required|min:2|max:150|unique:categories,name',
            'description' => 'max:2000',
        ]);
        if ($validator->fails()) {
            flash('errors', $validator->errors());
            redirect('/admin/kategoriler');
        }
        $data = $validator->validated();
        Category::insert([
            'name' => $data['name'],
            'description' => ($data['description'] ?? '') !== '' ? ($data['description'] ?? '') : null,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ]);
        flash('success', 'Kategori eklendi.');
        redirect('/admin/kategoriler');
    }

    public function categoryUpdate(int $id): void
    {
        $category = Category::find($id);
        if ($category === null) {
            $this->abort(404, 'Kategori bulunamadı.');
        }
        $validator = Validator::make($_POST, [
            'name' => 'required|min:2|max:150|unique:categories,name,' . $id,
            'description' => 'max:2000',
        ]);
        if ($validator->fails()) {
            flash('errors', $validator->errors());
            redirect('/admin/kategoriler');
        }
        $data = $validator->validated();
        Category::update($id, [
            'name' => $data['name'],
            'description' => ($data['description'] ?? '') !== '' ? ($data['description'] ?? '') : null,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ]);
        if (!isset($_POST['is_active'])) {
            Category::deactivate($id);
        }
        flash('success', 'Kategori güncellendi.');
        redirect('/admin/kategoriler');
    }

    // -----------------------------------------------------------------
    // Hizmet yönetimi
    // -----------------------------------------------------------------
    public function services(): void
    {
        $this->view('admin.services', [
            'title' => 'Hizmet Yönetimi',
            'services' => Service::allWithCategory(),
            'categories' => Category::allOrdered(),
            'staff' => Staff::active(),
        ]);
    }

    public function serviceStore(): void
    {
        $data = $this->validateService();
        if ($data === null) {
            redirect('/admin/hizmetler');
        }
        $serviceId = Service::insert([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'description' => ($data['description'] ?? '') !== '' ? ($data['description'] ?? '') : null,
            'duration_minutes' => $data['duration_minutes'],
            'price' => $data['price'],
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ]);
        Service::syncStaff($serviceId, $this->ids('staff_ids'));
        flash('success', 'Hizmet eklendi.');
        redirect('/admin/hizmetler');
    }

    public function serviceUpdate(int $id): void
    {
        if (Service::find($id) === null) {
            $this->abort(404, 'Hizmet bulunamadı.');
        }
        $data = $this->validateService();
        if ($data === null) {
            redirect('/admin/hizmetler');
        }
        Service::update($id, [
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'description' => ($data['description'] ?? '') !== '' ? ($data['description'] ?? '') : null,
            'duration_minutes' => $data['duration_minutes'],
            'price' => $data['price'],
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ]);
        Service::syncStaff($id, $this->ids('staff_ids'));
        flash('success', 'Hizmet güncellendi.');
        redirect('/admin/hizmetler');
    }

    public function serviceToggle(int $id): void
    {
        $service = Service::find($id);
        if ($service === null) {
            $this->abort(404, 'Hizmet bulunamadı.');
        }
        Service::update($id, ['is_active' => (int) $service['is_active'] !== 1 ? 1 : 0]);
        flash('success', 'Hizmet durumu güncellendi.');
        redirect('/admin/hizmetler');
    }

    private function validateService(): ?array
    {
        $validator = Validator::make($_POST, [
            'name' => 'required|min:2|max:150',
            'category_id' => 'required|integer',
            'duration_minutes' => 'required|integer',
            'price' => 'required|numeric',
            'description' => 'max:2000',
        ]);
        if ($validator->fails()) {
            flash('errors', $validator->errors());
            return null;
        }
        $data = $validator->validated();
        if (Category::find((int) $data['category_id']) === null || (int) $data['duration_minutes'] < 5) {
            flash('error', 'Geçersiz kategori veya hizmet süresi (en az 5 dakika).');
            return null;
        }
        return $data;
    }

    // -----------------------------------------------------------------
    // Personel yönetimi
    // -----------------------------------------------------------------
    public function staff(): void
    {
        $this->view('admin.staff', [
            'title' => 'Personel Yönetimi',
            'staff' => Staff::allWithServices(),
            'services' => Service::allOrdered(),
        ]);
    }

    public function staffStore(): void
    {
        $data = $this->validateStaff();
        if ($data === null) {
            redirect('/admin/personeller');
        }
        $staffId = Staff::insert([
            'user_id' => !empty($data['user_id']) ? (int) $data['user_id'] : null,
            'full_name' => $data['full_name'],
            'email' => ($data['email'] ?? '') !== '' ? ($data['email'] ?? '') : null,
            'phone' => ($data['phone'] ?? '') !== '' ? ($data['phone'] ?? '') : null,
            'description' => ($data['description'] ?? '') !== '' ? ($data['description'] ?? '') : null,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ]);
        Staff::syncServices($staffId, $this->ids('service_ids'));
        WorkingHour::replaceForStaff($staffId, $this->hoursFromRequest());
        flash('success', 'Personel eklendi.');
        redirect('/admin/personeller');
    }

    public function staffUpdate(int $id): void
    {
        if (Staff::find($id) === null) {
            $this->abort(404, 'Personel bulunamadı.');
        }
        $data = $this->validateStaff();
        if ($data === null) {
            redirect('/admin/personeller');
        }
        Staff::update($id, [
            'user_id' => !empty($data['user_id']) ? (int) $data['user_id'] : null,
            'full_name' => $data['full_name'],
            'email' => ($data['email'] ?? '') !== '' ? ($data['email'] ?? '') : null,
            'phone' => ($data['phone'] ?? '') !== '' ? ($data['phone'] ?? '') : null,
            'description' => ($data['description'] ?? '') !== '' ? ($data['description'] ?? '') : null,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ]);
        Staff::syncServices($id, $this->ids('service_ids'));
        $hours = $this->hoursFromRequest();
        if ($hours !== []) {
            WorkingHour::replaceForStaff($id, $hours);
        }
        flash('success', 'Personel güncellendi.');
        redirect('/admin/personeller');
    }

    public function staffToggle(int $id): void
    {
        $person = Staff::find($id);
        if ($person === null) {
            $this->abort(404, 'Personel bulunamadı.');
        }
        Staff::update($id, ['is_active' => (int) $person['is_active'] !== 1 ? 1 : 0]);
        flash('success', 'Personel durumu güncellendi.');
        redirect('/admin/personeller');
    }

    private function validateStaff(): ?array
    {
        $rules = [
            'full_name' => 'required|min:3|max:150',
            'user_id' => 'integer',
            'email' => 'max:190',
            'phone' => 'max:25',
            'description' => 'max:2000',
        ];
        if (!empty($_POST['email'])) {
            $rules['email'] = 'email|max:190';
        }

        $validator = Validator::make($_POST, $rules);
        if ($validator->fails()) {
            flash('errors', $validator->errors());
            return null;
        }

        $data = $validator->validated();
        $userId = (int) ($data['user_id'] ?? 0);
        $data['user_id'] = $userId > 0 && User::find($userId) !== null ? $userId : null;

        return $data;
    }

    private function ids(string $key): array
    {
        return array_map('intval', array_filter((array) ($_POST[$key] ?? []), static fn ($v) => (int) $v > 0));
    }

    private function hoursFromRequest(): array
    {
        $rows = [];
        $input = $_POST['hours'] ?? [];
        if (!is_array($input)) {
            return [];
        }
        foreach ($input as $day => $value) {
            $day = (int) $day;
            if ($day < 1 || $day > 7 || empty($value['active']) || empty($value['start']) || empty($value['end'])) {
                continue;
            }
            if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $value['start']) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $value['end'])) {
                continue;
            }
            if (strtotime($value['end']) <= strtotime($value['start'])) {
                continue;
            }
            $rows[] = [
                'day_of_week' => $day,
                'start_time' => $value['start'] . ':00',
                'end_time' => $value['end'] . ':00',
                'is_active' => 1,
            ];
        }
        return $rows;
    }

    // -----------------------------------------------------------------
    // Çalışma saatleri
    // -----------------------------------------------------------------
    public function workingHours(): void
    {
        $staffId = (int) ($_GET['staff_id'] ?? 0);
        $staffList = Staff::active();
        if ($staffId <= 0 && $staffList !== []) {
            $staffId = (int) $staffList[0]['id'];
        }
        $rows = [];
        if ($staffId > 0) {
            foreach (WorkingHour::forStaff($staffId) as $row) {
                $rows[(int) $row['day_of_week']] = $row;
            }
        }
        $this->view('admin.working_hours', [
            'title' => 'Çalışma Saatleri',
            'staffList' => $staffList,
            'staffId' => $staffId,
            'rows' => $rows,
        ]);
    }

    public function workingHoursSave(): void
    {
        $staffId = (int) ($_POST['staff_id'] ?? 0);
        if (Staff::find($staffId) === null) {
            flash('error', 'Personel seçilmedi.');
            redirect('/admin/calisma-saatleri');
        }
        $rows = $this->hoursFromRequest();
        WorkingHour::replaceForStaff($staffId, $rows);
        flash('success', 'Çalışma saatleri kaydedildi (' . count($rows) . ' gün).');
        redirect('/admin/calisma-saatleri?staff_id=' . $staffId);
    }

    // -----------------------------------------------------------------
    // Tatil günleri
    // -----------------------------------------------------------------
    public function holidays(): void
    {
        $this->view('admin.holidays', [
            'title' => 'Tatil Günleri',
            'holidays' => Holiday::allWithStaff(),
            'staff' => Staff::active(),
        ]);
    }

    public function holidayStore(): void
    {
        $validator = Validator::make($_POST, [
            'holiday_date' => 'required|date',
            'title' => 'required|min:2|max:150',
            'description' => 'max:2000',
        ]);
        if ($validator->fails()) {
            flash('errors', $validator->errors());
            redirect('/admin/tatil-gunleri');
        }
        $data = $validator->validated();
        $staffId = !empty($_POST['staff_id']) ? (int) $_POST['staff_id'] : 0;
        Holiday::insert([
            'staff_id' => $staffId > 0 && Staff::find($staffId) !== null ? $staffId : null,
            'holiday_date' => $data['holiday_date'],
            'title' => $data['title'],
            'description' => ($data['description'] ?? '') !== '' ? ($data['description'] ?? '') : null,
        ]);
        flash('success', 'Tatil günü eklendi.');
        redirect('/admin/tatil-gunleri');
    }

    public function holidayDelete(int $id): void
    {
        if (Holiday::find($id) === null) {
            $this->abort(404, 'Kayıt bulunamadı.');
        }
        Holiday::delete($id);
        flash('success', 'Tatil günü silindi.');
        redirect('/admin/tatil-gunleri');
    }

    // -----------------------------------------------------------------
    // Raporlar
    // -----------------------------------------------------------------
    public function reports(): void
    {
        $this->view('admin.reports', [
            'title' => 'Raporlar ve İstatistikler',
            'stats' => Appointment::statsForAdmin(),
            'charts' => Appointment::chartData(),
            'serviceStats' => Database::all(
                'SELECT s.name, COUNT(a.id) AS total,
                        SUM(a.status = \'completed\') AS completed,
                        COALESCE(SUM(CASE WHEN a.status = \'completed\' THEN s.price ELSE 0 END), 0) AS revenue
                 FROM services s LEFT JOIN appointments a ON a.service_id = s.id
                 GROUP BY s.id, s.name ORDER BY total DESC'
            ),
            'monthly' => Database::all(
                'SELECT DATE_FORMAT(appointment_date, \'%Y-%m\') AS period, COUNT(*) AS total
                 FROM appointments GROUP BY period ORDER BY period DESC LIMIT 12'
            ),
        ]);
    }

    // -----------------------------------------------------------------
    // Sistem ayarları
    // -----------------------------------------------------------------
    public function settings(): void
    {
        $this->view('admin.settings', [
            'title' => 'Sistem Ayarları',
            'settings' => Setting::allGrouped(),
        ]);
    }

    public function settingsPost(): void
    {
        // site_logo formda olmadığından burada tutulmaz; aksi halde her
        // kayıtta boş değerle ezilir.
        $allowed = [
            'site_name', 'site_email', 'site_phone', 'site_address',
            'appointment_cancellation_limit', 'appointment_advance_days',
            'default_slot_interval', 'timezone', 'items_per_page', 'maintenance_mode',
        ];
        $validator = Validator::make($_POST, [
            'site_name' => 'required|min:2|max:150',
            'site_email' => 'required|email|max:190',
            'site_phone' => 'required|max:25',
            'appointment_cancellation_limit' => 'required|integer',
            'appointment_advance_days' => 'required|integer',
            'default_slot_interval' => 'required|integer',
            'items_per_page' => 'required|integer',
        ]);
        if ($validator->fails()) {
            flash('errors', $validator->errors());
            redirect('/admin/ayarlar');
        }

        $values = [];
        foreach ($allowed as $key) {
            $values[$key] = trim((string) ($_POST[$key] ?? ''));
        }
        $values['maintenance_mode'] = isset($_POST['maintenance_mode']) ? '1' : '0';
        Setting::save($values, $allowed);
        flash('success', 'Ayarlar kaydedildi.');
        redirect('/admin/ayarlar');
    }
}
