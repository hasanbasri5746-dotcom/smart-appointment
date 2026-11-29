<?php

declare(strict_types=1);

/**
 * PHP yerleşik sunucu için yönlendirici (router).
 * Kullanım: php -S 127.0.0.1:8000 -t public server.php
 */

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$base = realpath(__DIR__ . '/public');
$file = realpath(__DIR__ . '/public' . $uri);

if (
    $uri !== '/'
    && $base !== false
    && $file !== false
    && str_starts_with($file, $base . DIRECTORY_SEPARATOR)
    && is_file($file)
) {
    return false;
}

require __DIR__ . '/public/index.php';
