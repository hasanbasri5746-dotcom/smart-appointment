<?php

declare(strict_types=1);

namespace App\Helpers;

use RuntimeException;

/**
 * Güvenli görsel yükleme (MIME + gerçek görsel + uzantı + boyut kontrolü).
 */
final class Upload
{
    private const ALLOWED = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    public static function image(array $file, string $subDir = 'profiles', ?string $oldPath = null): ?string
    {
        if (!isset($file['error']) || ($file['error'] === UPLOAD_ERR_NO_FILE)) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Dosya yüklenemedi. Lütfen tekrar deneyin.');
        }
        if (($file['size'] ?? 0) > UPLOAD_MAX_SIZE) {
            throw new RuntimeException('Dosya boyutu en fazla ' . round(UPLOAD_MAX_SIZE / 1048576, 1) . ' MB olabilir.');
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Geçersiz dosya yükleme.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($file['tmp_name']);
        if (!isset(self::ALLOWED[$mime])) {
            throw new RuntimeException('Yalnızca JPG, PNG, WEBP veya GIF yükleyebilirsiniz.');
        }
        $info = @getimagesize($file['tmp_name']);
        if ($info === false) {
            throw new RuntimeException('Dosya geçerli bir görsel değil.');
        }

        $directory = UPLOAD_PATH . '/' . trim($subDir, '/');
        if (!is_dir($directory) && !@mkdir($directory, 0755, true)) {
            throw new RuntimeException('Yükleme dizini oluşturulamadı.');
        }

        $name = bin2hex(random_bytes(16)) . '.' . self::ALLOWED[$mime];
        $target = $directory . '/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            throw new RuntimeException('Dosya kaydedilemedi.');
        }

        @chmod($target, 0644);
        self::remove($oldPath);

        return 'uploads/' . trim($subDir, '/') . '/' . $name;
    }

    public static function remove(?string $path): void
    {
        if (!$path || str_contains($path, '..')) {
            return;
        }
        $full = PUBLIC_PATH . '/' . ltrim($path, '/');
        if (is_file($full)) {
            @unlink($full);
        }
    }
}
