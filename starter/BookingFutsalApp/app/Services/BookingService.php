<?php

namespace App\Services;

use App\Contracts\BookingRepositoryInterface;
use App\Enums\StatusBooking;
use App\Exceptions\BookingTidakBisaDibatalkanException;
use App\Exceptions\DurasiTidakValidException;
use App\Exceptions\JadwalBentrokException;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Collection;

class BookingService
{
    public const MAKSIMAL_DURASI = 3;

    public function __construct(private BookingRepositoryInterface $repository)
    {
    }

    public function semua(): Collection
    {
        return $this->repository->semua();
    }

    public function buat(array $data): Booking
    {
        $lapanganId = (int) $data['lapangan_id'];
        $jamMulai = (int) $data['jam_mulai'];
        $durasi = (int) $data['durasi'];

        if ($durasi < 1 || $durasi > self::MAKSIMAL_DURASI) {
            throw new DurasiTidakValidException($durasi, self::MAKSIMAL_DURASI);
        }

        if ($this->repository->adaBentrok($lapanganId, $data['tanggal'], $jamMulai, $durasi)) {
            throw new JadwalBentrokException($lapanganId, $data['tanggal'], $jamMulai);
        }

        $lapangan = $this->repository->cariLapangan($lapanganId);
        $rincian = new RincianBiaya($lapangan->harga_per_jam, $data['tanggal']);

        return $this->repository->simpan([
            'pelanggan_id' => (int) $data['pelanggan_id'],
            'lapangan_id' => $lapanganId,
            'tanggal' => $data['tanggal'],
            'jam_mulai' => $jamMulai,
            'durasi' => $durasi,
            'total_harga' => $rincian->total($durasi),
            'status' => StatusBooking::Menunggu,
        ]);
    }

    public function batal(int $id): Booking
    {
        $booking = $this->repository->cari($id);

        if (! $booking->status->bisaDibatalkan()) {
            throw new BookingTidakBisaDibatalkanException($booking->status);
        }

        return $this->repository->simpanStatus($booking, StatusBooking::Dibatalkan);
    }
}