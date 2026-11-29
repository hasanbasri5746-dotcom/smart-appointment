<?php
$query = array_filter($filters, static fn ($v) => $v !== '');
$baseParams = $query;
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1"><?= e($title) ?></h1>
        <p class="text-secondary mb-0">Toplam <?= (int) $total ?> randevunuz listeleniyor.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= e(url('/takvimim')) ?>" class="btn btn-outline-secondary"><i class="bi bi-calendar3 me-2"></i>Takvimim</a>
        <a href="<?= e(url('/randevu-olustur')) ?>" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Yeni Randevu</a>
    </div>
</div>

<div class="card-sa mb-4">
    <form method="get" action="<?= e(url($listPath)) ?>" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small">Dönem</label>
            <select class="form-select form-select-sm" name="period">
                <option value="">Tümü</option>
                <option value="upcoming" <?= $filters['period'] === 'upcoming' ? 'selected' : '' ?>>Yaklaşan</option>
                <option value="past" <?= $filters['period'] === 'past' ? 'selected' : '' ?>>Geçmiş</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Durum</label>
            <select class="form-select form-select-sm" name="status">
                <option value="">Tüm durumlar</option>
                <?php foreach (\App\Models\Appointment::STATUSES as $s): ?>
                    <option value="<?= e($s) ?>" <?= $filters['status'] === $s ? 'selected' : '' ?>><?= e(status_label($s)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Ara</label>
            <input type="search" name="q" class="form-control form-control-sm" value="<?= e($filters['q']) ?>" placeholder="Randevu kodu veya hizmet">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-search me-1"></i>Filtrele</button>
            <a href="<?= e(url($listPath)) ?>" class="btn btn-outline-secondary btn-sm" title="Temizle"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<div class="card-sa">
    <?php if ($appointments === []): ?>
        <div class="empty-state">
            <i class="bi bi-calendar-x d-block mb-2"></i>
            <p class="mb-3">Kriterlere uygun randevu bulunamadı.</p>
            <a href="<?= e(url('/randevu-olustur')) ?>" class="btn btn-primary btn-sm">Randevu Oluştur</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table-sa">
                <thead>
                <tr><th>Randevu Kodu</th><th>Hizmet</th><th>Personel</th><th>Tarih</th><th>Saat</th><th>Durum</th><th class="text-end">İşlemler</th></tr>
                </thead>
                <tbody>
                <?php foreach ($appointments as $a): ?>
                    <?php $canManage = in_array($a['status'], ['pending', 'confirmed'], true); ?>
                    <tr class="<?= $highlight !== '' && $a['appointment_code'] === $highlight ? 'hl-row' : '' ?>">
                        <td><a href="<?= e(url('/randevularim/' . $a['id'])) ?>" class="code-chip"><?= e($a['appointment_code']) ?></a></td>
                        <td><strong><?= e($a['service_name']) ?></strong><div class="text-secondary small"><?= e($a['category_name']) ?></div></td>
                        <td><?= e($a['staff_name'] ?? '-') ?></td>
                        <td><?= e(format_date($a['appointment_date'])) ?></td>
                        <td><?= e(format_time($a['start_time'])) ?> - <?= e(format_time($a['end_time'])) ?></td>
                        <td><?= status_badge($a['status']) ?></td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <a href="<?= e(url('/randevularim/' . $a['id'])) ?>" class="btn btn-sm btn-soft btn-icon" title="Detay"><i class="bi bi-eye"></i></a>
                                <?php if ($canManage): ?>
                                    <a href="<?= e(url('/randevularim/' . $a['id'] . '/degistir')) ?>" class="btn btn-sm btn-outline-primary btn-icon" title="Değiştir"><i class="bi bi-pencil"></i></a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($pages > 1): ?>
            <?php $params = $baseParams; ?>
            <nav class="mt-3">
                <ul class="pagination pagination-sm justify-content-center mb-0">
                    <?php for ($i = 1; $i <= $pages; $i++): ?>
                        <?php $params['p'] = $i; ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="<?= e(url($listPath) . '?' . http_build_query($params)) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
