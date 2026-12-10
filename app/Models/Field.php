<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\FieldStatus;
class Field extends Model {
    use HasFactory;
    protected $fillable = ['name','field_code','description','field_type','capacity','price_per_hour','opening_time','closing_time','status'];
    protected function casts(): array { return ['status'=>FieldStatus::class,'price_per_hour'=>'decimal:2']; }
    public function bookings() { return $this->hasMany(Booking::class); }
}
