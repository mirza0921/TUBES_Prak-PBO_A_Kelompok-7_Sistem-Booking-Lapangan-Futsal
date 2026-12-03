<?php

namespace Tests\Unit;

use App\Enums\StatusBooking;
use App\Exceptions\BookingTidakBisaDibatalkanException;
use App\Exceptions\DurasiTidakValidException;
use App\Exceptions\JadwalBentrokException;
use PHPUnit\Framework\TestCase;

class ExceptionTest extends TestCase
{
    public function test_durasi_tidak_valid_menyimpan_data(): void
    {
        $e = new DurasiTidakValidException(4, 3);

        $this->assertSame(4, $e->durasi);
        $this->assertSame(3, $e->maksimal);
        $this->assertStringContainsString('maksimal 3 jam', $e->getMessage());
    }

    public function test_jadwal_bentrok_menyimpan_data(): void
    {
        $e = new JadwalBentrokException(1, '2026-11-30', 19);

        $this->assertSame(1, $e->lapanganId);
        $this->assertSame('2026-11-30', $e->tanggal);
        $this->assertSame(19, $e->jamMulai);
    }

    public function test_booking_tidak_bisa_dibatalkan_menyimpan_status(): void
    {
        $e = new BookingTidakBisaDibatalkanException(StatusBooking::Selesai);

        $this->assertSame(StatusBooking::Selesai, $e->status);
    }
}