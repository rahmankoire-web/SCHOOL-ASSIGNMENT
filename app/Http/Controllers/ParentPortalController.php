<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;

class ParentPortalController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        abort_unless($user && $user->role === 'parent', 403);

        $students = Student::whereHas('parents', function ($query) use ($user) {
            $query->where('users.id', $user->id);
        })->get();

        return view('parent.dashboard', compact('students'));
    }
}
