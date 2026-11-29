<div class="d-flex justify-content-between align-items-center mb-4">
    <div><a href="<?= e(url('/admin/kullanicilar')) ?>" class="small text-secondary"><i class="bi bi-arrow-left me-1"></i>Kullanıcılar</a><h1 class="h2 fw-bold mb-0">Kullanıcı Düzenle</h1></div>
</div>
<div class="card-sa mx-auto" style="max-width:760px">
    <form method="post" action="<?= e(url('/admin/kullanicilar/' . $user['id'])) ?>">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="full_name">Ad Soyad</label><input class="form-control" id="full_name" name="full_name" value="<?= e(old('full_name', $user['full_name'])) ?>" required></div>
        <div class="row g-3">
            <div class="col-md-6 mb-3"><label class="form-label" for="email">E-posta</label><input type="email" class="form-control" id="email" name="email" value="<?= e(old('email', $user['email'])) ?>" required></div>
            <div class="col-md-6 mb-3"><label class="form-label" for="phone">Telefon</label><input class="form-control" id="phone" name="phone" value="<?= e(old('phone', $user['phone'])) ?>" required></div>
        </div>
        <div class="mb-4"><label class="form-label" for="role">Rol</label><select class="form-select" id="role" name="role"><option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>Kullanıcı</option><option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Yönetici</option></select></div>
        <div class="d-flex gap-2"><button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Kaydet</button><a href="<?= e(url('/admin/kullanicilar')) ?>" class="btn btn-outline-secondary">Vazgeç</a></div>
    </form>
</div>
