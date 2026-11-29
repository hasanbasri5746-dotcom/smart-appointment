<div class="mb-4"><a href="<?= e(url('/hizmetler')) ?>" class="small text-secondary"><i class="bi bi-arrow-left me-1"></i>Tüm hizmetler</a></div>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-sa h-100">
            <span class="badge bg-primary-subtle text-primary mb-3"><?= e($service['category_name']) ?></span>
            <h1 class="h2 fw-bold"><?= e($service['name']) ?></h1>
            <p class="text-secondary"><?= e($service['description']) ?></p>
            <div class="row g-3 mt-3">
                <div class="col-sm-4"><div class="mini-stat p-3"><span class="text-secondary small d-block">Süre</span><strong><?= (int) $service['duration_minutes'] ?> dakika</strong></div></div>
                <div class="col-sm-4"><div class="mini-stat p-3"><span class="text-secondary small d-block">Ücret</span><strong><?= e(format_price($service['price'])) ?></strong></div></div>
                <div class="col-sm-4"><div class="mini-stat p-3"><span class="text-secondary small d-block">Kategori</span><strong><?= e($service['category_name']) ?></strong></div></div>
            </div>
            <?php if (!auth()->check()): ?>
                <div class="alert alert-info mt-4 small mb-0">Randevu oluşturmak için <a href="<?= e(url('/login')) ?>">giriş yapın</a> veya <a href="<?= e(url('/uye-ol')) ?>">üye olun</a>.</div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-sa h-100">
            <h2 class="h5 fw-bold mb-3">Bu hizmeti verenler</h2>
            <?php if ($staff === []): ?>
                <p class="text-secondary small">Şu anda bu hizmet için personel atanmamış.</p>
            <?php else: ?>
                <?php foreach ($staff as $p): ?>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="icon-circle" style="width:42px;height:42px;font-size:1rem"><i class="bi bi-person-badge"></i></span>
                        <div><strong class="small d-block"><?= e($p['full_name']) ?></strong><span class="text-secondary small"><?= e(str_limit($p['description'], 50)) ?></span></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            <?php if (auth()->check()): ?>
                <a href="<?= e(url('/randevu-olustur?service_id=' . $service['id'])) ?>" class="btn btn-primary w-100 mt-3"><i class="bi bi-calendar-plus me-2"></i>Randevu Oluştur</a>
            <?php else: ?>
                <a href="<?= e(url('/login')) ?>" class="btn btn-primary w-100 mt-3">Giriş Yap</a>
            <?php endif; ?>
        </div>
    </div>
</div>
