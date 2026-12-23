<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentMark extends Model
{
    protected $fillable = [
        'student_id',
        'subject_id',
        'assessment_name',
        'marks',
        'term',
        'academic_year',
        'teacher_comment',
        'approval_status',
        'teacher_submitted_at',
        'academic_approved_at',
        'headteacher_approved_at',
        'academic_approved_by',
        'headteacher_approved_by',
    ];

    protected $casts = [
        'marks' => 'decimal:2',
        'academic_year' => 'integer',
        'teacher_submitted_at' => 'datetime',
        'academic_approved_at' => 'datetime',
        'headteacher_approved_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
