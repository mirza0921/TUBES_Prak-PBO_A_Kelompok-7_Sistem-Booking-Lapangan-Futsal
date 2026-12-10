<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;
class BookingController extends Controller {
    public function __construct(private readonly BookingService $service) {}
    public function index(Request $r) { return response()->json(['success'=>true,'message'=>'Riwayat booking.','data'=>$r->user()->bookings()->with(['field','payment'])->latest()->paginate(15)]); }
    public function store(Request $r) { $d=$r->validate(['field_id'=>'required|exists:fields,id','booking_date'=>'required|date','start_time'=>'required|date_format:H:i','end_time'=>'required|date_format:H:i','notes'=>'nullable|string|max:500']); $b=$this->service->create($r->user()->id,$d); return response()->json(['success'=>true,'message'=>'Booking berhasil dibuat.','data'=>$b->load('field')],201); }
    public function show(Request $r, Booking $booking) { abort_unless($r->user()->role==='admin'||$booking->user_id===$r->user()->id,403); return response()->json(['success'=>true,'message'=>'Detail booking.','data'=>$booking->load(['field','payment'])]); }
    public function cancel(Request $r, Booking $booking) { $b=$this->service->cancel($booking,$r->user()->id); return response()->json(['success'=>true,'message'=>'Booking dibatalkan.','data'=>$b]); }
}
