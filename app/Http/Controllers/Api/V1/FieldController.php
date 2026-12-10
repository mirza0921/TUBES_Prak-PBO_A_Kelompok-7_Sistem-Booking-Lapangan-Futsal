<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\Field;
use Illuminate\Http\Request;
class FieldController extends Controller {
    public function index(Request $r) {
        $q=Field::query();
        if($r->filled('field_type')) $q->where('field_type',$r->field_type);
        if($r->filled('status')) $q->where('status',$r->status);
        if($r->filled('min_price')) $q->where('price_per_hour','>=',$r->min_price);
        if($r->filled('max_price')) $q->where('price_per_hour','<=',$r->max_price);
        return response()->json(['success'=>true,'message'=>'Daftar lapangan.','data'=>$q->paginate(15)]);
    }
    public function show(Field $field) { return response()->json(['success'=>true,'message'=>'Detail lapangan.','data'=>$field]); }
    public function store(Request $r) { $d=$r->validate(['name'=>'required|string','field_code'=>'required|string|unique:fields','description'=>'nullable|string','field_type'=>'required|in:Vinyl,Rumput Sintetis,Interlock','capacity'=>'required|integer|min:1','price_per_hour'=>'required|numeric|min:1','opening_time'=>'required|date_format:H:i','closing_time'=>'required|date_format:H:i|after:opening_time','status'=>'required|in:AVAILABLE,MAINTENANCE,INACTIVE']); return response()->json(['success'=>true,'message'=>'Lapangan dibuat.','data'=>Field::create($d)],201); }
    public function update(Request $r, Field $field) { $d=$r->validate(['name'=>'sometimes|string','description'=>'nullable|string','field_type'=>'sometimes|in:Vinyl,Rumput Sintetis,Interlock','capacity'=>'sometimes|integer|min:1','price_per_hour'=>'sometimes|numeric|min:1','opening_time'=>'sometimes|date_format:H:i','closing_time'=>'sometimes|date_format:H:i','status'=>'sometimes|in:AVAILABLE,MAINTENANCE,INACTIVE']); $field->update($d); return response()->json(['success'=>true,'message'=>'Lapangan diperbarui.','data'=>$field->refresh()]); }
    public function destroy(Field $field) { if($field->bookings()->exists()) { $field->update(['status'=>'INACTIVE']); return response()->json(['success'=>true,'message'=>'Lapangan dinonaktifkan karena memiliki riwayat booking.','data'=>$field]); } $field->delete(); return response()->json(['success'=>true,'message'=>'Lapangan dihapus.','data'=>null]); }
    public function availability(Request $r) { $d=$r->validate(['date'=>'required|date','start_time'=>'required|date_format:H:i','end_time'=>'required|date_format:H:i|after:start_time']); $fields=Field::where('status','AVAILABLE')->get()->filter(function($f) use($d) { return !$f->bookings()->whereDate('booking_date',$d['date'])->whereIn('booking_status',['PENDING','CONFIRMED'])->where('start_time','<',$d['end_time'])->where('end_time','>',$d['start_time'])->exists(); })->values(); return response()->json(['success'=>true,'message'=>'Lapangan tersedia pada jadwal tersebut.','data'=>$fields]); }
}
