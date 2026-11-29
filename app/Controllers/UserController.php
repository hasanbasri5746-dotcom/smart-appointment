<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\Upload;
use App\Helpers\Validator;
use App\Models\Appointment;
use App\Models\Notification;
use App\Models\User;

final class UserController extends Controller
{
    public function dashboard(): void
    {
        $userId = auth()->id();
        $this->view('user.dashboard', [
            'title' => 'Dashboard',
            'user' => auth()->user(),
            'stats' => Appointment::statsForUser($userId),
            'upcoming' => Appointment::forUser($userId, ['period' => 'upcoming'], 5),
            'recent' => Appointment::forUser($userId, [], 5),
            'notifications' => Notification::forUser($userId, 5),
            'unread' => Notification::unreadCount($userId),
        ]);
    }

    public function profile(): void
    {
        $this->view('user.profile', ['title' => 'Profilim', 'user' => auth()->user()]);
    }

    public function profilePost(): void
    {
        $userId = auth()->id();
        $validator = Validator::make($_POST, [
            'full_name' => 'required|min:3|max:150',
            'email' => 'required|email|max:190|unique:users,email,' . $userId,
            'phone' => 'required|phone|max:25',
        ], [
            'full_name.min' => 'Ad soyad en az 3 karakter olmalıdır.',
            'email.unique' => 'Bu e-posta başka bir kullanıcıya ait.',
        ]);

        if ($validator->fails()) {
            flash('errors', $validator->errors());
            session()->flashInput($validator->validated());
            redirect('/profil');
        }

        $data = $validator->validated();
        $path = null;
        try {
            $path = Upload::image($_FILES['profile_image'] ?? [], 'profiles', auth()->user()['profile_image']);
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('/profil');
        }
        if ($path !== null) {
            $data['profile_image'] = $path;
        }

        User::updateProfile($userId, $data);
        flash('success', 'Profil bilgileriniz güncellendi.');
        redirect('/profil');
    }
}
