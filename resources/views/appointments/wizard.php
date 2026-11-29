<?php
$old = flash('input') ?? [];
$oldService = (int) ($old['service_id'] ?? $preselectedService ?? 0);
$oldStaff = (int) ($old['staff_id'] ?? 0);
$oldDate = (string) ($old['appointment_date'] ?? $preselectedDate ?? date('Y-m-d'));
$oldNote = (string) ($old['user_note'] ?? '');
$oldCategoryId = $oldService > 0 ? (int) (\App\Models\Service::find($oldService)['category_id'] ?? 0) : 0;
?>
<div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Yeni Randevu Oluştur</h1>
        <p class="text-secondary mb-0">Hizmet seçin, tarih ve saat belirleyin, onaylayın.</p>
    </div>
    <a href="<?= e(url('/randevularim')) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Randevularıma dön</a>
</div>

<div class="card-sa mx-auto" style="max-width:980px">
    <div class="d-flex justify-content-between mb-4 gap-2">
        <?php foreach (['1' => 'Hizmet Seçimi', '2' => 'Tarih & Saat', '3' => 'Onay'] as $num => $label): ?>
            <div class="flex-grow-1 text-center" data-step-indicator="<?= e($num) ?>" style="border-bottom:3px solid var(--sa-border);padding-bottom:.6rem">
                <span class="step-number" style="margin:0 auto .4rem"><?= e($num) ?></span>
                <div class="small fw-semibold"><?= e($label) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <form method="post" action="<?= e(url('/randevu-olustur')) ?>"
          data-slot-wizard
          data-services-url="<?= e(url('/api/services')) ?>"
          data-staff-url="<?= e(url('/api/staff')) ?>"
          data-slots-url="<?= e(url('/api/slots')) ?>"
          data-preselected-service="<?= e((string) $oldService) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="service_id" data-role="service-input" value="<?= e((string) $oldService) ?>">
        <input type="hidden" name="staff_id" data-role="staff-input" value="<?= e((string) $oldStaff) ?>">
        <input type="hidden" name="appointment_date" data-role="date-input" value="<?= e($oldDate) ?>">
        <input type="hidden" name="start_time" data-role="start-input" value="">

        <!-- ADIM 1 -->
        <div class="wizard-step active" data-step="1">
            <h2 class="h5 fw-bold mb-3">1. Hizmetinizi seçin</h2>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="category_id">Kategori</label>
                    <select class="form-select" id="category_id" data-role="category">
                        <option value="">Kategori seçin</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= e($c['id']) ?>" <?= $oldCategoryId === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="service_select">Hizmet</label>
                    <select class="form-select" id="service_select" data-role="service">
                        <option value="">Önce kategori seçin</option>
                        <?php foreach ($services as $s): ?>
                            <option value="<?= e($s['id']) ?>" <?= (int) $s['id'] === $oldService ? 'selected' : '' ?>><?= e($s['name']) ?> · <?= e(format_price($s['price'])) ?> · <?= (int) $s['duration_minutes'] ?> dk</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="staff_select">Personel</label>
                    <select class="form-select" id="staff_select" data-role="staff">
                        <option value="">Önce hizmet seçin</option>
                        <?php foreach ($staff as $p): ?>
                            <option value="<?= e($p['id']) ?>" <?= (int) $p['id'] === $oldStaff ? 'selected' : '' ?>><?= e($p['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="d-flex justify-content-end mt-4">
                <button type="button" class="btn btn-primary" data-next="2">Devam Et <i class="bi bi-arrow-right ms-1"></i></button>
            </div>
        </div>

        <!-- ADIM 2 -->
        <div class="wizard-step" data-step="2">
            <h2 class="h5 fw-bold mb-3">2. Tarih ve saat seçin</h2>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="appointment_date">Randevu Tarihi</label>
                    <input type="date" class="form-control" id="appointment_date" data-role="date"
                           min="<?= e(date('Y-m-d')) ?>" max="<?= e($maxDate) ?>" value="<?= e($oldDate) ?>">
                    <div class="form-text">En fazla <?= e($maxDate) ?> tarihine kadar randevu alabilirsiniz.</div>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Müsait Saatler</label>
                    <div class="slot-grid" data-role="slots"></div>
                    <div class="mt-2" data-role="slot-message"></div>
                </div>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-outline-secondary" data-prev="1"><i class="bi bi-arrow-left me-1"></i>Geri</button>
                <button type="button" class="btn btn-primary" data-next="3">Devam Et <i class="bi bi-arrow-right ms-1"></i></button>
            </div>
        </div>

        <!-- ADIM 3 -->
        <div class="wizard-step" data-step="3">
            <h2 class="h5 fw-bold mb-3">3. Bilgileri kontrol edip onaylayın</h2>
            <div class="summary-box p-3 mb-3">
                <div class="row g-2 small">
                    <div class="col-sm-6"><span class="text-secondary">Hizmet:</span> <strong data-summary="service">-</strong></div>
                    <div class="col-sm-6"><span class="text-secondary">Personel:</span> <strong data-summary="staff">-</strong></div>
                    <div class="col-sm-6"><span class="text-secondary">Tarih:</span> <strong data-summary="date">-</strong></div>
                    <div class="col-sm-6"><span class="text-secondary">Saat:</span> <strong data-summary="time">-</strong></div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="user_note">Açıklama / Not <span class="text-secondary fw-normal">(isteğe bağlı)</span></label>
                <textarea class="form-control" id="user_note" name="user_note" rows="3" maxlength="1000" placeholder="Personelimize iletmek istediğiniz not..."><?= e($oldNote) ?></textarea>
            </div>
            <div class="alert alert-info small">
                <i class="bi bi-info-circle me-2"></i>Randevunuz oluşturulduktan sonra yönetici onayına düşer. Onaylandığında bildirim alacaksınız.
            </div>
            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-outline-secondary" data-prev="2"><i class="bi bi-arrow-left me-1"></i>Geri</button>
                <button type="submit" class="btn btn-primary" data-role="confirm" disabled><i class="bi bi-check-circle me-2"></i>Randevuyu Onayla</button>
            </div>
        </div>
    </form>
</div>
