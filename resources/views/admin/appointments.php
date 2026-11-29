<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><h1 class="h2 fw-bold mb-1">Randevu Yönetimi</h1><p class="text-secondary mb-0"><?= (int) $total ?> kayıt listeleniyor.</p></div>
</div>

<div class="card-sa mb-4">
    <form method="get" action="<?= e(url('/admin/randevular')) ?>" class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label small">Arama</label><input class="form-control form-control-sm" name="q" value="<?= e($filters['q']) ?>" placeholder="Kod, ad, telefon, e-posta"></div>
        <div class="col-md-2"><label class="form-label small">Başlangıç</label><input type="date" class="form-control form-control-sm" name="date_from" value="<?= e($filters['date_from']) ?>"></div>
        <div class="col-md-2"><label class="form-label small">Bitiş</label><input type="date" class="form-control form-control-sm" name="date_to" value="<?= e($filters['date_to']) ?>"></div>
        <div class="col-md-2"><label class="form-label small">Durum</label>
            <select class="form-select form-select-sm" name="status"><option value="">Tümü</option>
                <?php foreach (\App\Models\Appointment::STATUSES as $s): ?><option value="<?= e($s) ?>" <?= $filters['status'] === $s ? 'selected' : '' ?>><?= e(status_label($s)) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3"><label class="form-label small">Hizmet</label>
            <select class="form-select form-select-sm" name="service_id"><option value="">Tümü</option>
                <?php foreach ($services as $s): ?><option value="<?= e($s['id']) ?>" <?= (int) $filters['service_id'] === (int) $s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3"><label class="form-label small">Personel</label>
            <select class="form-select form-select-sm" name="staff_id"><option value="">Tümü</option>
                <?php foreach ($staff as $s): ?><option value="<?= e($s['id']) ?>" <?= (int) $filters['staff_id'] === (int) $s['id'] ? 'selected' : '' ?>><?= e($s['full_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3"><label class="form-label small">Kullanıcı</label>
            <select class="form-select form-select-sm" name="user_id"><option value="">Tümü</option>
                <?php foreach ($users as $u): ?><option value="<?= e($u['id']) ?>" <?= (int) $filters['user_id'] === (int) $u['id'] ? 'selected' : '' ?>><?= e($u['full_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-search me-1"></i>Filtrele</button>
            <a href="<?= e(url('/admin/randevular')) ?>" class="btn btn-outline-secondary btn-sm">Temizle</a>
        </div>
    </form>
    <hr>
    <form method="post" action="<?= e(url('/admin/randevular/disport')) ?>" class="d-flex flex-wrap gap-2 align-items-center">
        <?= csrf_field() ?>
        <?php foreach ($filters as $key => $value): ?><input type="hidden" name="<?= e($key) ?>" value="<?= e($value) ?>"><?php endforeach; ?>
        <span class="small text-secondary me-auto">Filtrelenen kayıtları dışa aktarın.</span>
        <button type="submit" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-excel me-2"></i>CSV / Excel İndir</button>
    </form>
</div>

<div class="card-sa">
    <?php if ($appointments === []): ?>
        <div class="empty-state"><i class="bi bi-calendar-x d-block mb-2"></i><p class="mb-0">Kriterlere uygun randevu bulunamadı.</p></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table-sa">
                <thead><tr><th>Kod</th><th>Kullanıcı</th><th>Telefon</th><th>Hizmet</th><th>Personel</th><th>Tarih</th><th>Saat</th><th>Durum</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($appointments as $a): ?>
                    <tr>
                        <td><a href="<?= e(url('/admin/randevular/' . $a['id'])) ?>" class="code-chip"><?= e($a['appointment_code']) ?></a></td>
                        <td><?= e($a['user_name']) ?></td>
                        <td class="text-secondary small"><?= e($a['user_phone']) ?></td>
                        <td><?= e($a['service_name']) ?></td>
                        <td><?= e($a['staff_name'] ?? '-') ?></td>
                        <td><?= e(format_date($a['appointment_date'])) ?></td>
                        <td><?= e(format_time($a['start_time'])) ?></td>
                        <td><?= status_badge($a['status']) ?></td>
                        <td><a href="<?= e(url('/admin/randevular/' . $a['id'])) ?>" class="btn btn-sm btn-soft btn-icon" title="Detay / Durum"><i class="bi bi-sliders"></i></a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($pages > 1): ?>
            <?php $p = $filters; ?>
            <nav class="mt-3"><ul class="pagination pagination-sm justify-content-center mb-0">
                <?php for ($i = 1; $i <= $pages; $i++): ?><?php $p['p'] = $i; ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="<?= e(url('/admin/randevular') . '?' . http_build_query($p)) ?>"><?= $i ?></a></li>
                <?php endfor; ?>
            </ul></nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
