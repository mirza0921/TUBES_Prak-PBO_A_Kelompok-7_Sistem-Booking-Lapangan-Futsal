<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User; use App\Models\Field; use App\Models\Booking; use App\Models\Payment;
use App\Enums\BookingStatus; use App\Enums\PaymentStatus; use App\Enums\FieldStatus;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  User::create(['name'=>'Administrator','email'=>'admin@futsalbook.test','password'=>Hash::make('Admin12345!'),'role'=>'admin']);
  for($i=1;$i<=5;$i++) User::create(['name'=>"Customer {$i}",'email'=>"customer{$i}@futsalbook.test",'password'=>Hash::make('Customer123!'),'role'=>'customer']);
  $types=['Vinyl','Rumput Sintetis','Interlock','Vinyl','Interlock'];
  for($i=1;$i<=5;$i++) Field::create(['name'=>"Lapangan {$i}",'field_code'=>"FLD-00{$i}",'description'=>"Lapangan futsal nomor {$i}",'field_type'=>$types[$i-1],'capacity'=>10,'price_per_hour'=>150000+($i*10000),'opening_time'=>'08:00','closing_time'=>'23:00','status'=>FieldStatus::AVAILABLE]);
  $customers=User::where('role','customer')->get(); $fields=Field::all();
  for($i=0;$i<10;$i++) {
   $date=now()->addDays($i+1)->toDateString(); $start=sprintf('%02d:00',8+($i%8)); $end=sprintf('%02d:00',9+($i%8));
   $status=$i<3?BookingStatus::PENDING:($i<8?BookingStatus::CONFIRMED:BookingStatus::CANCELLED);
   $pay=$i<3?PaymentStatus::UNPAID:($i<8?PaymentStatus::PAID:PaymentStatus::REJECTED);
   $b=Booking::create(['booking_code'=>'FB-SEED-'.str_pad((string)($i+1),4,'0',STR_PAD_LEFT),'user_id'=>$customers[$i%5]->id,'field_id'=>$fields[$i%5]->id,'booking_date'=>$date,'start_time'=>$start,'end_time'=>$end,'duration'=>1,'total_price'=>$fields[$i%5]->price_per_hour,'booking_status'=>$status,'payment_status'=>$pay]);
   if($i>=3) Payment::create(['booking_id'=>$b->id,'payment_code'=>'PAY-SEED-'.str_pad((string)($i+1),4,'0',STR_PAD_LEFT),'payment_method'=>['Cash','Transfer','E-Wallet'][$i%3],'amount'=>$b->total_price,'payment_status'=>$pay,'paid_at'=>$pay===PaymentStatus::PAID?now():null]);
  }
 }
}
