<?php
namespace App\Services;
use App\Models\Booking;
use App\Models\Payment;
use App\Enums\PaymentStatus;
use App\Enums\BookingStatus;
use App\Exceptions\PaymentException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class PaymentService extends BaseService {
    public function submit(Booking $booking, array $data): Payment {
        return DB::transaction(function () use ($booking,$data) {
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);
            if ($booking->booking_status === BookingStatus::CANCELLED) abort(409,'Booking dibatalkan tidak dapat dibayar.');
            if (Payment::where('booking_id',$booking->id)->whereIn('payment_status',['WAITING_VERIFICATION','PAID'])->exists()) abort(409,'Pembayaran sudah dikirim.');
            $amount = (float)$data['amount'];
            if ($amount <= 0 || $amount > (float)$booking->total_price) throw new PaymentException($booking->id,(float)$booking->total_price,$amount);
            $payment = Payment::create(['booking_id'=>$booking->id,'payment_code'=>'PAY-'.strtoupper(Str::random(10)),'payment_method'=>$data['payment_method'],'amount'=>$amount,'payment_status'=>PaymentStatus::WAITING_VERIFICATION]);
            $booking->update(['payment_status'=>PaymentStatus::WAITING_VERIFICATION]);
            return $payment;
        });
    }
    public function verify(Payment $payment): Payment {
        return DB::transaction(function () use ($payment) {
            $payment = Payment::lockForUpdate()->findOrFail($payment->id);
            if (!$payment->payment_status->canBeVerified()) abort(409,'Pembayaran tidak dapat diverifikasi.');
            if ((float)$payment->amount !== (float)$payment->booking->total_price) throw new PaymentException($payment->booking_id,(float)$payment->booking->total_price,(float)$payment->amount);
            $payment->update(['payment_status'=>PaymentStatus::PAID,'paid_at'=>now()]);
            $payment->booking->update(['payment_status'=>PaymentStatus::PAID,'booking_status'=>BookingStatus::CONFIRMED]);
            return $payment->refresh();
        });
    }
    public function reject(Payment $payment): Payment {
        return DB::transaction(function () use ($payment) {
            $payment->update(['payment_status'=>PaymentStatus::REJECTED]);
            $payment->booking->update(['payment_status'=>PaymentStatus::REJECTED]);
            return $payment->refresh();
        });
    }
}
