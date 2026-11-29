<?php

declare(strict_types=1);

/**
 * Ön denetleyici (front controller).
 * Tüm HTTP istekleri bu dosyaya yönlendirilir.
 */
require dirname(__DIR__) . '/config/app.php';

ini_set('display_errors', APP_DEBUG ? '1' : '0');
error_reporting(E_ALL);

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');

App\Core\App::instance()->run();
