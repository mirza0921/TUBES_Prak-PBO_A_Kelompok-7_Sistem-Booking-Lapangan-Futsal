<?php

namespace App\Services\Tarif;

use App\Contracts\HargaInterface;

class TarifWeekday extends AbstractTarif implements HargaInterface
{
    public function hitungHarga(int $durasi): int
    {
        return $this->hargaDasar($durasi);
    }

    public function namaTarif(): string
    {
        return 'Hari kerja';
    }
}