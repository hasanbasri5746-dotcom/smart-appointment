<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><h1 class="h2 fw-bold mb-1">Raporlar ve İstatistikler</h1><p class="text-secondary mb-0">Randevu verilerinden üretilen gerçek istatistikler.</p></div>
    <div class="d-flex gap-2">
        <a href="<?= e(url('/admin/randevular')) ?>" class="btn btn-outline-primary btn-sm">Randevular</a>
        <form method="post" action="<?= e(url('/admin/randevular/disport')) ?>"><?= csrf_field() ?><button type="submit" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel me-2"></i>Tümünü Dışa Aktar</button></form>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['Toplam Randevu', $stats['total'] ?? 0, 'bi-calendar-check'],
        ['Onaylanan', $stats['confirmed'] ?? 0, 'bi-check-circle'],
        ['Tamamlanan', $stats['completed'] ?? 0, 'bi-trophy'],
        ['Tahmini Ciro (tamamlanan)', e(format_price($stats['revenue'] ?? 0)), 'bi-cash-stack'],
    ];
    foreach ($cards as $c): ?>
        <div class="col-6 col-lg-3"><div class="card-sa stat-card"><div class="stat-value"><?= is_numeric($c[1]) ? (int) $c[1] : $c[1] ?></div><div class="stat-label mt-1"><?= e($c[0]) ?></div><i class="bi <?= e($c[2]) ?> text-primary position-absolute top-0 end-0 m-3 opacity-25 fs-3"></i></div></div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-xl-7"><div class="card-sa"><h2 class="h5 fw-bold mb-3">Günlük Randevu (7 gün)</h2><div class="chart-box"><canvas id="chartDaily"></canvas></div></div></div>
    <div class="col-xl-5"><div class="card-sa"><h2 class="h5 fw-bold mb-3">Durum Dağılımı</h2><div class="chart-box"><canvas id="chartStatuses"></canvas></div></div></div>
    <div class="col-xl-6"><div class="card-sa"><h2 class="h5 fw-bold mb-3">Haftalık (7 hafta)</h2><div class="chart-box small"><canvas id="chartWeekly"></canvas></div></div></div>
    <div class="col-xl-6"><div class="card-sa"><h2 class="h5 fw-bold mb-3">Aylık (6 ay)</h2><div class="chart-box small"><canvas id="chartMonthly"></canvas></div></div></div>
    <div class="col-xl-7">
        <div class="card-sa">
            <h2 class="h5 fw-bold mb-3">Hizmet Bazlı Performans</h2>
            <div class="table-responsive"><table class="table-sa">
                <thead><tr><th>Hizmet</th><th>Randevu</th><th>Tamamlanan</th><th>Ciro</th></tr></thead>
                <tbody><?php foreach ($serviceStats as $s): ?><tr><td><?= e($s['name']) ?></td><td><?= (int) $s['total'] ?></td><td><?= (int) $s['completed'] ?></td><td><?= e(format_price($s['revenue'])) ?></td></tr><?php endforeach; ?></tbody>
            </table></div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card-sa">
            <h2 class="h5 fw-bold mb-3">Aylık Özet</h2>
            <div class="table-responsive"><table class="table-sa">
                <thead><tr><th>Dönem</th><th>Randevu</th></tr></thead>
                <tbody><?php foreach ($monthly as $m): ?><tr><td><?= e($m['period']) ?></td><td><?= (int) $m['total'] ?></td></tr><?php endforeach; ?></tbody>
            </table></div>
        </div>
    </div>
    <div class="col-12"><div class="card-sa"><h2 class="h5 fw-bold mb-3">Hizmet Dağılımı</h2><div class="chart-box small"><canvas id="chartServices"></canvas></div></div></div>
</div>
