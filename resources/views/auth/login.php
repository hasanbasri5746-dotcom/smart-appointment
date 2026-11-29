<div class="auth-card fade-up">
    <h1 class="mb-1">Tekrar hoş geldiniz</h1>
    <p class="text-secondary mb-4">Randevularınıza kaldığınız yerden devam edin.</p>

    <form method="post" action="<?= e(url('/login')) ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="email">E-posta</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" class="form-control" id="email" name="email" value="<?= e(old('email')) ?>" placeholder="ornek@eposta.com" autocomplete="email" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Şifre</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4 small">
            <a href="<?= e(url('/sifremi-unuttum')) ?>">Şifremi unuttum</a>
            <a href="<?= e(url('/uye-ol')) ?>">Henüz üye değilim</a>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2"><i class="bi bi-box-arrow-in-right me-2"></i>Giriş Yap</button>
    </form>

    <div class="mt-4 small text-secondary">
        <div class="divider mb-3">DEMO HESAPLAR</div>
        <div><i class="bi bi-person me-2"></i>Kullanıcı: <code>demo@randevu.com</code> / <code>Demo123!</code></div>
        <div class="mt-1"><i class="bi bi-shield-check me-2"></i>Yönetici: <code>admin@randevu.com</code> / <code>Admin123!</code></div>
    </div>
    <a class="d-block text-center mt-4 small" href="<?= e(url('/')) ?>"><i class="bi bi-arrow-left me-1"></i>Ana sayfaya dön</a>
</div>
