<?php

namespace Tests\Unit;

use App\Services\Tarif\TarifWeekday;
use App\Services\Tarif\TarifWeekend;
use PHPUnit\Framework\TestCase;

class TarifTest extends TestCase
{
    public function test_tarif_hari_kerja_menghitung_harga_normal(): void
    {
        $tarif = new TarifWeekday(100000);

        $this->assertSame(200000, $tarif->hitungHarga(2));
    }

    public function test_tarif_akhir_pekan_menambah_surcharge_20_persen(): void
    {
        $tarif = new TarifWeekend(100000);

        $this->assertSame(240000, $tarif->hitungHarga(2));
    }
}