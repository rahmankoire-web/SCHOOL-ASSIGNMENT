<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(){ Schema::create('schools', function(Blueprint $t){ $t->id(); $t->string('name')->default('My School'); $t->string('address')->nullable(); $t->string('phone')->nullable(); $t->string('email')->nullable(); $t->string('motto')->nullable(); $t->timestamps(); }); \App\Models\School::create(['name'=>'My School']); }
 public function down(){ Schema::dropIfExists('schools'); }
};
