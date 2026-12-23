<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateStudentsTable extends Migration {
 public function up(): void { Schema::create('students', function (Blueprint $table) { $table->id(); $table->string('name'); $table->string('email')->unique(); $table->string('phone')->nullable(); $table->foreignId('school_class_id')->nullable()->constrained('school_classes'); $table->timestamps(); }); }
 public function down(): void { Schema::dropIfExists('students'); }
}
