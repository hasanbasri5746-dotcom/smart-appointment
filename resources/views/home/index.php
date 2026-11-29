<?php
$faqs = [
    ['Randevu oluşturmak ücretsiz mi?', 'Evet, randevu oluşturma işlemi tamamen ücretsizdir. Hizmet ücretleri yalnızca hizmet alındığında ödenir.'],
    ['Randevumu iptal edebilir miyim?', 'Evet. Randevunuzun başlangıcından en az ' . (int) setting('appointment_cancellation_limit', '24') . ' saat önce "Randevularım" sayfasından iptal edebilirsiniz.'],
    ['Randevum onaylandığında nasıl haber verilir?', 'Durum değişikliklerinde uygulama içi bildirim gönderilir. Bildirimleriniz "Bildirimlerim" sayfasında listelenir.'],
    ['Aynı gün içinde birden fazla randevu alabilir miyim?', 'Çakışmayan saatlerde birden fazla randevu oluşturabilirsiniz. Sistem çakışan saatleri otomatik olarak engeller.'],
    ['Tatil günlerinde randevu alabilir miyim?', 'Hayır. Tatil ve kapalı günlerde randevu oluşturma sistemi tarafından engellenir.'],
];
?>
<!-- HERO -->
<section class="hero">
    <div class="container-xxl">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 fade-up">
                <span class="badge bg-primary-subtle text-primary mb-3"><i class="bi bi-stars me-1"></i>Akıllı Randevu Sistemi</span>
                <h1 class="hero-title">Randevunuz,<br><span class="gradient-text">birkaç tık uzağınızda.</span></h1>
                <p class="hero-subtitle mt-3">Hizmetinizi seçin, size uygun tarih ve saati belirleyin. Tüm süreç şeffaf, güvenli ve tamamen dijital.</p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <?php if (auth()->check()): ?>
                        <a href="<?= e(url('/randevu-olustur')) ?>" class="btn btn-primary btn-lg"><i class="bi bi-calendar-plus me-2"></i>Hemen Randevu Al</a>
                    <?php else: ?>
                        <a href="<?= e(url('/uye-ol')) ?>" class="btn btn-primary btn-lg"><i class="bi bi-calendar-plus me-2"></i>Randevu Al</a>
                    <?php endif; ?>
                    <a href="<?= e(url('/hizmetler')) ?>" class="btn btn-outline-secondary btn-lg">Hizmetleri Keşfet</a>
                </div>
                <div class="d-flex gap-4 mt-5">
                    <div><strong class="h4 d-block mb-0"><?= (int) count($services) ?>+</strong><span class="text-secondary small">Hizmet</span></div>
                    <div><strong class="h4 d-block mb-0"><?= (int) $staffCount ?></strong><span class="text-secondary small">Uzman Personel</span></div>
                    <div><strong class="h4 d-block mb-0"><?= (int) $completedCount ?></strong><span class="text-secondary small">Tamamlanan Randevu</span></div>
                </div>
            </div>
            <div class="col-lg-6 fade-up">
                <div class="hero-illustration">
                    <div class="float-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <strong><i class="bi bi-calendar-event text-primary me-2"></i>Randevu Özeti</strong>
                            <span class="badge bg-success-subtle text-success">Onaylandı</span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="icon-circle"><i class="bi bi-scissors"></i></span>
                            <div><strong class="d-block">Saç Kesimi</strong><span class="text-secondary small">Zeynep Demir · 30 dk</span></div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between small"><span class="text-secondary">Tarih</span><strong><?= e(format_date(date('Y-m-d', strtotime('+2 days')), 'd.m.Y l')) ?></strong></div>
                        <div class="d-flex justify-content-between small mt-2"><span class="text-secondary">Saat</span><strong>10:00 - 10:30</strong></div>
                    </div>
                    <div class="float-card small">
                        <div class="d-flex align-items-center gap-2"><span class="badge bg-primary rounded-circle"><i class="bi bi-check-lg"></i></span><strong class="small">Randevunuz hazır!</strong></div>
                        <p class="text-secondary mb-0 mt-2" style="font-size:.75rem">Size bir bildirim gönderildi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- HİZMETLER -->
<section class="section" id="hizmetler">
    <div class="container-xxl">
        <div class="text-center mb-5">
            <h2 class="section-title display-6">Sunulan Hizmetler</h2>
            <p class="section-subtitle">İhtiyacınıza uygun hizmeti keşfedin, randevunuzu hemen oluşturun.</p>
        </div>
        <div class="row g-3">
            <?php foreach ($services as $s): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card-sa hoverable h-100">
                        <span class="badge bg-primary-subtle text-primary mb-3"><?= e($s['category_name']) ?></span>
                        <h3 class="h5 fw-bold"><?= e($s['name']) ?></h3>
                        <p class="text-secondary small"><?= e(str_limit($s['description'], 95)) ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="small text-secondary"><i class="bi bi-clock me-1"></i><?= (int) $s['duration_minutes'] ?> dk · <?= e(format_price($s['price'])) ?></span>
                            <a href="<?= e(url('/hizmetler/' . $s['id'])) ?>" class="btn btn-sm btn-soft">Detay</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if ($services === []): ?><p class="text-center text-secondary">Henüz hizmet eklenmemiş.</p><?php endif; ?>
        </div>
        <div class="text-center mt-4"><a href="<?= e(url('/hizmetler')) ?>" class="btn btn-outline-primary">Tüm hizmetleri gör <i class="bi bi-arrow-right ms-1"></i></a></div>
    </div>
</section>

<!-- NASIL ÇALIŞIR -->
<section class="section" id="nasil-calisir" style="background:var(--sa-surface);border-block:1px solid var(--sa-border)">
    <div class="container-xxl">
        <div class="text-center mb-5">
            <h2 class="section-title display-6">Nasıl Çalışır?</h2>
            <p class="section-subtitle">Üç basit adımda randevunuzu oluşturun.</p>
        </div>
        <div class="row g-4">
            <?php
            $steps = [
                ['1', 'Hizmet Seçin', 'Kategoriler arasından ihtiyacınız olan hizmeti seçin.'],
                ['2', 'Zaman Belirleyin', 'Uygun tarih ve müsait saati saniyeler içinde seçin.'],
                ['3', 'Onay Alın', 'Randevunuzu oluşturun, onay bildirimini alın.'],
            ];
            foreach ($steps as $step): ?>
                <div class="col-md-4 text-center fade-up">
                    <div class="card-sa h-100">
                        <span class="step-number mx-auto" style="width:48px;height:48px;font-size:1.1rem"><?= e($step[0]) ?></span>
                        <h3 class="h5 fw-bold mt-3"><?= e($step[1]) ?></h3>
                        <p class="text-secondary small mb-0"><?= e($step[2]) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- AVANTAJLAR -->
<section class="section">
    <div class="container-xxl">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <h2 class="section-title display-6">Neden Bizi Tercih Etmelisiniz?</h2>
                <p class="section-subtitle">Modern teknolojiyle randevu sürecini kolaylaştırıyoruz.</p>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <?php
                    $advantages = [
                        ['bi-lightning-charge', 'Hızlı İşlem', 'Saniyeler içinde randevu oluşturun.'],
                        ['bi-shield-lock', 'Güvenli Sistem', 'Verileriniz güvenli şekilde saklanır.'],
                        ['bi-phone', 'Mobil Uyumlu', 'Her cihazdan sorunsuz erişim.'],
                        ['bi-bell', 'Anlık Bildirim', 'Durum değişikliklerini anında görün.'],
                        ['bi-calendar2-x', 'Çakışma Yok', 'Dolu saatler otomatik engellenir.'],
                        ['bi-graph-up', 'Şeffaf Takip', 'Tüm randevu geçmişiniz bir arada.'],
                    ];
                    foreach ($advantages as $adv): ?>
                        <div class="col-sm-6">
                            <div class="card-sa h-100 d-flex gap-3 align-items-start">
                                <span class="icon-circle flex-shrink-0"><i class="bi <?= e($adv[0]) ?>"></i></span>
                                <div><h3 class="h6 fw-bold mb-1"><?= e($adv[1]) ?></h3><p class="text-secondary small mb-0"><?= e($adv[2]) ?></p></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SSS -->
<section class="section" id="sss" style="background:var(--sa-surface);border-block:1px solid var(--sa-border)">
    <div class="container-xxl">
        <div class="text-center mb-5"><h2 class="section-title display-6">Sıkça Sorulan Sorular</h2></div>
        <div class="row justify-content-center"><div class="col-lg-9">
            <div class="accordion">
                <?php foreach ($faqs as $i => $faq): ?>
                    <div class="accordion-item mb-2 rounded-4 overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $i === 0 ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>">
                                <?= e($faq[0]) ?>
                            </button>
                        </h2>
                        <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
                            <div class="accordion-body small"><?= e($faq[1]) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div></div>
    </div>
</section>

<!-- İLETİŞİM -->
<section class="section" id="iletisim">
    <div class="container-xxl">
        <div class="row g-4">
            <div class="col-lg-5">
                <h2 class="section-title display-6">Bize Yazın</h2>
                <p class="section-subtitle">Sorularınızı iletişim formuyla gönderebilirsiniz.</p>
                <div class="card-sa mt-4">
                    <p class="small mb-2"><i class="bi bi-geo-alt text-primary me-2"></i><?= e(setting('site_address', '')) ?></p>
                    <p class="small mb-2"><i class="bi bi-telephone text-primary me-2"></i><?= e(setting('site_phone', '')) ?></p>
                    <p class="small mb-0"><i class="bi bi-envelope text-primary me-2"></i><?= e(setting('site_email', '')) ?></p>
                    <?php if ($holidays !== []): ?>
                        <hr><strong class="small">Yaklaşan kapalı günler</strong>
                        <?php foreach ($holidays as $h): ?>
                            <div class="small text-secondary mt-1"><?= e(format_date($h['holiday_date'])) ?> · <?= e($h['title']) ?></div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card-sa">
                    <form method="post" action="<?= e(url('/iletisim')) ?>">
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label" for="name">Ad Soyad</label><input class="form-control" id="name" name="name" value="<?= e(old('name')) ?>" required></div>
                            <div class="col-md-6"><label class="form-label" for="contact_email">E-posta</label><input type="email" class="form-control" id="contact_email" name="email" value="<?= e(old('email')) ?>" required></div>
                            <div class="col-12"><label class="form-label" for="message">Mesajınız</label><textarea class="form-control" id="message" name="message" rows="5" required><?= e(old('message')) ?></textarea></div>
                            <div class="col-12"><button type="submit" class="btn btn-primary"><i class="bi bi-send me-2"></i>Mesajı Gönder</button></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
