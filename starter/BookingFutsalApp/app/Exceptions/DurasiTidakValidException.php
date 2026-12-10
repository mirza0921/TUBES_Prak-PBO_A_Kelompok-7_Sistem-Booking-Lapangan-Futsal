<?php

namespace App\Exceptions;

use RuntimeException;

class DurasiTidakValidException extends RuntimeException
{
    public function __construct(
        public readonly int $durasi,
        public readonly int $maksimal,
    ) {
        parent::__construct("Durasi {$durasi} jam tidak valid, maksimal {$maksimal} jam.");
    }
}