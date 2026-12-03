<?php

namespace Tests\Unit;

use App\Contracts\BookingRepositoryInterface;
use App\Enums\StatusBooking;
use App\Exceptions\DurasiTidakValidException;
use App\Exceptions\JadwalBentrokException;
use App\Models\Booking;
use App\Models\Lapangan;
use App\Services\BookingService;
use PHPUnit\Framework\TestCase;

class BookingServiceTest extends TestCase
{
    private function dataBooking(int $durasi = 2): array
    {
        return [
            'pelanggan_id' => 1,
            'lapangan_id' => 1,
            'tanggal' => '2026-11-28', // Sabtu (akhir pekan)
            'jam_mulai' => 10,
            'durasi' => $durasi,
        ];
    }

    public function test_durasi_lebih_dari_batas_ditolak(): void
    {
        $repo = $this->createMock(BookingRepositoryInterface::class);
        $service = new BookingService($repo);

        $this->expectException(DurasiTidakValidException::class);

        $service->buat($this->dataBooking(4));
    }

    public function test_jadwal_yang_sudah_terisi_ditolak(): void
    {
        $repo = $this->createMock(BookingRepositoryInterface::class);
        $repo->method('adaBentrok')->willReturn(true);
        $service = new BookingService($repo);

        $this->expectException(JadwalBentrokException::class);

        $service->buat($this->dataBooking());
    }

    public function test_booking_akhir_pekan_menghitung_total_dengan_surcharge(): void
    {
        $repo = $this->createMock(BookingRepositoryInterface::class);
        $repo->method('adaBentrok')->willReturn(false);
        $repo->method('cariLapangan')->willReturn(new Lapangan(['harga_per_jam' => 100000]));
        $repo->expects($this->once())
            ->method('simpan')
            ->with($this->callback(
                fn (array $d) => $d['total_harga'] === 240000
                    && $d['status'] === StatusBooking::Menunggu
            ))
            ->willReturn(new Booking());

        $service = new BookingService($repo);
        $service->buat($this->dataBooking(2));
    }
}