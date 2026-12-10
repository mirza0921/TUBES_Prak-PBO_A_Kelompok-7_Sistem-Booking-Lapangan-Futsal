<?php

namespace App\Services\Tarif;

use App\Contracts\HargaInterface;

class TarifWeekend extends AbstractTarif implements HargaInterface
{
    // Surcharge akhir pekan 20%
    public function hitungHarga(int $durasi): int
    {
        return (int) round($this->hargaDasar($durasi) * 1.2);
    }

    public function namaTarif(): string
    {
        return 'Akhir pekan (+20%)';
    }
}