<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Bildirimlerim</h1>
        <p class="text-secondary mb-0"><?= (int) $unread ?> okunmamış bildiriminiz var.</p>
    </div>
    <?php if ($unread > 0): ?>
        <form method="post" action="<?= e(url('/bildirimler/okundu')) ?>">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-outline-primary btn-sm"><i class="bi bi-check2-all me-2"></i>Tümünü Okundu İşaretle</button>
        </form>
    <?php endif; ?>
</div>

<div class="card-sa">
    <?php if ($notifications === []): ?>
        <div class="empty-state"><i class="bi bi-bell d-block mb-2"></i><p class="mb-0">Henüz bildiriminiz yok.</p></div>
    <?php else: ?>
        <?php foreach ($notifications as $n): ?>
            <div class="notification-item <?= (int) $n['is_read'] === 0 ? 'unread' : '' ?>">
                <span class="notification-dot" style="<?= (int) $n['is_read'] === 1 ? 'background:transparent' : '' ?>"></span>
                <div class="flex-grow-1">
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <i class="bi bi-<?= $n['type'] === 'cancellation' ? 'x-circle' : ($n['type'] === 'appointment' ? 'calendar-check' : ($n['type'] === 'reminder' ? 'alarm' : 'info-circle')) ?> text-primary"></i>
                        <strong><?= e($n['title']) ?></strong>
                        <span class="text-secondary small"><?= e(format_datetime($n['created_at'])) ?></span>
                    </div>
                    <p class="small text-secondary mt-1 mb-2"><?= e($n['message']) ?></p>
                    <div class="d-flex gap-2">
                        <?php if ((int) $n['is_read'] === 0): ?>
                            <form method="post" action="<?= e(url('/bildirimler/' . $n['id'] . '/okundu')) ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-soft"><i class="bi bi-check2 me-1"></i>Okundu</button>
                            </form>
                        <?php endif; ?>
                        <?php if (!empty($n['appointment_id'])): ?>
                            <a href="<?= e(url('/randevularim/' . $n['appointment_id'])) ?>" class="btn btn-sm btn-outline-secondary">Randevuyu gör</a>
                        <?php endif; ?>
                        <form method="post" action="<?= e(url('/bildirimler/' . $n['id'] . '/sil')) ?>" data-confirm="Bu bildirimi silmek istediğinize emin misiniz?">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
