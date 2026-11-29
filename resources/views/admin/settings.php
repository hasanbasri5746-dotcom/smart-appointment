<div class="d-flex justify-content-between align-items-end mb-4">
    <div><h1 class="h2 fw-bold mb-1">Sistem Ayarları</h1><p class="text-secondary mb-0">Site bilgileri ve randevu kuralları.</p></div>
</div>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-sa">
            <h2 class="h5 fw-bold mb-4">Genel Ayarlar</h2>
            <form method="post" action="<?= e(url('/admin/ayarlar')) ?>">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-8"><label class="form-label">Site Adı</label><input class="form-control" name="site_name" value="<?= e($settings['site_name'] ?? '') ?>" required></div>
                    <div class="col-md-4"><label class="form-label">Saat Dilimi</label><input class="form-control" name="timezone" value="<?= e($settings['timezone'] ?? 'Europe/Istanbul') ?>"></div>
                    <div class="col-md-6"><label class="form-label">E-posta</label><input type="email" class="form-control" name="site_email" value="<?= e($settings['site_email'] ?? '') ?>" required></div>
                    <div class="col-md-6"><label class="form-label">Telefon</label><input class="form-control" name="site_phone" value="<?= e($settings['site_phone'] ?? '') ?>" required></div>
                    <div class="col-12"><label class="form-label">Adres</label><input class="form-control" name="site_address" value="<?= e($settings['site_address'] ?? '') ?>"></div>
                    <div class="col-md-4"><label class="form-label">İptal Sınırı (saat)</label><input type="number" min="0" class="form-control" name="appointment_cancellation_limit" value="<?= e($settings['appointment_cancellation_limit'] ?? '24') ?>" required></div>
                    <div class="col-md-4"><label class="form-label">İleri Randevu Günü</label><input type="number" min="1" class="form-control" name="appointment_advance_days" value="<?= e($settings['appointment_advance_days'] ?? '60') ?>" required></div>
                    <div class="col-md-4"><label class="form-label">Varsayılan Slot (dk)</label><input type="number" min="5" class="form-control" name="default_slot_interval" value="<?= e($settings['default_slot_interval'] ?? '30') ?>" required></div>
                    <div class="col-md-6"><label class="form-label">Sayfa Başı Kayıt</label><input type="number" min="5" class="form-control" name="items_per_page" value="<?= e($settings['items_per_page'] ?? '10') ?>" required></div>
                    <div class="col-md-6 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="maintenance_mode" value="1" id="maintenanceMode" <?= ($settings['maintenance_mode'] ?? '0') === '1' ? 'checked' : '' ?>><label class="form-check-label" for="maintenanceMode">Bakım modu</label></div></div>
                </div>
                <button type="submit" class="btn btn-primary mt-4"><i class="bi bi-save me-2"></i>Ayarları Kaydet</button>
            </form>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-sa">
            <h2 class="h5 fw-bold mb-3">Kurulum Bilgileri</h2>
            <ul class="list-unstyled small text-secondary mb-0">
                <li class="mb-2"><i class="bi bi-database me-2 text-primary"></i>Veritabanı: <strong><?= e(env('DB_NAME')) ?></strong></li>
                <li class="mb-2"><i class="bi bi-hdd me-2 text-primary"></i>MySQL: <?= e(env('DB_HOST')) ?>:<?= e(env('DB_PORT')) ?></li>
                <li class="mb-2"><i class="bi bi-clock me-2 text-primary"></i>Tema: Açık / Koyu desteği aktif</li>
                <li class="mb-2"><i class="bi bi-shield-lock me-2 text-primary"></i>Şifreler bcrypt ile hashleniyor</li>
                <li><i class="bi bi-file-earmark-text me-2 text-primary"></i>Kurulum: <code>README.md</code></li>
            </ul>
        </div>
    </div>
</div>
