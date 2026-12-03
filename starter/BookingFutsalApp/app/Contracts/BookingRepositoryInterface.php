<?php

namespace App\Contracts;

use App\Enums\StatusBooking;
use App\Models\Booking;
use App\Models\Lapangan;
use Illuminate\Database\Eloquent\Collection;

interface BookingRepositoryInterface
{
    public function semua(): Collection;

    public function cari(int $id): Booking;

    public function cariLapangan(int $id): Lapangan;

    public function adaBentrok(int $lapanganId, string $tanggal, int $jamMulai, int $durasi): bool;

    public function simpan(array $data): Booking;

    public function simpanStatus(Booking $booking, StatusBooking $status): Booking;
}