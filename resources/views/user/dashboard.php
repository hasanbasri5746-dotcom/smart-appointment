<?php
$stats = $stats ?? ['total' => 0, 'pending' => 0, 'confirmed' => 0, 'completed' => 0, 'cancelled' => 0, 'upcoming' => 0];
$firstName = explode(' ', trim((string) ($user['full_name'] ?? '')))[0];
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 fade-up">
    <div>
        <h1 class="h2 fw-bold mb-1">Merhaba, <?= e($firstName) ?> 👋</h1>
        <p class="text-secondary mb-0">Randevularınızın güncel durumunu buradan takip edebilirsiniz.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= e(url('/takvimim')) ?>" class="btn btn-outline-secondary"><i class="bi bi-calendar3 me-2"></i>Takvimim</a>
        <a href="<?= e(url('/randevu-olustur')) ?>" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Hızlı Randevu Oluştur</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['Toplam Randevu', $stats['total'] ?? 0, 'bi-calendar-check', 'primary'],
        ['Bekleyen', $stats['pending'] ?? 0, 'bi-hourglass-split', 'warning'],
        ['Onaylanan', $stats['confirmed'] ?? 0, 'bi-check-circle', 'info'],
        ['Tamamlanan', $stats['completed'] ?? 0, 'bi-trophy', 'success'],
    ];
    foreach ($cards as $card): ?>
        <div class="col-6 col-lg-3">
            <div class="card-sa stat-card stat-<?= e($card[3]) ?> h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?= (int) $card[1] ?></div>
                        <div class="stat-label mt-1"><?= e($card[0]) ?></div>
                    </div>
                    <span class="stat-icon"><i class="bi <?= e($card[2]) ?>"></i></span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card-sa h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Yaklaşan Randevular</h2>
                <a href="<?= e(url('/randevularim')) ?>" class="small">Tümünü gör <i class="bi bi-arrow-right"></i></a>
            </div>
            <?php if ($upcoming === []): ?>
                <div class="empty-state">
                    <i class="bi bi-calendar-plus d-block mb-2"></i>
                    <p class="mb-3">Henüz yaklaşan randevunuz yok.</p>
                    <a href="<?= e(url('/randevu-olustur')) ?>" class="btn btn-primary btn-sm">Randevu Oluştur</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table-sa">
                        <thead><tr><th>Kod</th><th>Hizmet</th><th>Personel</th><th>Tarih / Saat</th><th>Durum</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($upcoming as $a): ?>
                            <tr>
                                <td><span class="code-chip"><?= e($a['appointment_code']) ?></span></td>
                                <td><?= e($a['service_name']) ?></td>
                                <td><?= e($a['staff_name'] ?? '-') ?></td>
                                <td><?= e(format_date($a['appointment_date'])) ?> <span class="text-secondary small"><?= e(format_time($a['start_time'])) ?></span></td>
                                <td><?= status_badge($a['status']) ?></td>
                                <td><a href="<?= e(url('/randevularim/' . $a['id'])) ?>" class="btn btn-sm btn-soft btn-icon" title="Detay"><i class="bi bi-eye"></i></a></td>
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
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0"><i class="bi bi-bell text-primary me-2"></i>Bildirimler</h2>
                <?php if ($unread > 0): ?><span class="badge bg-primary"><?= (int) $unread ?> yeni</span><?php endif; ?>
            </div>
            <?php if ($notifications === []): ?>
                <p class="text-secondary small mb-0">Henüz bildiriminiz yok.</p>
            <?php else: ?>
                <?php foreach ($notifications as $n): ?>
                    <div class="notification-item <?= (int) $n['is_read'] === 0 ? 'unread' : '' ?>">
                        <span class="notification-dot" style="<?= (int) $n['is_read'] === 1 ? 'background:transparent' : '' ?>"></span>
                        <div>
                            <div class="fw-semibold small"><?= e($n['title']) ?></div>
                            <div class="text-secondary small"><?= e(str_limit($n['message'], 95)) ?></div>
                            <div class="text-secondary" style="font-size:.72rem"><?= e(format_datetime($n['created_at'])) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <a href="<?= e(url('/bildirimler')) ?>" class="btn btn-sm btn-soft w-100 mt-3">Tüm bildirimler</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="card-sa mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold mb-0"><i class="bi bi-list-ul text-primary me-2"></i>Son Randevular</h2>
        <a href="<?= e(url('/gecmis-randevular')) ?>" class="small">Geçmiş randevular <i class="bi bi-arrow-right"></i></a>
    </div>
    <?php if ($recent === []): ?>
        <p class="text-secondary small mb-0">Randevu geçmişiniz henüz boş.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table-sa">
                <thead><tr><th>Kod</th><th>Hizmet</th><th>Tarih</th><th>Saat</th><th>Durum</th></tr></thead>
                <tbody>
                <?php foreach ($recent as $a): ?>
                    <tr>
                        <td><a href="<?= e(url('/randevularim/' . $a['id'])) ?>" class="code-chip"><?= e($a['appointment_code']) ?></a></td>
                        <td><?= e($a['service_name']) ?></td>
                        <td><?= e(format_date($a['appointment_date'])) ?></td>
                        <td><?= e(format_time($a['start_time'])) ?> - <?= e(format_time($a['end_time'])) ?></td>
                        <td><?= status_badge($a['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
