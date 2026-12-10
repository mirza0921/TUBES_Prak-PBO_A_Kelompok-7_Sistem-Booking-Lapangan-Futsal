<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Field;
use App\Enums\BookingStatus;
use Illuminate\Http\Request;
class AdminController extends Controller {
    public function bookings() { return response()->json(['success'=>true,'message'=>'Seluruh booking.','data'=>Booking::with(['user','field','payment'])->latest()->paginate(20)]); }
    public function updateBookingStatus(Request $r, Booking $booking) { $d=$r->validate(['booking_status'=>'required|in:PENDING,CONFIRMED,COMPLETED,CANCELLED']); if($d['booking_status']==='CONFIRMED' && $booking->payment_status->value!=='PAID') abort(409,'Booking hanya dapat dikonfirmasi setelah pembayaran disetujui.'); $booking->update($d); return response()->json(['success'=>true,'message'=>'Status booking diperbarui.','data'=>$booking->refresh()]); }
    public function dashboard() { return response()->json(['success'=>true,'message'=>'Statistik dashboard.','data'=>['total_users'=>User::count(),'total_fields'=>Field::count(),'total_bookings'=>Booking::count(),'waiting_payment'=>Booking::where('payment_status','WAITING_VERIFICATION')->count(),'successful_bookings'=>Booking::where('booking_status','CONFIRMED')->count(),'cancelled_bookings'=>Booking::where('booking_status','CANCELLED')->count(),'total_revenue'=>(float)Booking::where('payment_status','PAID')->sum('total_price')]]); }
    public function revenue() { return response()->json(['success'=>true,'message'=>'Laporan pendapatan bulanan.','data'=>Booking::selectRaw('YEAR(created_at) year, MONTH(created_at) month, SUM(total_price) revenue')->where('payment_status','PAID')->groupBy('year','month')->orderBy('year')->orderBy('month')->get()]); }
    public function bookingReport() { return response()->json(['success'=>true,'message'=>'Rekap booking per status.','data'=>Booking::selectRaw('booking_status, COUNT(*) total')->groupBy('booking_status')->get()]); }
    public function users() { return response()->json(['success'=>true,'message'=>'Daftar pengguna.','data'=>User::select('id','name','email','phone','role','created_at')->latest()->paginate(20)]); }
}
