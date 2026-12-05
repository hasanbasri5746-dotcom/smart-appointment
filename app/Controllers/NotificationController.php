<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\Validator;
use App\Models\Notification;
use App\Models\User;

final class NotificationController extends Controller
{
    public function index(): void
    {
        $this->view('user.notifications', [
            'title' => 'Bildirimlerim',
            'notifications' => Notification::forUser(auth()->id(), 100),
            'unread' => Notification::unreadCount(auth()->id()),
        ]);
    }

    public function markRead(int $id): void
    {
        if (!Notification::markRead($id, auth()->id())) {
            flash('error', 'Bildirim bulunamadı.');
        }
        redirect('/bildirimler');
    }

    public function markAll(): void
    {
        Notification::markAllRead(auth()->id());
        flash('success', 'Tüm bildirimler okundu olarak işaretlendi.');
        redirect('/bildirimler');
    }

    public function delete(int $id): void
    {
        if (Notification::deleteOwned($id, auth()->id())) {
            flash('success', 'Bildirim silindi.');
        } else {
            flash('error', 'Bildirim bulunamadı.');
        }
        redirect('/bildirimler');
    }

    // ---------------- Yönetim paneli ----------------

    public function adminIndex(): void
    {
        $this->layout = 'admin';
        $this->view('admin.notifications', [
            'title' => 'Bildirim Yönetimi',
            'notifications' => Notification::allRecent(150),
            'users' => User::allWithFilters([], 0),
        ]);
    }

    public function adminStore(): void
    {
        $validator = Validator::make($_POST, [
            'title' => 'required|min:3|max:200',
            'message' => 'required|min:5|max:2000',
            'type' => 'required|in:appointment,cancellation,reminder,system',
        ]);

        if ($validator->fails()) {
            flash('errors', $validator->errors());
            redirect('/admin/bildirimler');
        }

        $recipient = (string) ($_POST['recipient'] ?? 'all');
        if ($recipient === 'all') {
            $userIds = array_map(static fn (array $u): int => (int) $u['id'], User::allWithFilters([], 0));
        } else {
            $user = User::find((int) $recipient);
            if ($user === null) {
                flash('error', 'Geçerli bir alıcı seçin.');
                redirect('/admin/bildirimler');
            }
            $userIds = [(int) $user['id']];
        }

        foreach ($userIds as $userId) {
            Notification::create(
                $userId,
                trim((string) $_POST['title']),
                trim((string) $_POST['message']),
                (string) $_POST['type']
            );
        }

        flash('success', count($userIds) . ' kullanıcıya bildirim gönderildi.');
        redirect('/admin/bildirimler');
    }
}
