<div class="text-center py-5 fade-up">
    <div class="display-1 fw-bold text-primary" style="font-size:6rem;line-height:1"><?= e($code) ?></div>
    <h1 class="h3 fw-bold mt-3"><?= e($title) ?></h1>
    <p class="text-secondary mx-auto" style="max-width:520px"><?= e($message) ?></p>
    <div class="d-flex justify-content-center gap-2 mt-4">
        <a href="<?= e(url('/')) ?>" class="btn btn-primary"><i class="bi bi-house me-2"></i>Ana Sayfa</a>
        <?php if (auth()->check()): ?>
            <a href="<?= e(url(auth()->isAdmin() ? '/admin' : '/dashboard')) ?>" class="btn btn-outline-secondary">Panelime Dön</a>
        <?php else: ?>
            <a href="<?= e(url('/login')) ?>" class="btn btn-outline-secondary">Giriş Yap</a>
        <?php endif; ?>
    </div>
</div>
