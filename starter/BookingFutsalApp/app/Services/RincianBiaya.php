<?php

namespace App\Services;

use App\Contracts\HargaInterface;
use App\Services\Tarif\TarifWeekday;
use App\Services\Tarif\TarifWeekend;
use Carbon\Carbon;

// RincianBiaya memiliki (composition) objek tarif yang dibuat dan dikelolanya sendiri
class RincianBiaya
{
    private HargaInterface $tarif;

    public function __construct(int $hargaPerJam, string $tanggal)
    {
        $this->tarif = Carbon::parse($tanggal)->isWeekend()
            ? new TarifWeekend($hargaPerJam)
            : new TarifWeekday($hargaPerJam);
    }

    public function total(int $durasi): int
    {
        return $this->tarif->hitungHarga($durasi);
    }

    public function namaTarif(): string
    {
        return $this->tarif->namaTarif();
    }
}