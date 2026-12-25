<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    private function checkAdmin()
    {
        abort_unless(auth()->user()->role === 'admin', 403);
    }

    public function index()
    {
        $this->checkAdmin();

        foreach (['S1','S2','S3','S4','S5','S6'] as $name) {
            SchoolClass::firstOrCreate([
            'name' => $name]);
        }

        $students = Student::with('schoolClass')->latest()->get();
    if(auth()->user() && (auth()->user()->role ?? '') == 'teacher'){
        $students = $students->where('teacher_id', auth()->id());
    }

        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        $this->checkAdmin();
        $classes = SchoolClass::all();

        return view('admin.students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'teacher_id' => 'required|exists:users,id',
            'admission_number','parent_id' => 'required|string|max:50|unique:students',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'gender' => 'nullable|in:Male,Female',
            'date_of_birth' => 'nullable|date',
            'class_id' => 'required|exists:school_classes,id',
        ]);

        $data['name']=trim(($data['first_name']??'').' '.($data['last_name']??''));
$data['email']=strtolower(($data['first_name']??'student').'.'.($data['last_name']??'').'@school.local');
Student::create($data);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student registered successfully.');
    }

    public function edit(Student $student)
    {
        $this->checkAdmin();
        $classes = SchoolClass::all();

        return view('admin.students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'admission_number','parent_id' => 'required|string|max:50|unique:students,admission_number,' . $student->id,
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'gender' => 'nullable|in:Male,Female',
            'date_of_birth' => 'nullable|date',
            'class_id' => 'required|exists:school_classes,id',
        ]);

        $student->update($data);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student details updated.');
    }

    public function destroy(Student $student)
    {
        $this->checkAdmin();
        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
