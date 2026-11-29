<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Service;

final class ServiceController extends Controller
{
    public function index(): void
    {
        $this->view('services.index', [
            'title' => 'Hizmetler',
            'services' => Service::activeWithCategory(),
            'categories' => Category::active(),
        ]);
    }

    public function show(int $id): void
    {
        $service = Service::findWithCategory($id);
        if ($service === null || (int) $service['is_active'] !== 1) {
            $this->abort(404, 'Hizmet bulunamadı.');
        }

        $this->view('services.show', [
            'title' => $service['name'],
            'service' => $service,
            'staff' => Service::staffForService($id),
        ]);
    }
}
