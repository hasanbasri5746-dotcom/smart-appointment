<?php
$a = $appointment;
$canCancel = in_array($a['status'], ['pending', 'confirmed'], true);
$canEdit = $canCancel;
$appointmentAt = strtotime($a['appointment_date'] . ' ' . $a['start_time']);
$tooLate = $cancellationLimit > 0 && ($appointmentAt - time()) < ($cancellationLimit * 3600);
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <a href="<?= e(url('/randevularim')) ?>" class="small text-secondary"><i class="bi bi-arrow-left me-1"></i>Randevularım</a>
        <h1 class="h2 fw-bold mb-1">Randevu Detayı</h1>
        <p class="mb-0"><span class="code-chip"><?= e($a['appointment_code']) ?></span> <?= status_badge($a['status']) ?></p>
    </div>
    <div class="d-flex gap-2">
        <?php if ($canEdit): ?>
            <a href="<?= e(url('/randevularim/' . $a['id'] . '/degistir')) ?>" class="btn btn-outline-primary"><i class="bi bi-pencil me-2"></i>Değiştir</a>
        <?php endif; ?>
        <?php if ($canCancel): ?>
            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#cancelModal"><i class="bi bi-x-circle me-2"></i>İptal Et</button>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-sa h-100">
            <h2 class="h5 fw-bold mb-4">Randevu Bilgileri</h2>
            <div class="row g-3">
                <div class="col-md-6"><span class="text-secondary small d-block">Hizmet</span><strong><?= e($a['service_name']) ?></strong> <span class="text-secondary small">(<?= (int) $a['duration_minutes'] ?> dk)</span></div>
                <div class="col-md-6"><span class="text-secondary small d-block">Kategori</span><strong><?= e($a['category_name']) ?></strong></div>
                <div class="col-md-6"><span class="text-secondary small d-block">Personel</span><strong><?= e($a['staff_name'] ?? 'Atanmadı') ?></strong></div>
                <div class="col-md-6"><span class="text-secondary small d-block">Ücret</span><strong><?= e(format_price($a['price'])) ?></strong></div>
                <div class="col-md-6"><span class="text-secondary small d-block">Tarih</span><strong><?= e(format_date($a['appointment_date'], 'd.m.Y l')) ?></strong></div>
                <div class="col-md-6"><span class="text-secondary small d-block">Saat</span><strong><?= e(format_time($a['start_time'])) ?> - <?= e(format_time($a['end_time'])) ?></strong></div>
                <div class="col-12"><span class="text-secondary small d-block">Sizin Notunuz</span><p class="mb-0"><?= e($a['user_note'] ?: '-') ?></p></div>
                <?php if (!empty($a['admin_note'])): ?>
                    <div class="col-12"><span class="text-secondary small d-block">Yönetici Notu</span><p class="mb-0"><?= e($a['admin_note']) ?></p></div>
                <?php endif; ?>
                <?php if ($a['status'] === 'cancelled'): ?>
                    <div class="col-12 alert alert-secondary mb-0"><i class="bi bi-info-circle me-2"></i>İptal nedeni: <?= e($a['cancellation_reason'] ?: '-') ?> <span class="small text-secondary">(<?= e(format_datetime($a['cancelled_at'])) ?>)</span></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card-sa mt-4">
            <h2 class="h5 fw-bold mb-3">İşlem Geçmişi</h2>
            <?php if ($logs === []): ?>
                <p class="text-secondary small mb-0">Kayıt yok.</p>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($logs as $log): ?>
                        <div class="list-group-item px-0 d-flex justify-content-between gap-2">
                            <div>
                                <strong class="small"><?= e($log['action']) ?></strong>
                                <div class="text-secondary small"><?= e($log['description'] ?: '—') ?></div>
                            </div>
                            <span class="text-secondary small text-nowrap"><?= e(format_datetime($log['created_at'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-sa">
            <h2 class="h5 fw-bold mb-3">Durum Takibi</h2>
            <?php foreach (\App\Models\Appointment::STATUSES as $index => $s): ?>
                <?php $currentIndex = array_search($a['status'], \App\Models\Appointment::STATUSES, true); ?>
                <div class="d-flex align-items-center gap-2 mb-3 <?= $index > $currentIndex ? 'opacity-50' : '' ?>">
                    <span class="step-number" style="background:<?= $index <= $currentIndex ? 'var(--sa-primary)' : 'var(--sa-border)' ?>"><?= e((string) ($index + 1)) ?></span>
                    <span class="small fw-semibold"><?= e(status_label($s)) ?></span>
                    <?php if ($s === $a['status']): ?><i class="bi bi-check2-circle text-primary ms-auto"></i><?php endif; ?>
                </div>
            <?php endforeach; ?>
            <div class="alert alert-light small mb-0">Randevu talebiniz yönetici tarafından değerlendirildiğinde durum burada güncellenir ve bildirim gönderilir.</div>
        </div>

        <?php if ($a['status'] === 'completed'): ?>
            <div class="card-sa mt-4">
                <h2 class="h5 fw-bold mb-3">Değerlendirmeniz</h2>
                <?php if (!empty($review)): ?>
                    <div class="stars-display fs-5" aria-label="<?= (int) $review['rating'] ?>/5 yıldız">
                        <?= str_repeat('★', (int) $review['rating']) ?><span class="stars-empty"><?= str_repeat('★', 5 - (int) $review['rating']) ?></span>
                    </div>
                    <p class="small text-secondary mt-2 mb-3"><?= e($review['comment'] ?: 'Yorum bırakmadınız.') ?></p>
                    <a href="<?= e(url('/randevularim/' . $a['id'] . '/puan')) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i>Değerlendirmeyi düzenle</a>
                <?php else: ?>
                    <p class="text-secondary small">Bu randevuyu değerlendirerek deneyiminizi paylaşabilirsiniz.</p>
                    <a href="<?= e(url('/randevularim/' . $a['id'] . '/puan')) ?>" class="btn btn-sm btn-soft"><i class="bi bi-star me-1"></i>Puan ver</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($canCancel): ?>
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="background:var(--sa-surface);color:var(--sa-text)">
            <form method="post" action="<?= e(url('/randevularim/' . $a['id'] . '/iptal')) ?>">
                <?= csrf_field() ?>
                <div class="modal-header"><h5 class="modal-title">Randevuyu iptal et</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <p class="text-secondary small"><?= e($a['appointment_code']) ?> numaralı randevunuzu iptal etmek üzeresiniz. Bu işlem geri alınamaz.</p>
                    <?php if ($tooLate): ?>
                        <div class="alert alert-warning small">Randevu saatinize <?= (int) $cancellationLimit ?> saatten az kaldığı için iptal talebiniz reddedilebilir.</div>
                    <?php endif; ?>
                    <label class="form-label" for="cancellation_reason">İptal nedeni</label>
                    <textarea class="form-control" id="cancellation_reason" name="cancellation_reason" rows="3" maxlength="500" placeholder="Neden iptal etmek istiyorsunuz?"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Vazgeç</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-x-circle me-2"></i>İptali Onayla</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
