<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('bookings',function(Blueprint $t){$t->id();$t->string('booking_code')->unique();$t->foreignId('user_id')->constrained()->restrictOnDelete();$t->foreignId('field_id')->constrained()->restrictOnDelete();$t->date('booking_date');$t->time('start_time');$t->time('end_time');$t->unsignedInteger('duration');$t->decimal('total_price',12,2);$t->string('booking_status')->default('PENDING');$t->string('payment_status')->default('UNPAID');$t->text('notes')->nullable();$t->timestamps();$t->index(['field_id','booking_date','booking_status']);}); }
 public function down(): void { Schema::dropIfExists('bookings'); }
};
