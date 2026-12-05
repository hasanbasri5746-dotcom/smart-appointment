<?php

declare(strict_types=1);

/**
 * Ön denetleyici (front controller).
 * Tüm HTTP istekleri bu dosyaya yönlendirilir.
 */
/*
 * İki kurulumu da destekle:
 * - Yerel / VPS: public/ belge kökü, config bir üstte.
 * - Paylaşımlı hosting: tüm dosyalar belge kökü (htdocs) içinde, config aynı seviyede.
 */
$configFile = dirname(__DIR__) . '/config/app.php';
if (!is_file($configFile)) {
    $configFile = __DIR__ . '/config/app.php';
}
require $configFile;

ini_set('display_errors', APP_DEBUG ? '1' : '0');
error_reporting(E_ALL);

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');

App\Core\App::instance()->run();
