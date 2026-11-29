<?php

declare(strict_types=1);

/**
 * Genel yardımcı fonksiyonlar.
 * Tüm çıktılar e() ile filtrelenmelidir (XSS koruması).
 */

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $path = ltrim($path, '/');
    if (str_starts_with($path, 'uploads/')) {
        return ASSET_BASE_URL . '/' . $path;
    }
    return ASSET_BASE_URL . '/assets/' . $path;
}

function redirect(string $path): never
{
    header('Location: ' . (str_starts_with($path, 'http') ? $path : url($path)));
    exit;
}

function back(): never
{
    $referer = $_SERVER['HTTP_REFERER'] ?? url('/');
    header('Location: ' . $referer);
    exit;
}

function app(): App\Core\App
{
    return App\Core\App::instance();
}

function session(): App\Helpers\Session
{
    return app()->session();
}

function auth(): App\Helpers\Auth
{
    return app()->auth();
}

function db(): PDO
{
    return App\Helpers\Database::connection();
}

function csrf_token(): string
{
    return App\Helpers\Csrf::token();
}

function csrf_field(): string
{
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . e(csrf_token()) . '">';
}

function old(string $key, mixed $default = ''): mixed
{
    return session()->old($key, $default);
}

function flash(string $key, mixed $value = null): mixed
{
    if (func_num_args() === 1) {
        return session()->getFlash($key);
    }
    session()->flash($key, $value);
    return null;
}

function setting(string $key, ?string $default = null): ?string
{
    static $cache = [];

    if (!array_key_exists($key, $cache)) {
        try {
            $stmt = db()->prepare('SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1');
            $stmt->execute(['key' => $key]);
            $value = $stmt->fetchColumn();
            $cache[$key] = $value === false ? $default : (string) $value;
        } catch (Throwable) {
            $cache[$key] = $default;
        }
    }

    return $cache[$key];
}

function format_date(?string $value, string $format = 'd.m.Y'): string
{
    if (empty($value) || $value === '0000-00-00') {
        return '-';
    }
    try {
        return (new DateTimeImmutable($value))->format($format);
    } catch (Throwable) {
        return (string) $value;
    }
}

function format_time(?string $value): string
{
    if (empty($value)) {
        return '-';
    }
    return substr($value, 0, 5);
}

function format_datetime(?string $value): string
{
    return format_date($value, 'd.m.Y H:i');
}

function format_price(mixed $value): string
{
    return number_format((float) $value, 2, ',', '.') . ' ₺';
}

function day_name(int $day): string
{
    return ['', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi', 'Pazar'][$day] ?? '-';
}

function status_label(string $status): string
{
    return match ($status) {
        'pending' => 'Onay Bekliyor',
        'confirmed' => 'Onaylandı',
        'cancelled' => 'İptal Edildi',
        'completed' => 'Tamamlandı',
        'rejected' => 'Reddedildi',
        'no_show' => 'Gelmedi',
        default => ucfirst($status),
    };
}

function status_badge(string $status): string
{
    return '<span class="badge-status badge-' . e($status) . '">' . e(status_label($status)) . '</span>';
}

function str_limit(?string $text, int $limit = 90): string
{
    $text = trim((string) $text);
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    return mb_substr($text, 0, $limit - 1) . '…';
}

function generate_appointment_code(PDO $pdo): string
{
    $prefix = 'RND-' . date('Y') . '-';
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM appointments WHERE appointment_code LIKE :prefix');
    $stmt->execute(['prefix' => $prefix . '%']);
    $next = (int) $stmt->fetchColumn() + 1;

    do {
        $code = $prefix . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
        $check = $pdo->prepare('SELECT 1 FROM appointments WHERE appointment_code = :code LIMIT 1');
        $check->execute(['code' => $code]);
        $exists = (bool) $check->fetchColumn();
        $next++;
    } while ($exists);

    return $code;
}

function write_log(string $channel, string $message): void
{
    $dir = STORAGE_PATH . '/logs';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $line = '[' . date('Y-m-d H:i:s') . '] ' . trim($message) . PHP_EOL;
    @file_put_contents($dir . '/' . $channel . '-' . date('Y-m-d') . '.log', $line, FILE_APPEND | LOCK_EX);
}

function old_input(array $keys, array $source): array
{
    $data = [];
    foreach ($keys as $key) {
        $data[$key] = $source[$key] ?? '';
    }
    return $data;
}

function is_post(): bool
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function wants_json(): bool
{
    $accept = strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? ''));
    $requestedWith = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''));

    return str_contains($accept, 'application/json')
        || str_contains($accept, 'text/json')
        || $requestedWith === 'xmlhttprequest';
}

function request_path(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if (BASE_URL !== '' && str_starts_with($uri, BASE_URL)) {
        $uri = substr($uri, strlen(BASE_URL));
    }
    return '/' . trim($uri, '/');
}

function is_api_request(): bool
{
    return wants_json() || str_starts_with(request_path(), '/api/');
}

function is_csv_request(): bool
{
    return request_path() === '/admin/randevular/disport';
}

function params(): array
{
    return $_POST;
}

function active_nav(string $path): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    return str_contains($uri, $path) ? ' active' : '';
}
