<?php

namespace App\Contracts;

interface HargaInterface
{
    public function hitungHarga(int $durasi): int;

    public function namaTarif(): string;
}