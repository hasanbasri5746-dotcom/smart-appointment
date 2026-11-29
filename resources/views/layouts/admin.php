<!doctype html>
<html lang="tr" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($title ?? 'Yönetim Paneli') ?> · <?= e(setting('site_name', APP_NAME)) ?></title>
    <script>
        (function(){try{var t=localStorage.getItem('sa-theme');if(t)document.documentElement.setAttribute('data-bs-theme',t);}catch(e){}})();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar">
        <a class="sidebar-brand" href="<?= e(url('/admin')) ?>">
            <span class="brand-icon"><i class="bi bi-calendar2-check-fill"></i></span>
            <span><?= e(setting('site_name', APP_NAME)) ?></span>
        </a>
        <nav class="sidebar-nav">
            <span class="sidebar-label">YÖNETİM</span>
            <a href="<?= e(url('/admin')) ?>" class="<?= active_nav('/admin') && !str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/') ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i>Dashboard</a>
            <a href="<?= e(url('/admin/randevular')) ?>" class="<?= active_nav('/admin/randevular') ?>"><i class="bi bi-calendar-event"></i>Randevular</a>
            <a href="<?= e(url('/admin/takvim')) ?>" class="<?= active_nav('/admin/takvim') ?>"><i class="bi bi-calendar3"></i>Takvim</a>
            <a href="<?= e(url('/admin/yorumlar')) ?>" class="<?= active_nav('/admin/yorumlar') ?>"><i class="bi bi-stars"></i>Yorumlar</a>
            <a href="<?= e(url('/admin/kullanicilar')) ?>" class="<?= active_nav('/admin/kullanicilar') ?>"><i class="bi bi-people"></i>Kullanıcılar</a>
            <span class="sidebar-label">HİZMETLER</span>
            <a href="<?= e(url('/admin/kategoriler')) ?>" class="<?= active_nav('/admin/kategoriler') ?>"><i class="bi bi-grid"></i>Hizmet Kategorileri</a>
            <a href="<?= e(url('/admin/hizmetler')) ?>" class="<?= active_nav('/admin/hizmetler') ?>"><i class="bi bi-list-check"></i>Hizmetler</a>
            <a href="<?= e(url('/admin/personeller')) ?>" class="<?= active_nav('/admin/personeller') ?>"><i class="bi bi-person-badge"></i>Personeller</a>
            <a href="<?= e(url('/admin/calisma-saatleri')) ?>" class="<?= active_nav('/admin/calisma-saatleri') ?>"><i class="bi bi-clock"></i>Çalışma Saatleri</a>
            <a href="<?= e(url('/admin/tatil-gunleri')) ?>" class="<?= active_nav('/admin/tatil-gunleri') ?>"><i class="bi bi-calendar-x"></i>Tatil Günleri</a>
            <span class="sidebar-label">SİSTEM</span>
            <a href="<?= e(url('/admin/bildirimler')) ?>" class="<?= active_nav('/admin/bildirimler') ?>"><i class="bi bi-bell"></i>Bildirimler</a>
            <a href="<?= e(url('/admin/raporlar')) ?>" class="<?= active_nav('/admin/raporlar') ?>"><i class="bi bi-bar-chart-line"></i>Raporlar</a>
            <a href="<?= e(url('/admin/ayarlar')) ?>" class="<?= active_nav('/admin/ayarlar') ?>"><i class="bi bi-gear"></i>Sistem Ayarları</a>
            <a href="<?= e(url('/')) ?>" class="mt-2"><i class="bi bi-house"></i>Siteye Dön</a>
        </nav>
    </aside>

    <div class="admin-content">
        <header class="admin-topbar">
            <button class="btn btn-sm d-lg-none" id="sidebarToggle" aria-label="Menü"><i class="bi bi-list"></i></button>
            <div class="d-none d-md-block fw-semibold"><?= e($title ?? 'Yönetim Paneli') ?></div>
            <div class="ms-auto d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-light rounded-circle theme-toggle" id="themeToggle" aria-label="Temayı değiştir"><i class="bi bi-moon-stars-fill"></i></button>
                <div class="dropdown">
                    <button class="btn btn-sm btn-soft dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-shield-check me-1"></i><?= e(auth()->name()) ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= e(url('/admin/sifre-degistir')) ?>"><i class="bi bi-key me-2"></i>Şifre Değiştir</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="post" action="<?= e(url('/admin/cikis')) ?>"><?= csrf_field() ?>
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Çıkış Yap</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <div class="admin-inner">
            <?php \App\Helpers\View::partial('layouts.partials.flash'); ?>
            <?= $content ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
<?php if (!empty($charts)): ?>
<script>
    (function () {
        const styles = getComputedStyle(document.documentElement);
        const primary = styles.getPropertyValue('--sa-primary').trim() || '#1e3a8a';
        const accent = styles.getPropertyValue('--sa-accent').trim() || '#f97316';
        const palette = [primary, accent, '#0ea5e9', '#f59e0b', '#10b981', '#8b5cf6'];
        const grid = styles.getPropertyValue('--chart-grid').trim() || '#e3e8f0';
        const text = styles.getPropertyValue('--chart-text').trim() || '#64748b';
        const mk = (id, data, label, type) => {
            const el = document.getElementById(id);
            if (!el || typeof Chart === 'undefined') return;
            new Chart(el, {
                type: type || 'bar',
                data: {
                    labels: data.map(x => x.label),
                    datasets: [{
                        label: label, data: data.map(x => Number(x.total)),
                        backgroundColor: type === 'line' ? primary + '26' : palette,
                        borderColor: type === 'line' ? primary : undefined,
                        borderWidth: type === 'line' ? 2 : 0,
                        fill: type === 'line', borderRadius: 6, tension: .35
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0, color: text }, grid: { color: grid } },
                        x: { ticks: { color: text }, grid: { display: false } }
                    }
                }
            });
        };
        mk('chartDaily', <?= json_encode($charts['daily'] ?? [], JSON_UNESCAPED_UNICODE) ?>, 'Günlük Randevu', 'line');
        mk('chartWeekly', <?= json_encode($charts['weekly'] ?? [], JSON_UNESCAPED_UNICODE) ?>, 'Haftalık Randevu');
        mk('chartMonthly', <?= json_encode($charts['monthly'] ?? [], JSON_UNESCAPED_UNICODE) ?>, 'Aylık Randevu');
        mk('chartServices', <?= json_encode($charts['services'] ?? [], JSON_UNESCAPED_UNICODE) ?>, 'Hizmet Dağılımı');
        mk('chartStatuses', <?= json_encode($charts['statuses'] ?? [], JSON_UNESCAPED_UNICODE) ?>, 'Durum Dağılımı');
    })();
</script>
<?php endif; ?>
</body>
</html>
