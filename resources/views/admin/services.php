<?php
$staffOptions = $staff;
$serviceForm = static function (string $action, string $title, array $categories, array $staffOptions, array $service = []) {
    $selectedStaff = [];
    if ($service !== []) {
        $selectedStaff = array_map('intval', array_column(
            \App\Helpers\Database::all('SELECT staff_id FROM staff_services WHERE service_id = :id', ['id' => $service['id']]),
            'staff_id'
        ));
    }
    ?>
    <div class="modal fade" id="<?= $service === [] ? 'addService' : 'editService' . (int) $service['id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-lg"><div class="modal-content" style="background:var(--sa-surface);color:var(--sa-text)">
            <form method="post" action="<?= e($action) ?>">
                <?= csrf_field() ?>
                <div class="modal-header"><h5 class="modal-title"><?= e($title) ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8"><label class="form-label">Hizmet Adı</label><input class="form-control" name="name" value="<?= e($service['name'] ?? '') ?>" required></div>
                        <div class="col-md-4"><label class="form-label">Kategori</label><select class="form-select" name="category_id" required>
                            <?php foreach ($categories as $c): ?><option value="<?= e($c['id']) ?>" <?= (int) ($service['category_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
                        </select></div>
                        <div class="col-md-4"><label class="form-label">Süre (dakika)</label><input type="number" class="form-control" name="duration_minutes" min="5" value="<?= e($service['duration_minutes'] ?? 30) ?>" required></div>
                        <div class="col-md-4"><label class="form-label">Ücret (₺)</label><input type="number" class="form-control" name="price" min="0" step="0.01" value="<?= e($service['price'] ?? '0.00') ?>" required></div>
                        <div class="col-md-4 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="svcActive<?= e((string) ($service['id'] ?? 'new')) ?>" <?= ($service === [] || (int) $service['is_active'] === 1) ? 'checked' : '' ?>><label class="form-check-label" for="svcActive<?= e((string) ($service['id'] ?? 'new')) ?>">Aktif</label></div></div>
                        <div class="col-12"><label class="form-label">Açıklama</label><textarea class="form-control" name="description" rows="2"><?= e($service['description'] ?? '') ?></textarea></div>
                        <div class="col-12"><label class="form-label">Bu hizmeti veren personeller</label>
                            <div class="row g-2">
                                <?php foreach ($staffOptions as $p): ?>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="form-check"><input class="form-check-input" type="checkbox" name="staff_ids[]" value="<?= e($p['id']) ?>" id="svcStaff<?= e((string) ($service['id'] ?? 'new')) ?>_<?= e($p['id']) ?>" <?= in_array((int) $p['id'], $selectedStaff, true) ? 'checked' : '' ?>>
                                            <label class="form-check-label small" for="svcStaff<?= e((string) ($service['id'] ?? 'new')) ?>_<?= e($p['id']) ?>"><?= e($p['full_name']) ?></label></div>
                                    </div>
                                <?php endforeach; ?>
                                <?php if ($staffOptions === []): ?><div class="col-12 text-secondary small">Henüz personel eklenmemiş.</div><?php endif; ?>
                            </div>
                        </div>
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
    <div><h1 class="h2 fw-bold mb-1">Hizmet Yönetimi</h1><p class="text-secondary mb-0">Hizmetleri, sürelerini ve atanan personelleri yönetin.</p></div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addService"><i class="bi bi-plus-lg me-2"></i>Yeni Hizmet</button>
</div>

<div class="card-sa">
    <div class="table-responsive">
        <table class="table-sa">
            <thead><tr><th>ID</th><th>Hizmet</th><th>Kategori</th><th>Süre</th><th>Ücret</th><th>Personel</th><th>Durum</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($services as $s): ?>
                <tr>
                    <td class="text-secondary small">#<?= e($s['id']) ?></td>
                    <td><strong><?= e($s['name']) ?></strong><div class="text-secondary small"><?= e(str_limit($s['description'], 55)) ?></div></td>
                    <td><?= e($s['category_name']) ?></td>
                    <td><?= (int) $s['duration_minutes'] ?> dk</td>
                    <td><?= e(format_price($s['price'])) ?></td>
                    <td><?= (int) $s['staff_count'] ?></td>
                    <td><span class="badge <?= (int) $s['is_active'] === 1 ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>"><?= (int) $s['is_active'] === 1 ? 'Aktif' : 'Pasif' ?></span></td>
                    <td><div class="d-flex gap-1">
                        <button type="button" class="btn btn-sm btn-soft btn-icon" data-bs-toggle="modal" data-bs-target="#editService<?= e($s['id']) ?>" title="Düzenle"><i class="bi bi-pencil"></i></button>
                        <form method="post" action="<?= e(url('/admin/hizmetler/' . $s['id'] . '/durum')) ?>">
                            <?= csrf_field() ?><button type="submit" class="btn btn-sm btn-outline-<?= (int) $s['is_active'] === 1 ? 'warning' : 'success' ?> btn-icon" title="Durumu değiştir"><i class="bi bi-toggle-<?= (int) $s['is_active'] === 1 ? 'on' : 'off' ?>"></i></button>
                        </form>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$serviceForm(url('/admin/hizmetler'), 'Yeni Hizmet', $categories, $staffOptions);
foreach ($services as $s) {
    $serviceForm(url('/admin/hizmetler/' . $s['id']), 'Hizmet Düzenle', $categories, $staffOptions, $s);
}
?>
