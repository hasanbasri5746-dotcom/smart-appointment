<?php $a = $appointment; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <a href="<?= e(url('/admin/randevular')) ?>" class="small text-secondary"><i class="bi bi-arrow-left me-1"></i>Randevular</a>
        <h1 class="h2 fw-bold mb-1">Randevu #<?= e($a['id']) ?></h1>
        <p class="mb-0"><span class="code-chip"><?= e($a['appointment_code']) ?></span> <?= status_badge($a['status']) ?></p>
    </div>
    <?php if ((int) ($a['user_id'] ?? 0) === auth()->id()): ?>
        <a href="<?= e(url('/randevularim/' . $a['id'])) ?>" class="btn btn-outline-secondary btn-sm">Kullanıcı görünümü</a>
    <?php endif; ?>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-sa h-100">
            <h2 class="h5 fw-bold mb-3">Randevu Bilgileri</h2>
            <div class="row g-3">
                <div class="col-md-6"><span class="text-secondary small d-block">Kullanıcı</span><strong><?= e($a['user_name']) ?></strong></div>
                <div class="col-md-6"><span class="text-secondary small d-block">Telefon / E-posta</span><strong class="small"><?= e($a['user_phone']) ?> · <?= e($a['user_email']) ?></strong></div>
                <div class="col-md-6"><span class="text-secondary small d-block">Hizmet</span><strong><?= e($a['service_name']) ?></strong> <small class="text-secondary">(<?= (int) $a['duration_minutes'] ?> dk)</small></div>
                <div class="col-md-6"><span class="text-secondary small d-block">Personel</span><strong><?= e($a['staff_name'] ?? '-') ?></strong></div>
                <div class="col-md-6"><span class="text-secondary small d-block">Tarih</span><strong><?= e(format_date($a['appointment_date'], 'd.m.Y l')) ?></strong></div>
                <div class="col-md-6"><span class="text-secondary small d-block">Saat</span><strong><?= e(format_time($a['start_time'])) ?> - <?= e(format_time($a['end_time'])) ?></strong></div>
                <div class="col-12"><span class="text-secondary small d-block">Kullanıcı Notu</span><p class="small mb-0"><?= e($a['user_note'] ?: '-') ?></p></div>
                <?php if (!empty($a['admin_note'])): ?><div class="col-12"><span class="text-secondary small d-block">Yönetici Notu</span><p class="small mb-0"><?= e($a['admin_note']) ?></p></div><?php endif; ?>
                <?php if (!empty($a['cancellation_reason'])): ?><div class="col-12"><span class="text-secondary small d-block">İptal Nedeni</span><p class="small mb-0"><?= e($a['cancellation_reason']) ?></p></div><?php endif; ?>
            </div>
        </div>

        <div class="card-sa mt-4">
            <h2 class="h5 fw-bold mb-3">İşlem Geçmişi</h2>
            <?php if ($logs === []): ?><p class="text-secondary small mb-0">Kayıt yok.</p><?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($logs as $log): ?>
                        <div class="list-group-item px-0 d-flex justify-content-between gap-2">
                            <div><strong class="small"><?= e($log['action']) ?></strong> <?= $log['old_status'] ? '<span class="text-secondary small">' . e($log['old_status']) . ' → ' . e($log['new_status']) . '</span>' : '' ?>
                                <div class="text-secondary small"><?= e($log['description'] ?: '—') ?> · <?= e($log['user_name']) ?></div>
                            </div>
                            <span class="text-secondary small text-nowrap"><?= e(format_datetime($log['created_at'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-sa">
            <h2 class="h5 fw-bold mb-3">Durum Güncelle</h2>
            <form method="post" action="<?= e(url('/admin/randevular/' . $a['id'] . '/durum')) ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="status">Yeni Durum</label>
                    <select class="form-select" id="status" name="status">
                        <?php foreach (\App\Models\Appointment::STATUSES as $s): ?>
                            <option value="<?= e($s) ?>" <?= $s === $a['status'] ? 'selected' : '' ?>><?= e(status_label($s)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="admin_note">Yönetici Notu <span class="text-secondary fw-normal">(isteğe bağlı)</span></label>
                    <textarea class="form-control" id="admin_note" name="admin_note" rows="3" maxlength="1000" placeholder="Reddetme/iptal nedeni veya açıklama"><?= e($a['admin_note']) ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100" data-confirm="Randevu durumu güncellenecek ve kullanıcıya bildirim gönderilecek. Devam edilsin mi?"><i class="bi bi-check2-square me-2"></i>Değişikliği Uygula</button>
            </form>
            <div class="alert alert-light small mt-3 mb-0">Durum değişikliği işlem kaydı olarak saklanır ve ilgili kullanıcıya uygulama içi bildirim gönderilir.</div>
        </div>
    </div>
</div>
