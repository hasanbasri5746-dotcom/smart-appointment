<div class="auth-card fade-up">
    <h1 class="mb-1">Şifremi unuttum</h1>
    <p class="text-secondary mb-4">E-posta adresinizi girin, sıfırlama bağlantısı oluşturalım.</p>

    <?php if (!empty($resetLink)): ?>
        <div class="alert alert-info small">
            <i class="bi bi-info-circle me-2"></i>Aşağıdaki bağlantıyı kullanarak yeni şifrenizi belirleyebilirsiniz
            (e-posta entegrasyonu henüz yapılandırılmadığı için bağlantı burada gösterilir):
            <a href="<?= e($resetLink) ?>" class="d-block mt-2 text-break fw-semibold"><?= e($resetLink) ?></a>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('/sifremi-unuttum')) ?>">
        <?= csrf_field() ?>
        <div class="mb-4">
            <label class="form-label" for="email">E-posta</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= e(old('email')) ?>" placeholder="ornek@eposta.com" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2"><i class="bi bi-send me-2"></i>Bağlantı Oluştur</button>
    </form>
    <p class="text-center text-secondary small mt-4 mb-0"><a href="<?= e(url('/login')) ?>"><i class="bi bi-arrow-left me-1"></i>Giriş sayfasına dön</a></p>
</div>
