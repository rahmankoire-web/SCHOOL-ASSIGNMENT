<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up(){
Schema::table('students', function(Blueprint $t){
if(!Schema::hasColumn('students','parent_id')) $t->unsignedBigInteger('parent_id')->nullable();
if(!Schema::hasColumn('students','first_name')) $t->string('first_name')->nullable();
if(!Schema::hasColumn('students','last_name')) $t->string('last_name')->nullable();
if(!Schema::hasColumn('students','gender')) $t->string('gender')->nullable();
if(!Schema::hasColumn('students','date_of_birth')) $t->date('date_of_birth')->nullable();
if(!Schema::hasColumn('students','class_id')) $t->unsignedBigInteger('class_id')->nullable();
});
}
public function down(){}
};
