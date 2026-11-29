<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * İş kuralları ihlallerinde kullanılır (örneğin dolu saat, geçmiş tarih).
 */
final class ValidationException extends \RuntimeException
{
}
