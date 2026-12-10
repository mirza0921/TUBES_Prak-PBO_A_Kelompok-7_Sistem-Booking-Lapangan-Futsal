<?php
namespace App\Services;
use App\Models\Field;
use App\Repositories\Contracts\BookingRepositoryInterface;
use App\Exceptions\BookingConflictException;
use App\Exceptions\InvalidBookingException;
use Illuminate\Support\Carbon;
class AvailabilityService {
    public function __construct(private readonly BookingRepositoryInterface $bookings) {}
    public function assertAvailable(Field $field, string $date, string $start, string $end): void {
        if (!$field->status->canBeBooked()) throw new InvalidBookingException('Lapangan tidak tersedia untuk dipesan.');
        if (Carbon::parse($date)->startOfDay()->lt(now()->startOfDay())) throw new InvalidBookingException('Tanggal booking sudah berlalu.');
        if ($start >= $end) throw new InvalidBookingException('Jam mulai harus lebih awal daripada jam selesai.');
        $duration = Carbon::parse($date.' '.$start)->diffInMinutes(Carbon::parse($date.' '.$end));
        if ($duration < 60 || $duration % 60 !== 0) throw new InvalidBookingException('Durasi minimal 1 jam dan harus dalam kelipatan 1 jam.');
        if ($start < $field->opening_time || $end > $field->closing_time) throw new InvalidBookingException('Jadwal melewati jam operasional lapangan.');
        if ($this->bookings->hasOverlap($field->id,$date,$start,$end)) throw new BookingConflictException($field->id,$date,$start,$end);
    }
}
