<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-sa fade-up">
            <h1 class="h4 fw-bold mb-1">Şifre değiştir</h1>
            <p class="text-secondary small mb-4">Hesap güvenliğiniz için düzenli olarak şifrenizi güncelleyin.</p>
            <form method="post" action="<?= e(url('/sifre-degistir')) ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="current_password">Mevcut Şifre</label>
                    <input type="password" class="form-control" id="current_password" name="current_password" autocomplete="current-password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Yeni Şifre</label>
                    <input type="password" class="form-control" id="password" name="password" autocomplete="new-password" required>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password_confirmation">Yeni Şifre Tekrar</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
                </div>
                <button type="submit" class="btn btn-primary"><i class="bi bi-shield-lock me-2"></i>Şifreyi Güncelle</button>
            </form>
        </div>
    </div>
</div>
