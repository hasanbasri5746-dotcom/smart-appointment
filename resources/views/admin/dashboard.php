<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Dashboard</h1>
        <p class="text-secondary mb-0">Sistemin güncel durumu ve randevu istatistikleri.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= e(url('/admin/raporlar')) ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-bar-chart me-2"></i>Raporlar</a>
        <a href="<?= e(url('/admin/randevular')) ?>" class="btn btn-primary btn-sm"><i class="bi bi-calendar-event me-2"></i>Randevuları Yönet</a>
    </div>
</div>

<?php if (setting('admin_password_change_required', '0') === '1'): ?>
    <div class="alert alert-warning"><i class="bi bi-shield-exclamation me-2"></i>İlk giriş şifrenizi değiştirmediniz. <a href="<?= e(url('/admin/sifre-degistir')) ?>" class="alert-link">Şifrenizi hemen değiştirin.</a></div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['Toplam Kullanıcı', $usersCount ?? 0, 'bi-people', '#4f46e5'],
        ['Toplam Randevu', $stats['total'] ?? 0, 'bi-calendar-check', '#06b6d4'],
        ['Bugünkü Randevu', $stats['today'] ?? 0, 'bi-calendar-day', '#f59e0b'],
        ['Bekleyen', $stats['pending'] ?? 0, 'bi-hourglass-split', '#ef4444'],
        ['Onaylanan', $stats['confirmed'] ?? 0, 'bi-check-circle', '#3b82f6'],
        ['Tamamlanan', $stats['completed'] ?? 0, 'bi-trophy', '#10b981'],
        ['İptal Edilen', $stats['cancelled'] ?? 0, 'bi-x-circle', '#9f1239'],
        ['Aktif Personel', $staffCount ?? 0, 'bi-person-badge', '#8b5cf6'],
    ];
    foreach ($cards as $card): ?>
        <div class="col-6 col-lg-3">
            <div class="card-sa stat-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div><div class="stat-value"><?= (int) $card[1] ?></div><div class="stat-label mt-1"><?= e($card[0]) ?></div></div>
                    <span class="stat-icon" style="color:<?= e($card[3]) ?>;background:<?= e($card[3]) ?>1a"><i class="bi <?= e($card[2]) ?>"></i></span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-xl-7">
        <div class="card-sa h-100">
            <h2 class="h5 fw-bold mb-3">Günlük Randevu Sayısı <span class="text-secondary fw-normal small">(son 7 gün)</span></h2>
            <div class="chart-box"><canvas id="chartDaily"></canvas></div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card-sa h-100">
            <h2 class="h5 fw-bold mb-3">Durum Dağılımı</h2>
            <div class="chart-box"><canvas id="chartStatuses"></canvas></div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card-sa h-100">
            <h2 class="h5 fw-bold mb-3">Haftalık Randevular</h2>
            <div class="chart-box small"><canvas id="chartWeekly"></canvas></div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card-sa h-100">
            <h2 class="h5 fw-bold mb-3">Hizmetlere Göre Dağılım</h2>
            <div class="chart-box small"><canvas id="chartServices"></canvas></div>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="card-sa h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">Bugün ve Yaklaşan Randevular</h2>
                <a href="<?= e(url('/admin/randevular')) ?>" class="small">Tümünü gör</a>
            </div>
            <?php if ($upcoming === []): ?>
                <div class="empty-state"><i class="bi bi-calendar d-block mb-2"></i><p class="mb-0">Yaklaşan randevu yok.</p></div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table-sa">
                        <thead><tr><th>Kod</th><th>Kullanıcı</th><th>Hizmet</th><th>Tarih</th><th>Durum</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($upcoming as $a): ?>
                            <tr>
                                <td><span class="code-chip"><?= e($a['appointment_code']) ?></span></td>
                                <td><?= e($a['user_name']) ?></td>
                                <td><?= e($a['service_name']) ?></td>
                                <td><?= e(format_date($a['appointment_date'])) ?> <?= e(format_time($a['start_time'])) ?></td>
                                <td><?= status_badge($a['status']) ?></td>
                                <td><a href="<?= e(url('/admin/randevular/' . $a['id'])) ?>" class="btn btn-sm btn-soft btn-icon"><i class="bi bi-eye"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card-sa h-100">
            <h2 class="h5 fw-bold mb-3">Son Kayıtlı Kullanıcılar</h2>
            <?php foreach ($recentUsers as $u): ?>
                <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                    <div><strong class="small d-block"><?= e($u['full_name']) ?></strong><span class="text-secondary small"><?= e($u['email']) ?></span></div>
                    <a href="<?= e(url('/admin/kullanicilar/' . $u['id'])) ?>" class="btn btn-sm btn-soft btn-icon"><i class="bi bi-pencil"></i></a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-12">
        <div class="card-sa">
            <h2 class="h5 fw-bold mb-3">Aylık Randevu Trendi</h2>
            <div class="chart-box small"><canvas id="chartMonthly"></canvas></div>
        </div>
    </div>
</div>
