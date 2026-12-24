<?php

namespace App\Http\Controllers;

use App\Models\StudentMark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReportApprovalController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;
        $marks = StudentMark::with(['student', 'subject'])
            ->when($role === 'teacher', fn($q) => $q->where('approval_status', 'pending'))
            ->when($role === 'academic', fn($q) => $q->where('approval_status', 'submitted'))
            ->when($role === 'headteacher', fn($q) => $q->where('approval_status', 'academic_approved'))
            ->latest()
            ->get();

        return view('approvals.index', compact('marks'));
    }

    public function submit(Request $request, StudentMark $mark)
    {
        abort_unless(
            $request->user()->role === 'teacher',
            403
        );

        $mark->update([
            'approval_status' => 'submitted',
            'teacher_submitted_at' => now(),
        ]);

        return back()->with('success', 'Marks submitted successfully.');
    }

    public function academicApprove(Request $request, StudentMark $mark)
    {
        abort_unless(
            $request->user()->role === 'academic_admin',
            403
        );

        abort_unless(
            $mark->approval_status === 'submitted',
            422,
            'Marks must first be submitted by a teacher.'
        );

        $mark->update([
            'approval_status' => 'academic_approved',
            'academic_approved_at' => now(),
            'academic_approved_by' => Auth::id(),
        ]);

        return back()->with('success', 'Academic approval completed.');
    }

    public function headteacherApprove(Request $request, StudentMark $mark)
    {
        abort_unless(
            $request->user()->role === 'headteacher',
            403
        );

        abort_unless(
            $mark->approval_status === 'academic_approved',
            422,
            'Academic administrator approval is required first.'
        );

        $mark->update([
            'approval_status' => 'approved',
            'headteacher_approved_at' => now(),
            'headteacher_approved_by' => Auth::id(),
        ]);

        return back()->with('success', 'Final approval completed.');
    }
}
