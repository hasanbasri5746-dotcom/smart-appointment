<div class="text-center py-5 fade-up">
    <h1 class="display-6 fw-bold">Hizmetlerimiz</h1>
    <p class="text-secondary">İhtiyacınıza uygun hizmeti seçin, size en uygun saatte randevu alın.</p>
</div>

<div class="d-flex flex-wrap gap-2 justify-content-center mb-5">
    <a href="<?= e(url('/hizmetler')) ?>" class="btn btn-sm btn-primary">Tümü</a>
    <?php foreach ($categories as $c): ?>
        <a href="#<?= e('cat-' . $c['id']) ?>" class="btn btn-sm btn-outline-secondary"><?= e($c['name']) ?></a>
    <?php endforeach; ?>
</div>

<?php if ($services === []): ?>
    <div class="card-sa empty-state"><i class="bi bi-inbox d-block mb-2"></i><p class="mb-0">Henüz aktif hizmet bulunmuyor.</p></div>
<?php else: ?>
    <?php foreach ($categories as $c): ?>
        <?php
        $items = array_values(array_filter($services, static fn ($s) => (int) $s['category_id'] === (int) $c['id']));
        if ($items === []) continue;
        ?>
        <section class="mb-5" id="<?= e('cat-' . $c['id']) ?>">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="icon-circle"><i class="bi bi-grid"></i></span>
                <div><h2 class="h4 fw-bold mb-0"><?= e($c['name']) ?></h2><p class="text-secondary small mb-0"><?= e($c['description']) ?></p></div>
            </div>
            <div class="row g-3">
                <?php foreach ($items as $s): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card-sa hoverable h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-primary-subtle text-primary"><?= e($c['name']) ?></span>
                                <span class="text-primary fw-bold"><?= e(format_price($s['price'])) ?></span>
                            </div>
                            <h3 class="h6 fw-bold"><?= e($s['name']) ?></h3>
                            <p class="text-secondary small flex-grow-1"><?= e(str_limit($s['description'], 110)) ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="small text-secondary"><i class="bi bi-clock me-1"></i><?= (int) $s['duration_minutes'] ?> dk</span>
                                <div class="d-flex gap-2">
                                    <a href="<?= e(url('/hizmetler/' . $s['id'])) ?>" class="btn btn-sm btn-outline-primary">Detay</a>
                                    <a href="<?= e(url('/randevu-olustur?service_id=' . $s['id'])) ?>" class="btn btn-sm btn-primary">Randevu Al</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
<?php endif; ?>
