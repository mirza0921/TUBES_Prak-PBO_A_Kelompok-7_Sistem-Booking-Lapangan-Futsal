<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Enums\PaymentStatus;
class Payment extends Model {
    protected $fillable = ['booking_id','payment_code','payment_method','amount','payment_status','paid_at'];
    protected function casts(): array { return ['amount'=>'decimal:2','payment_status'=>PaymentStatus::class,'paid_at'=>'datetime']; }
    public function booking() { return $this->belongsTo(Booking::class); }
}
