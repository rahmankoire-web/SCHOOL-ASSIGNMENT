<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up(){
if(!Schema::hasColumn('students','admission_number')){
Schema::table('students',function(Blueprint $t){$t->string('admission_number')->nullable()->unique();});
}
if(!Schema::hasColumn('students','first_name')){
Schema::table('students',function(Blueprint $t){$t->string('first_name')->nullable();});
}
if(!Schema::hasColumn('students','last_name')){
Schema::table('students',function(Blueprint $t){$t->string('last_name')->nullable();});
}
}
public function down(){
Schema::table('students',function(Blueprint $t){$t->dropColumn(['admission_number']);});
}
};
