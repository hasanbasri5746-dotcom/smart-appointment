<?php

declare(strict_types=1);

namespace App\Helpers;

/**
 * HTTP yanıt yardımcıları.
 */
final class Response
{
    public static function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function redirect(string $path): never
    {
        redirect($path);
    }

    public static function abort(int $code = 404, string $message = ''): never
    {
        http_response_code($code);
        $title = $code === 404 ? 'Sayfa bulunamadı' : 'Erişim reddedildi';
        if (empty($message)) {
            $message = $code === 404
                ? 'Aradığınız sayfa mevcut değil veya taşınmış olabilir.'
                : 'Bu sayfaya erişim yetkiniz bulunmuyor.';
        }
        View::render('errors/error', ['code' => $code, 'title' => $title, 'message' => $message], 'auth');
        exit;
    }

    public static function csv(string $filename, array $rows): never
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-store, no-cache');

        $handle = fopen('php://output', 'w');
        fwrite($handle, "\xEF\xBB\xBF"); // Excel Türkçe karakter desteği
        foreach ($rows as $row) {
            fputcsv($handle, $row, ';', '"');
        }
        fclose($handle);
        exit;
    }
}
