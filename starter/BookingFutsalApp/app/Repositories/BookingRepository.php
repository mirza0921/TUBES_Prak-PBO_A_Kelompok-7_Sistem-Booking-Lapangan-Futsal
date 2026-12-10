<?php

namespace App\Repositories;

use App\Contracts\BookingRepositoryInterface;
use App\Enums\StatusBooking;
use App\Models\Booking;
use App\Models\Lapangan;
use Illuminate\Database\Eloquent\Collection;

class BookingRepository implements BookingRepositoryInterface
{
    public function semua(): Collection
    {
        return Booking::with(['pelanggan', 'lapangan'])->latest()->get();
    }

    public function cari(int $id): Booking
    {
        return Booking::with(['pelanggan', 'lapangan'])->findOrFail($id);
    }

    public function cariLapangan(int $id): Lapangan
    {
        return Lapangan::findOrFail($id);
    }

    public function adaBentrok(int $lapanganId, string $tanggal, int $jamMulai, int $durasi): bool
    {
        $jamSelesai = $jamMulai + $durasi;

        return Booking::where('lapangan_id', $lapanganId)
            ->whereDate('tanggal', $tanggal)
            ->where('status', '!=', StatusBooking::Dibatalkan->value)
            ->where('jam_mulai', '<', $jamSelesai)
            ->whereRaw('jam_mulai + durasi > ?', [$jamMulai])
            ->exists();
    }

    public function simpan(array $data): Booking
    {
        return Booking::create($data);
    }

    public function simpanStatus(Booking $booking, StatusBooking $status): Booking
    {
        $booking->update(['status' => $status]);

        return $booking;
    }
}