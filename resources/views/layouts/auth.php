<!doctype html>
<html lang="tr" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
<body class="auth-body">
    <div class="auth-wrap">
        <a class="auth-brand" href="<?= e(url('/')) ?>">
            <span class="brand-icon"><i class="bi bi-calendar2-check-fill"></i></span>
            <span><?= e(setting('site_name', APP_NAME)) ?></span>
        </a>
        <?php \App\Helpers\View::partial('layouts.partials.flash'); ?>
        <?= $content ?>
        <p class="text-center text-secondary small mt-4 mb-0">© <?= date('Y') ?> <?= e(setting('site_name', APP_NAME)) ?></p>
    </div>
    <button type="button" class="btn btn-light rounded-circle theme-toggle auth-theme" id="themeToggle" aria-label="Temayı değiştir"><i class="bi bi-moon-stars-fill"></i></button>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
