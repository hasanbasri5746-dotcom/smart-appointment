<?php $a = $appointment; ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Randevuyu Değiştir</h1>
        <p class="text-secondary mb-0"><?= e($a['appointment_code']) ?> · <?= e($a['service_name']) ?> · <?= e($a['staff_name']) ?></p>
    </div>
    <a href="<?= e(url('/randevularim/' . $a['id'])) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Detaya dön</a>
</div>

<div class="card-sa mx-auto" style="max-width:860px">
    <div class="alert alert-info small">
        <i class="bi bi-info-circle me-2"></i>Yeni bir tarih ve saat seçtiğinizde randevunuz yeniden onay sürecine alınır.
    </div>
    <form method="post" action="<?= e(url('/randevularim/' . $a['id'] . '/degistir')) ?>"
          data-slot-wizard
          data-services-url="<?= e(url('/api/services')) ?>"
          data-staff-url="<?= e(url('/api/staff')) ?>"
          data-slots-url="<?= e(url('/api/slots')) ?>"
          data-service-id="<?= e((string) $a['service_id']) ?>"
          data-staff-id="<?= e((string) $a['staff_id']) ?>"
          data-service-name="<?= e($a['service_name']) ?>"
          data-staff-name="<?= e($a['staff_name']) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="appointment_date" data-role="date-input" value="<?= e($a['appointment_date']) ?>">
        <input type="hidden" name="start_time" data-role="start-input" value="">

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="edit_date">Yeni Tarih</label>
                <input type="date" class="form-control" id="edit_date" data-role="date"
                       min="<?= e(date('Y-m-d')) ?>" max="<?= e($maxDate) ?>" value="<?= e($a['appointment_date']) ?>">
                <div class="form-text">Mevcut: <?= e(format_date($a['appointment_date'])) ?> · <?= e(format_time($a['start_time'])) ?></div>
            </div>
            <div class="col-md-8">
                <label class="form-label">Müsait Saatler</label>
                <div class="slot-grid" data-role="slots"></div>
                <div class="mt-2" data-role="slot-message"></div>
            </div>
        </div>

        <div class="summary-box p-3 mt-3 small">
            <div class="row g-2">
                <div class="col-sm-6"><span class="text-secondary">Hizmet:</span> <strong data-summary="service">-</strong></div>
                <div class="col-sm-6"><span class="text-secondary">Personel:</span> <strong data-summary="staff">-</strong></div>
                <div class="col-sm-6"><span class="text-secondary">Yeni tarih:</span> <strong data-summary="date">-</strong></div>
                <div class="col-sm-6"><span class="text-secondary">Yeni saat:</span> <strong data-summary="time">-</strong></div>
            </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="<?= e(url('/randevularim/' . $a['id'])) ?>" class="btn btn-outline-secondary">Vazgeç</a>
            <button type="submit" class="btn btn-primary" data-role="confirm" disabled><i class="bi bi-check-circle me-2"></i>Değişikliği Kaydet</button>
        </div>
    </form>
</div>
