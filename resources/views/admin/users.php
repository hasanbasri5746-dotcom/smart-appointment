<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><h1 class="h2 fw-bold mb-1">Kullanıcı Yönetimi</h1><p class="text-secondary mb-0"><?= (int) $total ?> kullanıcı listeleniyor.</p></div>
</div>
<div class="card-sa mb-4">
    <form method="get" action="<?= e(url('/admin/kullanicilar')) ?>" class="row g-2 align-items-end">
        <div class="col-md-5"><label class="form-label small">Arama</label><input class="form-control form-control-sm" name="q" value="<?= e($filters['q']) ?>" placeholder="Ad, e-posta veya telefon"></div>
        <div class="col-md-3"><label class="form-label small">Rol</label><select class="form-select form-select-sm" name="role"><option value="">Tümü</option><option value="user" <?= $filters['role'] === 'user' ? 'selected' : '' ?>>Kullanıcı</option><option value="admin" <?= $filters['role'] === 'admin' ? 'selected' : '' ?>>Yönetici</option></select></div>
        <div class="col-md-2"><label class="form-label small">Durum</label><select class="form-select form-select-sm" name="is_active"><option value="">Tümü</option><option value="1" <?= $filters['is_active'] === '1' ? 'selected' : '' ?>>Aktif</option><option value="0" <?= $filters['is_active'] === '0' ? 'selected' : '' ?>>Pasif</option></select></div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search me-1"></i>Filtrele</button></div>
    </form>
</div>
<div class="card-sa">
    <?php if ($users === []): ?><div class="empty-state"><i class="bi bi-people d-block mb-2"></i><p class="mb-0">Kullanıcı bulunamadı.</p></div><?php else: ?>
    <div class="table-responsive">
        <table class="table-sa">
            <thead><tr><th>ID</th><th>Ad Soyad</th><th>E-posta</th><th>Telefon</th><th>Rol</th><th>Durum</th><th>Kayıt</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td class="text-secondary small">#<?= e($u['id']) ?></td>
                    <td><strong><?= e($u['full_name']) ?></strong></td>
                    <td class="small"><?= e($u['email']) ?></td>
                    <td class="small text-secondary"><?= e($u['phone']) ?></td>
                    <td><span class="badge <?= $u['role'] === 'admin' ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' ?>"><?= $u['role'] === 'admin' ? 'Yönetici' : 'Kullanıcı' ?></span></td>
                    <td><span class="badge <?= (int) $u['is_active'] === 1 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>"><?= (int) $u['is_active'] === 1 ? 'Aktif' : 'Pasif' ?></span></td>
                    <td class="small text-secondary"><?= e(format_date($u['created_at'])) ?></td>
                    <td><div class="d-flex gap-1">
                        <a href="<?= e(url('/admin/kullanicilar/' . $u['id'])) ?>" class="btn btn-sm btn-soft btn-icon" title="Düzenle"><i class="bi bi-pencil"></i></a>
                        <form method="post" action="<?= e(url('/admin/kullanicilar/' . $u['id'] . '/durum')) ?>" data-confirm="Kullanıcı durumu değiştirilecek. Devam edilsin mi?">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-<?= (int) $u['is_active'] === 1 ? 'danger' : 'success' ?> btn-icon" title="<?= (int) $u['is_active'] === 1 ? 'Pasife al' : 'Aktifleştir' ?>"><i class="bi bi-<?= (int) $u['is_active'] === 1 ? 'person-lock' : 'person-check' ?>"></i></button>
                        </form>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
