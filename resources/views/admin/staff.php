<?php
$staffForm = static function (string $action, string $title, array $services, array $person = []) {
    $selected = array_map('intval', array_column($person['services'] ?? [], 'id'));
    $suffix = (string) ($person['id'] ?? 'new');
    ?>
    <div class="modal fade" id="<?= $person === [] ? 'addStaff' : 'editStaff' . $suffix ?>" tabindex="-1">
        <div class="modal-dialog modal-lg"><div class="modal-content" style="background:var(--sa-surface);color:var(--sa-text)">
            <form method="post" action="<?= e($action) ?>">
                <?= csrf_field() ?>
                <div class="modal-header"><h5 class="modal-title"><?= e($title) ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Ad Soyad</label><input class="form-control" name="full_name" value="<?= e($person['full_name'] ?? '') ?>" required></div>
                        <div class="col-md-6"><label class="form-label">E-posta</label><input type="email" class="form-control" name="email" value="<?= e($person['email'] ?? '') ?>"></div>
                        <div class="col-md-6"><label class="form-label">Telefon</label><input class="form-control" name="phone" value="<?= e($person['phone'] ?? '') ?>"></div>
                        <div class="col-md-6"><label class="form-label">Kullanıcı ID <span class="text-secondary fw-normal">(isteğe bağlı)</span></label><input type="number" class="form-control" name="user_id" value="<?= e($person['user_id'] ?? '') ?>"></div>
                        <div class="col-12"><label class="form-label">Açıklama</label><textarea class="form-control" name="description" rows="2"><?= e($person['description'] ?? '') ?></textarea></div>
                        <div class="col-12"><label class="form-label">Verilebilecek Hizmetler</label>
                            <div class="row g-2">
                                <?php foreach ($services as $s): ?>
                                    <div class="col-sm-6 col-md-4"><div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="service_ids[]" value="<?= e($s['id']) ?>" id="stSvc<?= e($suffix) ?>_<?= e($s['id']) ?>" <?= in_array((int) $s['id'], $selected, true) ? 'checked' : '' ?>>
                                        <label class="form-check-label small" for="stSvc<?= e($suffix) ?>_<?= e($s['id']) ?>"><?= e($s['name']) ?></label>
                                    </div></div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="stActive<?= e($suffix) ?>" <?= ($person === [] || (int) $person['is_active'] === 1) ? 'checked' : '' ?>><label class="form-check-label" for="stActive<?= e($suffix) ?>">Aktif</label></div></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Vazgeç</button><button type="submit" class="btn btn-primary">Kaydet</button></div>
            </form>
        </div></div>
    </div>
    <?php
};
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><h1 class="h2 fw-bold mb-1">Personel Yönetimi</h1><p class="text-secondary mb-0">Randevuları karşılayan ekibinizi yönetin.</p></div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStaff"><i class="bi bi-plus-lg me-2"></i>Yeni Personel</button>
</div>

<div class="card-sa">
    <div class="table-responsive">
        <table class="table-sa">
            <thead><tr><th>ID</th><th>Ad Soyad</th><th>İletişim</th><th>Hizmetler</th><th>Durum</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($staff as $p): ?>
                <tr>
                    <td class="text-secondary small">#<?= e($p['id']) ?></td>
                    <td><strong><?= e($p['full_name']) ?></strong><div class="text-secondary small"><?= e(str_limit($p['description'], 55)) ?></div></td>
                    <td class="small text-secondary"><?= e($p['email'] ?: '-') ?><br><?= e($p['phone'] ?: '-') ?></td>
                    <td>
                        <?php if ($p['services'] === []): ?><span class="text-secondary small">Atanmadı</span><?php else: ?>
                            <?php foreach ($p['services'] as $s): ?><span class="badge bg-primary-subtle text-primary me-1 mb-1"><?= e($s['name']) ?></span><?php endforeach; ?>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge <?= (int) $p['is_active'] === 1 ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>"><?= (int) $p['is_active'] === 1 ? 'Aktif' : 'Pasif' ?></span></td>
                    <td><div class="d-flex gap-1">
                        <button type="button" class="btn btn-sm btn-soft btn-icon" data-bs-toggle="modal" data-bs-target="#editStaff<?= e($p['id']) ?>"><i class="bi bi-pencil"></i></button>
                        <form method="post" action="<?= e(url('/admin/personeller/' . $p['id'] . '/durum')) ?>"><?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-<?= (int) $p['is_active'] === 1 ? 'warning' : 'success' ?> btn-icon"><i class="bi bi-toggle-<?= (int) $p['is_active'] === 1 ? 'on' : 'off' ?>"></i></button>
                        </form>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$staffForm(url('/admin/personeller'), 'Yeni Personel', $services);
foreach ($staff as $p) {
    $staffForm(url('/admin/personeller/' . $p['id']), 'Personel Düzenle', $services, $p);
}
?>
