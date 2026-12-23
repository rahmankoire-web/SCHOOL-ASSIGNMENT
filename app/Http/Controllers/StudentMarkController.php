<?php

namespace App\Http\Controllers;

use App\Models\StudentMark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentMarkController extends Controller
{
    public function create()
    {
        $students = DB::table('students')->get();
        $subjects = DB::table('subjects')->get();

        return view('marks.create', compact('students', 'subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'assessment_name' => 'required|string|max:100',
            'marks' => 'required|numeric|min:0|max:100',
            'term' => 'required|in:Term 1,Term 2,Term 3',
            'academic_year' => 'required|integer|min:2000|max:2100',
            'teacher_comment' => 'nullable|string|max:1000',
        ]);

        StudentMark::create($validated);

        return redirect()
            ->route('marks.create')
            ->with('success', 'Examination marks saved successfully.');
    }
}
