<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-sa">
            <h1 class="h4 fw-bold mb-1">Bildirim Gönder</h1>
            <p class="text-secondary small mb-4">Kullanıcılara uygulama içi bildirim iletin.</p>
            <form method="post" action="<?= e(url('/admin/bildirimler')) ?>">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label">Alıcı</label><select class="form-select" name="recipient">
                    <option value="all">Tüm kullanıcılar</option>
                    <?php foreach ($users as $u): ?><option value="<?= e($u['id']) ?>"><?= e($u['full_name']) ?> (<?= e($u['email']) ?>)</option><?php endforeach; ?>
                </select></div>
                <div class="mb-3"><label class="form-label">Başlık</label><input class="form-control" name="title" required maxlength="200"></div>
                <div class="mb-3"><label class="form-label">Mesaj</label><textarea class="form-control" name="message" rows="4" required maxlength="2000"></textarea></div>
                <div class="mb-4"><label class="form-label">Tür</label><select class="form-select" name="type">
                    <option value="system">Sistem</option><option value="appointment">Randevu</option><option value="reminder">Hatırlatma</option><option value="cancellation">İptal</option>
                </select></div>
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-send me-2"></i>Bildirimi Gönder</button>
            </form>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card-sa">
            <h2 class="h5 fw-bold mb-3">Son Bildirimler</h2>
            <?php if ($notifications === []): ?><p class="text-secondary small mb-0">Bildirim bulunamadı.</p><?php else: ?>
            <div class="table-responsive">
                <table class="table-sa">
                    <thead><tr><th>Kullanıcı</th><th>Başlık</th><th>Tür</th><th>Tarih</th></tr></thead>
                    <tbody>
                    <?php foreach ($notifications as $n): ?>
                        <tr><td><?= e($n['user_name']) ?></td><td><strong class="small"><?= e($n['title']) ?></strong><div class="text-secondary small"><?= e(str_limit($n['message'], 60)) ?></div></td>
                            <td><span class="badge bg-secondary-subtle text-secondary small"><?= e($n['type']) ?></span></td>
                            <td class="small text-secondary"><?= e(format_datetime($n['created_at'])) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
