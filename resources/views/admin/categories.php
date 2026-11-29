<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><h1 class="h2 fw-bold mb-1">Hizmet Kategorileri</h1><p class="text-secondary mb-0">Hizmetlerinizi kategorilere gruplayın.</p></div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategory"><i class="bi bi-plus-lg me-2"></i>Yeni Kategori</button>
</div>

<div class="card-sa">
    <div class="table-responsive">
        <table class="table-sa">
            <thead><tr><th>ID</th><th>Ad</th><th>Açıklama</th><th>Durum</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td class="text-secondary small">#<?= e($c['id']) ?></td>
                    <td><strong><?= e($c['name']) ?></strong></td>
                    <td class="small text-secondary"><?= e(str_limit($c['description'], 90)) ?></td>
                    <td><span class="badge <?= (int) $c['is_active'] === 1 ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>"><?= (int) $c['is_active'] === 1 ? 'Aktif' : 'Pasif' ?></span></td>
                    <td><button type="button" class="btn btn-sm btn-soft btn-icon" data-bs-toggle="modal" data-bs-target="#editCat<?= e($c['id']) ?>" title="Düzenle"><i class="bi bi-pencil"></i></button></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($categories === []): ?><tr><td colspan="5" class="empty-state">Kategori bulunamadı.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addCategory" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content" style="background:var(--sa-surface);color:var(--sa-text)">
        <form method="post" action="<?= e(url('/admin/kategoriler')) ?>">
            <?= csrf_field() ?>
            <div class="modal-header"><h5 class="modal-title">Yeni Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Kategori Adı</label><input class="form-control" name="name" required maxlength="150"></div>
                <div class="mb-3"><label class="form-label">Açıklama</label><textarea class="form-control" name="description" rows="3" maxlength="2000"></textarea></div>
                <div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="catActive" checked><label class="form-check-label" for="catActive">Aktif</label></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Vazgeç</button><button type="submit" class="btn btn-primary">Kaydet</button></div>
        </form>
    </div></div>
</div>

<?php foreach ($categories as $c): ?>
<div class="modal fade" id="editCat<?= e($c['id']) ?>" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content" style="background:var(--sa-surface);color:var(--sa-text)">
        <form method="post" action="<?= e(url('/admin/kategoriler/' . $c['id'])) ?>">
            <?= csrf_field() ?>
            <div class="modal-header"><h5 class="modal-title">Kategori Düzenle</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Kategori Adı</label><input class="form-control" name="name" value="<?= e($c['name']) ?>" required maxlength="150"></div>
                <div class="mb-3"><label class="form-label">Açıklama</label><textarea class="form-control" name="description" rows="3" maxlength="2000"><?= e($c['description']) ?></textarea></div>
                <div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="catActive<?= e($c['id']) ?>" <?= (int) $c['is_active'] === 1 ? 'checked' : '' ?>><label class="form-check-label" for="catActive<?= e($c['id']) ?>">Aktif (pasife alınırsa hizmetler de pasife alınır)</label></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Vazgeç</button><button type="submit" class="btn btn-primary">Güncelle</button></div>
        </form>
    </div></div>
</div>
<?php endforeach; ?>
