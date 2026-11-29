<!doctype html>
<html lang="tr" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e(APP_NAME) ?> - Online randevu oluşturma ve yönetim sistemi">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($title ?? APP_NAME) ?> · <?= e(setting('site_name', APP_NAME)) ?></title>
    <script>
        (function(){try{var t=localStorage.getItem('sa-theme');if(t)document.documentElement.setAttribute('data-bs-theme',t);}catch(e){}})();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
</head>
<body class="app-body">
<?php $unread = auth()->check() ? \App\Models\Notification::unreadCount(auth()->id()) : 0; ?>
<nav class="navbar navbar-expand-lg sticky-top glass-nav">
    <div class="container-xxl">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(url('/')) ?>">
            <span class="brand-icon"><i class="bi bi-calendar2-check-fill"></i></span>
            <span class="fw-bold"><?= e(setting('site_name', APP_NAME)) ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menü">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/')) ?>">Ana Sayfa</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/hizmetler')) ?>">Hizmetler</a></li>
                <?php if (auth()->check()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('/randevu-olustur')) ?>">Randevu Al</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('/randevularim')) ?>">Randevularım</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('/takvimim')) ?>">Takvimim</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('/dashboard')) ?>">Panelim</a></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/')) ?>#iletisim">İletişim</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button type="button" class="btn btn-sm btn-light rounded-circle theme-toggle" id="themeToggle" title="Açık / koyu tema" aria-label="Temayı değiştir">
                    <i class="bi bi-moon-stars-fill"></i>
                </button>
                <?php if (auth()->check()): ?>
                    <a class="btn btn-sm btn-light position-relative rounded-circle" href="<?= e(url('/bildirimler')) ?>" title="Bildirimler">
                        <i class="bi bi-bell"></i>
                        <?php if ($unread > 0): ?><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= (int) $unread ?></span><?php endif; ?>
                    </a>
                    <?php if (auth()->isAdmin()): ?>
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('/admin')) ?>"><i class="bi bi-speedometer2 me-1"></i>Admin</a>
                    <?php endif; ?>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-soft dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i><span class="d-none d-md-inline"><?= e(auth()->name()) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= e(url('/profil')) ?>"><i class="bi bi-person me-2"></i>Profilim</a></li>
                            <li><a class="dropdown-item" href="<?= e(url('/sifre-degistir')) ?>"><i class="bi bi-key me-2"></i>Şifre Değiştir</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="post" action="<?= e(url('/cikis')) ?>"><?= csrf_field() ?>
                                    <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Çıkış Yap</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a class="btn btn-sm btn-outline-primary" href="<?= e(url('/login')) ?>">Giriş Yap</a>
                    <a class="btn btn-sm btn-primary" href="<?= e(url('/uye-ol')) ?>">Üye Ol</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<?php \App\Helpers\View::partial('layouts.partials.flash'); ?>

<main class="app-main">
    <?= $content ?>
</main>

<footer class="app-footer mt-5">
    <div class="container-xxl py-5">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold"><i class="bi bi-calendar2-check-fill text-primary me-2"></i><?= e(setting('site_name', APP_NAME)) ?></h5>
                <p class="text-secondary small">Randevu almak artık çok kolay. Hizmetinizi seçin, size uygun saati belirleyin, gerisini bize bırakın.</p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold">Hızlı Bağlantılar</h6>
                <ul class="list-unstyled small text-secondary">
                    <li><a href="<?= e(url('/hizmetler')) ?>">Hizmetler</a></li>
                    <li><a href="<?= e(url('/randevu-olustur')) ?>">Randevu Oluştur</a></li>
                    <li><a href="<?= e(url('/')) ?>#nasil-calisir">Nasıl Çalışır?</a></li>
                    <li><a href="<?= e(url('/')) ?>#sss">Sıkça Sorulan Sorular</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold">İletişim</h6>
                <p class="small text-secondary mb-1"><i class="bi bi-geo-alt me-2"></i><?= e(setting('site_address', '')) ?></p>
                <p class="small text-secondary mb-1"><i class="bi bi-telephone me-2"></i><?= e(setting('site_phone', '')) ?></p>
                <p class="small text-secondary"><i class="bi bi-envelope me-2"></i><?= e(setting('site_email', '')) ?></p>
            </div>
        </div>
        <hr>
        <p class="text-center text-secondary small mb-0">© <?= date('Y') ?> <?= e(setting('site_name', APP_NAME)) ?> · Tüm hakları saklıdır.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
