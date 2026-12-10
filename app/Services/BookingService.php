<?php
namespace App\Services;
use App\Models\Field;
use App\Models\Booking;
use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Repositories\Contracts\BookingRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class BookingService extends BaseService {
    public function __construct(private readonly BookingRepositoryInterface $bookings, private readonly AvailabilityService $availability) {}
    public function create(int $userId, array $data): Booking {
        return DB::transaction(function () use ($userId,$data) {
            $field = Field::lockForUpdate()->findOrFail($data['field_id']);
            $this->availability->assertAvailable($field,$data['booking_date'],$data['start_time'],$data['end_time']);
            $start = strtotime($data['booking_date'].' '.$data['start_time']);
            $end = strtotime($data['booking_date'].' '.$data['end_time']);
            $duration = (int)(($end-$start)/3600);
            return $this->bookings->create([
                ...$data, 'user_id'=>$userId, 'duration'=>$duration,
                'total_price'=>$duration * (float)$field->price_per_hour,
                'booking_code'=>'FB-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                'booking_status'=>BookingStatus::PENDING, 'payment_status'=>PaymentStatus::UNPAID
            ]);
        });
    }
    public function cancel(Booking $booking, int $userId): Booking {
        if ($booking->user_id !== $userId) abort(403,'Anda tidak berhak membatalkan booking ini.');
        if ($booking->payment_status === PaymentStatus::PAID) abort(409,'Booking yang sudah dibayar tidak dapat dibatalkan sepihak.');
        if (!$booking->booking_status->canBeCancelled()) abort(409,'Status booking tidak dapat dibatalkan.');
        return $this->bookings->update($booking,['booking_status'=>BookingStatus::CANCELLED]);
    }
}
