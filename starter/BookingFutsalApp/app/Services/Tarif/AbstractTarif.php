<?php

namespace App\Services\Tarif;

abstract class AbstractTarif
{
    public function __construct(protected int $hargaPerJam)
    {
    }

    protected function hargaDasar(int $durasi): int
    {
        return $this->hargaPerJam * $durasi;
    }
}