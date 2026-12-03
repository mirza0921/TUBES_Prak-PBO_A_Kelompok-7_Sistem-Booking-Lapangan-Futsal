<?php

namespace App\Exceptions;

use RuntimeException;

class JadwalBentrokException extends RuntimeException
{
    public function __construct(
        public readonly int $lapanganId,
        public readonly string $tanggal,
        public readonly int $jamMulai,
    ) {
        parent::__construct("Lapangan {$lapanganId} sudah dibooking pada {$tanggal} jam {$jamMulai}:00.");
    }
}