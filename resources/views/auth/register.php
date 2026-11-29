<div class="auth-card fade-up">
    <h1 class="mb-1">Hesap oluşturun</h1>
    <p class="text-secondary mb-4">Birkaç saniyede randevu almaya başlayın.</p>

    <form method="post" action="<?= e(url('/uye-ol')) ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="full_name">Ad Soyad</label>
            <input type="text" class="form-control" id="full_name" name="full_name" value="<?= e(old('full_name')) ?>" placeholder="Adınız Soyadınız" autocomplete="name" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">E-posta</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= e(old('email')) ?>" placeholder="ornek@eposta.com" autocomplete="email" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="phone">Telefon</label>
            <input type="tel" class="form-control" id="phone" name="phone" value="<?= e(old('phone')) ?>" placeholder="05XX XXX XX XX" autocomplete="tel" required>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <label class="form-label" for="password">Şifre</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="En az 8 karakter" autocomplete="new-password" required>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="password_confirmation">Şifre Tekrar</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Şifreyi tekrarlayın" autocomplete="new-password" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2"><i class="bi bi-person-plus me-2"></i>Üye Ol</button>
    </form>

    <p class="text-center text-secondary small mt-4 mb-0">Zaten hesabınız var mı? <a href="<?= e(url('/login')) ?>">Giriş yapın</a></p>
</div>
