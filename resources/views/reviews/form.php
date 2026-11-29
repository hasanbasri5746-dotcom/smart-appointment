<?php
$a = $appointment;
$seciliPuan = (int) (old('rating') ?: ($review['rating'] ?? 0));
$yorum = (string) old('comment', $review['comment'] ?? '');
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <a href="<?= e(url('/randevularim/' . $a['id'])) ?>" class="small text-secondary"><i class="bi bi-arrow-left me-1"></i>Randevu detayına dön</a>

        <div class="card-sa mt-3">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1"><?= $review ? 'Değerlendirmenizi Güncelleyin' : 'Randevunuzu Değerlendirin' ?></h1>
                    <p class="text-secondary small mb-0">Deneyiminizi paylaşarak hizmet kalitemizi artırmamıza yardımcı olun.</p>
                </div>
                <span class="code-chip"><?= e($a['appointment_code']) ?></span>
            </div>

            <div class="alert alert-light small mb-4">
                <i class="bi bi-calendar-check text-primary me-2"></i>
                <strong><?= e($a['service_name']) ?></strong> ·
                <?= e($a['staff_name'] ?? 'Personel atanmadı') ?> ·
                <?= e(format_date($a['appointment_date'])) ?>
            </div>

            <form method="post" action="<?= e(url('/randevularim/' . $a['id'] . '/puan')) ?>">
                <?= csrf_field() ?>

                <div class="mb-4">
                    <label class="form-label d-block">Puanınız <span class="text-danger">*</span></label>
                    <div class="rating-stars" role="radiogroup" aria-label="Puan">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" id="star<?= $i ?>" name="rating" value="<?= $i ?>" <?= $seciliPuan === $i ? 'checked' : '' ?>>
                            <label for="star<?= $i ?>" title="<?= $i ?> yıldız" aria-label="<?= $i ?> yıldız">★</label>
                        <?php endfor; ?>
                    </div>
                    <div class="form-text">1 yıldız = memnun değilim · 5 yıldız = mükemmel</div>
                </div>

                <div class="mb-4">
                    <label class="form-label" for="comment">Yorumunuz <span class="text-secondary fw-normal">(isteğe bağlı)</span></label>
                    <textarea class="form-control" id="comment" name="comment" rows="4" maxlength="1000" placeholder="Hizmet nasıldı?"><?= e($yorum) ?></textarea>
                    <div class="form-text">En fazla 1000 karakter.</div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-star-fill me-2"></i><?= $review ? 'Güncelle' : 'Değerlendirmeyi Kaydet' ?></button>
                    <a href="<?= e(url('/randevularim/' . $a['id'])) ?>" class="btn btn-outline-secondary">Vazgeç</a>
                </div>
            </form>
        </div>
    </div>
</div>
