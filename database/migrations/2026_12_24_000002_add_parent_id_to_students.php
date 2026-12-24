<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up(){
if(!Schema::hasColumn('students','parent_id')){
Schema::table('students',function(Blueprint $t){$t->unsignedBigInteger('parent_id')->nullable();});
}
}
public function down(){
Schema::table('students',function(Blueprint $t){$t->dropColumn(['parent_id']);});
}
};
