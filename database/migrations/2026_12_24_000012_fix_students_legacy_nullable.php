<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
public function up(){
DB::statement('ALTER TABLE students ALTER COLUMN name DROP NOT NULL');
DB::statement('ALTER TABLE students ALTER COLUMN email DROP NOT NULL');
}
public function down(){}
};
