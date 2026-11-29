<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\Validator;
use App\Models\Appointment;
use App\Models\Category;
use App\Models\Holiday;
use App\Models\Notification;
use App\Models\Service;
use App\Models\Staff;
use App\Models\User;

final class HomeController extends Controller
{
    public function index(): void
    {
        $stats = Appointment::statsForAdmin();
        $this->view('home.index', [
            'title' => APP_NAME,
            'categories' => Category::activeWithServiceCount(),
            'services' => array_slice(Service::activeWithCategory(), 0, 6),
            'staffCount' => Staff::countActive(),
            'completedCount' => (int) ($stats['completed'] ?? 0),
            'holidays' => Holiday::upcoming(4),
        ]);
    }

    public function contactPost(): void
    {
        $validator = Validator::make($_POST, [
            'name' => 'required|min:3|max:150',
            'email' => 'required|email|max:190',
            'message' => 'required|min:10|max:2000',
        ]);

        if ($validator->fails()) {
            session()->flashInput($validator->validated());
            flash('errors', $validator->errors());
            redirect('/#iletisim');
        }

        $message = sprintf(
            '%s (%s) adlı kullanıcıdan mesaj:%s%s',
            trim((string) $_POST['name']),
            trim((string) $_POST['email']),
            PHP_EOL,
            trim((string) $_POST['message'])
        );

        foreach (User::admins() as $admin) {
            Notification::create(
                (int) $admin['id'],
                'Yeni iletişim mesajı',
                $message,
                'system'
            );
        }

        flash('success', 'Mesajınız alındı. Teşekkür ederiz.');
        redirect('/#iletisim');
    }
}
