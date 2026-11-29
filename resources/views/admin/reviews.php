<?php
$ortalama = \App\Models\Review::averageRating();
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Randevu Yorumları</h1>
        <p class="text-secondary mb-0">
            Kullanıcıların tamamlanan randevularda bıraktığı puan ve yorumlar.
            <?php if ($ortalama !== null): ?> · Ortalama <strong><?= number_format($ortalama, 1, ',', '.') ?>/5</strong><?php endif; ?>
        </p>
    </div>
</div>

<div class="card-sa">
    <div class="table-responsive">
        <table class="table-sa">
            <thead><tr><th>Puan</th><th>Randevu</th><th>Kullanıcı</th><th>Hizmet</th><th>Yorum</th><th>Tarih</th></tr></thead>
            <tbody>
            <?php foreach ($reviews as $r): ?>
                <tr>
                    <td><span class="stars-display" title="<?= (int) $r['rating'] ?>/5"><?= str_repeat('★', (int) $r['rating']) ?><span class="stars-empty"><?= str_repeat('★', 5 - (int) $r['rating']) ?></span></span></td>
                    <td><a href="<?= e(url('/admin/randevular/' . $r['appointment_id'])) ?>" class="code-chip"><?= e($r['appointment_code']) ?></a></td>
                    <td><strong><?= e($r['user_name']) ?></strong></td>
                    <td><?= e($r['service_name']) ?></td>
                    <td class="small text-secondary"><?= e(str_limit((string) ($r['comment'] ?? ''), 80) ?: '—') ?></td>
                    <td class="text-secondary small text-nowrap"><?= e(format_date($r['created_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($reviews === []): ?><tr><td colspan="6" class="empty-state">Henüz yorum bulunmuyor.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
