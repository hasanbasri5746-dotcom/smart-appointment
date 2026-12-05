<?php

declare(strict_types=1);

/**
 * Uygulama yapılandırması ve yükleyici.
 */

if (!function_exists('env')) {
    /**
     * .env dosyasından (veya ortamdan) değer okur.
     */
    function env(string $key, mixed $default = null): mixed
    {
        static $vars = null;

        if ($vars === null) {
            $vars = [];
            $file = dirname(__DIR__) . '/.env';

            if (is_file($file)) {
                foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
                    $line = trim($line);
                    if ($line === '' || str_starts_with($line, '#')) {
                        continue;
                    }
                    $parts = explode('=', $line, 2);
                    $name = trim($parts[0]);
                    $value = trim($parts[1] ?? '');
                    $value = trim($value, "\"'");
                    $vars[$name] = $value;
                }
            }
        }

        $value = $vars[$key] ?? $_ENV[$key] ?? $_SERVER[$key] ?? $default;

        if (is_string($value)) {
            return match (strtolower($value)) {
                'true', '(true)' => true,
                'false', '(false)' => false,
                'null', '(null)' => null,
                default => $value,
            };
        }

        return $value;
    }
}

define('APP_ROOT', dirname(__DIR__));
// Belge kökü: yerelde public/, paylaşımlı hostingte tüm dosyalar htdocs içinde olduğundan APP_ROOT.
define('PUBLIC_PATH', is_dir(APP_ROOT . '/public') ? APP_ROOT . '/public' : APP_ROOT);
define('STORAGE_PATH', APP_ROOT . '/storage');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');
define('APP_NAME', (string) env('APP_NAME', 'Akıllı Randevu'));
define('APP_ENV', (string) env('APP_ENV', 'production'));
define('APP_DEBUG', (bool) env('APP_DEBUG', false));
define('TIMEZONE', (string) env('TIMEZONE', 'Europe/Istanbul'));
define('SESSION_NAME', (string) env('SESSION_NAME', 'sarsession'));
define('CSRF_TOKEN_NAME', (string) env('CSRF_TOKEN_NAME', '_csrf'));
define('LOGIN_MAX_ATTEMPTS', (int) env('LOGIN_MAX_ATTEMPTS', 5));
define('LOGIN_LOCK_MINUTES', (int) env('LOGIN_LOCK_MINUTES', 15));
define('UPLOAD_MAX_SIZE', (int) env('UPLOAD_MAX_SIZE', 2097152));

date_default_timezone_set(TIMEZONE);

/*
 * SCRIPT_NAME ve REQUEST_URI üzerinden taban URL hesaplanır.
 * - Belge kökü public/ ise: /index.php -> taban ''
 * - Alt dizinde public/ docroot: /app/public/index.php -> taban '/app/public'
 * - Proje kökü docroot (root .htaccess): /app/public/index.php çağrılır ama
 *   ziyaretçi /app/login adresindedir -> taban '/app', varlıklar '/app/public'
 */
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
// Windows PHP, dirname('/index.php') değerini '\' döndürür; her zaman '/' kullan.
$scriptDir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($scriptDir === '.' || $scriptDir === '/' || $scriptDir === '') {
    $scriptDir = '';
}

$requestPath = str_replace('\\', '/', parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$baseUrl = $scriptDir;

if ($baseUrl !== '' && str_ends_with($baseUrl, '/public') && !str_starts_with($requestPath . '/', $baseUrl . '/')) {
    $baseUrl = substr($baseUrl, 0, -strlen('/public'));
}

define('BASE_URL', $baseUrl);
define('ASSET_BASE_URL', $scriptDir);

/**
 * Basit PSR-4 benzeri otomatik yükleyici (App\ -> app/).
 */
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = APP_ROOT . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

require_once APP_ROOT . '/app/Helpers/functions.php';

return [
    'name' => APP_NAME,
    'env' => APP_ENV,
    'debug' => APP_DEBUG,
    'base_url' => BASE_URL,
    'timezone' => TIMEZONE,
];
