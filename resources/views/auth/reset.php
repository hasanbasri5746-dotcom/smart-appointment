<div class="auth-card fade-up">
    <h1 class="mb-1">Yeni şifre</h1>
    <p class="text-secondary mb-4">En az 8 karakterli yeni bir şifre belirleyin.</p>

    <form method="post" action="<?= e(url('/sifre-sifirla')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <div class="mb-3">
            <label class="form-label" for="password">Yeni Şifre</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="En az 8 karakter" autocomplete="new-password" required>
        </div>
        <div class="mb-4">
            <label class="form-label" for="password_confirmation">Yeni Şifre Tekrar</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Şifreyi tekrarlayın" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2"><i class="bi bi-check2-circle me-2"></i>Şifreyi Güncelle</button>
    </form>
</div>
