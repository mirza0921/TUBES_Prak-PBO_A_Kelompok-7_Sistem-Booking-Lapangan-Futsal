<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
class Booking extends Model {
    use HasFactory;
    protected $fillable = ['booking_code','user_id','field_id','booking_date','start_time','end_time','duration','total_price','booking_status','payment_status','notes'];
    protected function casts(): array { return ['booking_date'=>'date','total_price'=>'decimal:2','booking_status'=>BookingStatus::class,'payment_status'=>PaymentStatus::class]; }
    public function user() { return $this->belongsTo(User::class); }
    public function field() { return $this->belongsTo(Field::class); }
    public function payment() { return $this->hasOne(Payment::class); }
}
