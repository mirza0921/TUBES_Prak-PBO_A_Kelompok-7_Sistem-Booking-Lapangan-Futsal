<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('payments',function(Blueprint $t){$t->id();$t->foreignId('booking_id')->unique()->constrained()->cascadeOnDelete();$t->string('payment_code')->unique();$t->enum('payment_method',['Cash','Transfer','E-Wallet']);$t->decimal('amount',12,2);$t->string('payment_status')->default('WAITING_VERIFICATION');$t->timestamp('paid_at')->nullable();$t->timestamps();}); }
 public function down(): void { Schema::dropIfExists('payments'); }
};
