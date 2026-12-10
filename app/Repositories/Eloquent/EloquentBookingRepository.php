<?php
namespace App\Repositories\Eloquent;
use App\Models\Booking;
use App\Repositories\Contracts\BookingRepositoryInterface;
use Illuminate\Support\Collection;
class EloquentBookingRepository implements BookingRepositoryInterface {
    public function find(int $id): ?Booking { return Booking::with(['field','payment'])->find($id); }
    public function forUser(int $userId): Collection { return Booking::with(['field','payment'])->where('user_id',$userId)->latest()->get(); }
    public function all(): Collection { return Booking::with(['user','field','payment'])->latest()->get(); }
    public function hasOverlap(int $fieldId, string $date, string $start, string $end): bool {
        return Booking::where('field_id',$fieldId)->whereDate('booking_date',$date)
            ->whereIn('booking_status',['PENDING','CONFIRMED'])
            ->where('start_time','<',$end)->where('end_time','>',$start)->exists();
    }
    public function create(array $data): Booking { return Booking::create($data); }
    public function update(Booking $booking, array $data): Booking { $booking->update($data); return $booking->refresh(); }
}
