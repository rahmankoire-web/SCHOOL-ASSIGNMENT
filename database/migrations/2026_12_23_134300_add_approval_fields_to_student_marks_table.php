<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_marks', function (Blueprint $table) {
            $table->string('approval_status')->default('pending');
            $table->timestamp('teacher_submitted_at')->nullable();
            $table->timestamp('academic_approved_at')->nullable();
            $table->timestamp('headteacher_approved_at')->nullable();
            $table->unsignedBigInteger('academic_approved_by')->nullable();
            $table->unsignedBigInteger('headteacher_approved_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('student_marks', function (Blueprint $table) {
            $table->dropColumn([
                'approval_status',
                'teacher_submitted_at',
                'academic_approved_at',
                'headteacher_approved_at',
                'academic_approved_by',
                'headteacher_approved_by',
            ]);
        });
    }
};
