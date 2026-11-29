<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\Validator;
use App\Models\Appointment;
use App\Models\Review;

final class ReviewController extends Controller
{
    private function ownedCompleted(int $id): ?array
    {
        $appointment = Appointment::findOwned($id, auth()->id());
        if ($appointment === null || $appointment['status'] !== 'completed') {
            return null;
        }
        return $appointment;
    }

    public function create(int $id): void
    {
        $appointment = $this->ownedCompleted($id);
        if ($appointment === null) {
            flash('error', 'Bu randevu için puan veremezsiniz.');
            $this->redirect('/randevularim/' . $id);
        }

        $this->view('reviews.form', [
            'title' => 'Randevuyu Değerlendir',
            'appointment' => $appointment,
            'review' => Review::forAppointment($id),
        ]);
    }

    public function store(int $id): void
    {
        $appointment = $this->ownedCompleted($id);
        if ($appointment === null) {
            flash('error', 'Bu randevu için puan veremezsiniz.');
            $this->redirect('/randevularim/' . $id);
        }

        $validator = Validator::make($_POST, [
            'rating' => 'required|integer|in:1,2,3,4,5',
            'comment' => 'max:1000',
        ], [
            'rating.required' => 'Lütfen bir puan seçin.',
            'rating.in' => 'Puan 1 ile 5 arasında olmalıdır.',
            'comment.max' => 'Yorum en fazla 1000 karakter olabilir.',
        ]);

        if ($validator->fails()) {
            flash('errors', $validator->errors());
            session()->flashInput($validator->validated());
            $this->redirect('/randevularim/' . $id . '/puan');
        }

        $data = $validator->validated();
        Review::save($id, auth()->id(), (int) $data['rating'], $data['comment'] ?? null);
        flash('success', 'Değerlendirmeniz için teşekkürler.');
        $this->redirect('/randevularim/' . $id);
    }
}
