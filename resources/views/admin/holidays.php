<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><h1 class="h2 fw-bold mb-1">Tatil Günleri</h1><p class="text-secondary mb-0">Kapalı günleri tanımlayın; bu günlerde randevu alınamaz.</p></div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addHoliday"><i class="bi bi-plus-lg me-2"></i>Yeni Tatil Günü</button>
</div>

<div class="card-sa">
    <div class="table-responsive">
        <table class="table-sa">
            <thead><tr><th>Tarih</th><th>Başlık</th><th>Kapsam</th><th>Açıklama</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($holidays as $h): ?>
                <tr>
                    <td><?= e(format_date($h['holiday_date'], 'd.m.Y l')) ?></td>
                    <td><strong><?= e($h['title']) ?></strong></td>
                    <td><span class="badge <?= $h['staff_id'] === null ? 'bg-primary-subtle text-primary' : 'bg-info-subtle text-info' ?>"><?= e($h['staff_name']) ?></span></td>
                    <td class="small text-secondary"><?= e(str_limit($h['description'], 70)) ?></td>
                    <td><form method="post" action="<?= e(url('/admin/tatil-gunleri/' . $h['id'] . '/sil')) ?>" data-confirm="Bu tatil günü silinecek. Devam edilsin mi?"><?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger btn-icon"><i class="bi bi-trash"></i></button></form></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($holidays === []): ?><tr><td colspan="5" class="empty-state">Tatil günü bulunamadı.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addHoliday" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content" style="background:var(--sa-surface);color:var(--sa-text)">
        <form method="post" action="<?= e(url('/admin/tatil-gunleri')) ?>">
            <?= csrf_field() ?>
            <div class="modal-header"><h5 class="modal-title">Yeni Tatil Günü</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Tarih</label><input type="date" class="form-control" name="holiday_date" required></div>
                <div class="mb-3"><label class="form-label">Başlık</label><input class="form-control" name="title" required></div>
                <div class="mb-3"><label class="form-label">Kapsam</label><select class="form-select" name="staff_id"><option value="">Tüm personel</option>
                    <?php foreach ($staff as $p): ?><option value="<?= e($p['id']) ?>"><?= e($p['full_name']) ?></option><?php endforeach; ?>
                </select></div>
                <div class="mb-3"><label class="form-label">Açıklama</label><textarea class="form-control" name="description" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Vazgeç</button><button type="submit" class="btn btn-primary">Kaydet</button></div>
        </form>
    </div></div>
</div>
