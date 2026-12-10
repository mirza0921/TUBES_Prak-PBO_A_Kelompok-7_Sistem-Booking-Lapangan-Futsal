<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
class PaymentController extends Controller {
    public function __construct(private readonly PaymentService $service) {}
    public function submit(Request $r, Booking $booking) { abort_unless($booking->user_id===$r->user()->id,403); $d=$r->validate(['payment_method'=>'required|in:Cash,Transfer,E-Wallet','amount'=>'required|numeric|min:1']); $p=$this->service->submit($booking,$d); return response()->json(['success'=>true,'message'=>'Konfirmasi pembayaran dikirim.','data'=>$p],201); }
    public function show(Request $r, Payment $payment) { abort_unless($r->user()->role==='admin'||$payment->booking->user_id===$r->user()->id,403); return response()->json(['success'=>true,'message'=>'Detail pembayaran.','data'=>$payment->load('booking')]); }
    public function adminIndex() { return response()->json(['success'=>true,'message'=>'Daftar pembayaran.','data'=>Payment::with('booking.user')->latest()->paginate(15)]); }
    public function verify(Payment $payment) { return response()->json(['success'=>true,'message'=>'Pembayaran diverifikasi.','data'=>$this->service->verify($payment)]); }
    public function reject(Payment $payment) { return response()->json(['success'=>true,'message'=>'Pembayaran ditolak.','data'=>$this->service->reject($payment)]); }
}
