<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    private function checkAdmin()
    {
        abort_unless(auth()->user()->role === 'admin', 403);
    }

    public function index()
    {
        $this->checkAdmin();
        $teachers = Teacher::latest()->get();

        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        $this->checkAdmin();
        return view('admin.teachers.create');
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'staff_number' => 'required|string|max:50|unique:teachers',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:teachers,email|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'qualification' => 'nullable|string|max:150',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
'parent_code'=>'PAR-'.str_pad((App\Models\User::max('id')??0)+1,3,'0',STR_PAD_LEFT),
            'name' => $data['first_name'].' '.$data['last_name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'teacher',
        ]);

        Teacher::create([
            ...collect($data)->except('password')->toArray(),
            'user_id' => $user->id,
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher registered successfully.');
    }

    public function edit(Teacher $teacher)
    {
        $this->checkAdmin();
        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'staff_number' => 'required|string|max:50|unique:teachers,staff_number,'.$teacher->id,
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:teachers,email,'.$teacher->id.'|unique:users,email,'.$teacher->user_id,
            'phone' => 'nullable|string|max:30',
            'qualification' => 'nullable|string|max:150',
        ]);

        $teacher->update($data);

        if ($teacher->user) {
            $teacher->user->update([
                'name' => $data['first_name'].' '.$data['last_name'],
                'email' => $data['email'],
            ]);
        }

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher updated successfully.');
    }

    public function destroy(Teacher $teacher)
    {
        $this->checkAdmin();

        $teacher->delete();

        if ($teacher->user) {
            $teacher->user->delete();
        }

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher deleted successfully.');
    }
}
