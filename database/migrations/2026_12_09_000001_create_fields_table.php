<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('fields',function(Blueprint $t){$t->id();$t->string('name');$t->string('field_code')->unique();$t->text('description')->nullable();$t->enum('field_type',['Vinyl','Rumput Sintetis','Interlock']);$t->unsignedInteger('capacity');$t->decimal('price_per_hour',12,2);$t->time('opening_time');$t->time('closing_time');$t->string('status')->default('AVAILABLE');$t->timestamps();}); }
 public function down(): void { Schema::dropIfExists('fields'); }
};
