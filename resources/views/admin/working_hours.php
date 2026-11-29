<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><h1 class="h2 fw-bold mb-1">Çalışma Saatleri</h1><p class="text-secondary mb-0">Personellerin haftalık çalışma aralıklarını belirleyin.</p></div>
    <?php if ($staffList !== []): ?>
        <form method="get" action="<?= e(url('/admin/calisma-saatleri')) ?>" class="d-flex gap-2 align-items-end">
            <div><label class="form-label small mb-1">Personel</label>
                <select class="form-select form-select-sm" name="staff_id" data-auto-submit>
                    <?php foreach ($staffList as $p): ?><option value="<?= e($p['id']) ?>" <?= (int) $p['id'] === $staffId ? 'selected' : '' ?>><?= e($p['full_name']) ?></option><?php endforeach; ?>
                </select>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php if ($staffList === []): ?>
    <div class="card-sa empty-state"><i class="bi bi-person-badge d-block mb-2"></i><p class="mb-3">Önce personel eklemelisiniz.</p><a href="<?= e(url('/admin/personeller')) ?>" class="btn btn-primary btn-sm">Personel Ekle</a></div>
<?php else: ?>
<div class="card-sa mx-auto" style="max-width:860px">
    <?php $current = array_values(array_filter($staffList, static fn ($p) => (int) $p['id'] === $staffId))[0] ?? $staffList[0]; ?>
    <h2 class="h5 fw-bold mb-1"><?= e($current['full_name']) ?></h2>
    <p class="text-secondary small mb-4">İşaretlenmeyen günler kapalı sayılır. Randevular bu saat aralıklarına göre hesaplanır.</p>
    <form method="post" action="<?= e(url('/admin/calisma-saatleri')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="staff_id" value="<?= e($staffId) ?>">
        <div class="table-responsive">
            <table class="table-sa">
                <thead><tr><th>Gün</th><th>Aktif</th><th>Başlangıç</th><th>Bitiş</th></tr></thead>
                <tbody>
                <?php for ($day = 1; $day <= 7; $day++): ?>
                    <?php $row = $rows[$day] ?? null; ?>
                    <tr>
                        <td class="fw-semibold"><?= e(day_name($day)) ?></td>
                        <td><input class="form-check-input" type="checkbox" name="hours[<?= $day ?>][active]" value="1" data-hour-toggle="<?= e((string) $day) ?>" <?= $row !== null ? 'checked' : '' ?>></td>
                        <td><input type="time" class="form-control form-control-sm" name="hours[<?= $day ?>][start]" value="<?= e($row ? format_time($row['start_time']) : '09:00') ?>"></td>
                        <td><input type="time" class="form-control form-control-sm" name="hours[<?= $day ?>][end]" value="<?= e($row ? format_time($row['end_time']) : '17:00') ?>"></td>
                    </tr>
                <?php endfor; ?>
                </tbody>
            </table>
        </div>
        <button type="submit" class="btn btn-primary mt-4"><i class="bi bi-save me-2"></i>Saatleri Kaydet</button>
    </form>
</div>
<?php endif; ?>
