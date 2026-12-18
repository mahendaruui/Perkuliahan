<?php

declare(strict_types=1);

namespace App\Infrastructure\Exception;

use RuntimeException;

/**
 * Simulasi error infrastruktur tingkat rendah (jaringan / gateway / database)
 * yang tidak boleh diekspos mentah ke pengguna akhir.
 */
final class KoneksiGatewayException extends RuntimeException
{
}
