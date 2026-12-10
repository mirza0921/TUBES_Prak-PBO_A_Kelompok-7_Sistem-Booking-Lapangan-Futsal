<?php
namespace App\Repositories\Contracts;
use App\Models\Booking;
use Illuminate\Support\Collection;
interface BookingRepositoryInterface {
    public function find(int $id): ?Booking;
    public function forUser(int $userId): Collection;
    public function all(): Collection;
    public function hasOverlap(int $fieldId, string $date, string $start, string $end): bool;
    public function create(array $data): Booking;
    public function update(Booking $booking, array $data): Booking;
}
