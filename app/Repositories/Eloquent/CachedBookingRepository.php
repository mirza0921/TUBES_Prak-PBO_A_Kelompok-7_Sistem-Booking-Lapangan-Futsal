<?php
namespace App\Repositories\Eloquent;
use App\Models\Booking;
use App\Repositories\Contracts\BookingRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
/** Cache decorator: writes invalidate the affected collection and detail keys. */
class CachedBookingRepository implements BookingRepositoryInterface {
    public function __construct(private readonly BookingRepositoryInterface $inner) {}
    public function find(int $id): ?Booking { return Cache::remember("booking:{$id}", 60, fn() => $this->inner->find($id)); }
    public function forUser(int $userId): Collection { return Cache::remember("bookings:user:{$userId}", 60, fn() => $this->inner->forUser($userId)); }
    public function all(): Collection { return Cache::remember('bookings:all', 60, fn() => $this->inner->all()); }
    public function hasOverlap(int $fieldId, string $date, string $start, string $end): bool { return $this->inner->hasOverlap($fieldId,$date,$start,$end); }
    public function create(array $data): Booking {
        $booking = $this->inner->create($data); $this->invalidate($booking); return $booking;
    }
    public function update(Booking $booking, array $data): Booking {
        $booking = $this->inner->update($booking,$data); $this->invalidate($booking); return $booking;
    }
    private function invalidate(Booking $booking): void {
        Cache::forget("booking:{$booking->id}"); Cache::forget("bookings:user:{$booking->user_id}"); Cache::forget('bookings:all');
    }
}
