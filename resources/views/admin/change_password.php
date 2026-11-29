<?php if (setting('admin_password_change_required', '0') === '1'): ?>
    <div class="alert alert-warning"><i class="bi bi-shield-exclamation me-2"></i>Güvenlik nedeniyle yönetim paneline erişmeden önce örnek yönetici şifrenizi değiştirmelisiniz.</div>
<?php endif; ?>
<div class="row justify-content-center"><div class="col-lg-7">
    <div class="card-sa">
        <h1 class="h4 fw-bold mb-1">Yönetici şifresini değiştir</h1>
        <p class="text-secondary small mb-4">Güçlü ve benzersiz bir şifre seçin.</p>
        <form method="post" action="<?= e(url('/admin/sifre-degistir')) ?>">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label" for="current_password">Mevcut Şifre</label><input type="password" class="form-control" id="current_password" name="current_password" required></div>
            <div class="mb-3"><label class="form-label" for="password">Yeni Şifre</label><input type="password" class="form-control" id="password" name="password" required></div>
            <div class="mb-4"><label class="form-label" for="password_confirmation">Yeni Şifre Tekrar</label><input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required></div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-shield-check me-2"></i>Şifreyi Güncelle</button>
        </form>
    </div>
</div></div>
