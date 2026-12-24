<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\StudentMark;
use App\Services\ReportGenerator;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $students = DB::table('students')->get();

        return view('reports.index', compact('students'));
    }

    public function show($student)
    {
        $student = DB::table('students')
            ->where('id', $student)
            ->first();

        if (!$student) {
            abort(404, 'Student not found.');
        }

        $term = request('term');
        $year = request('year');

        $marksQuery = StudentMark::with('subject')
            ->where('student_id', $student->id);

        if ($term) {
            $marksQuery->where('term', $term);
        }

        if ($year) {
            $marksQuery->where('academic_year', $year);
        }

        $marks = $marksQuery->get();

        $report = app(ReportGenerator::class)->generate(
            $marks->pluck('marks')->map(fn ($mark) => (float) $mark)->all()
        );

        return view('reports.show', compact(
            'student',
            'marks',
            'report',
            'term',
            'year'
        ));
    }
    public function download($student)
    {
        $student = DB::table('students')
            ->where('id', $student)
            ->first();

        if (!$student) {
            abort(404, 'Student not found.');
        }

        $term = request('term');
        $year = request('year');

        $marksQuery = StudentMark::with('subject')
            ->where('student_id', $student->id);

        if ($term) {
            $marksQuery->where('term', $term);
        }

        if ($year) {
            $marksQuery->where('academic_year', $year);
        }

        $marks = $marksQuery->get();

        $report = app(ReportGenerator::class)->generate(
            $marks->pluck('marks')->map(fn ($mark) => (float) $mark)->all()
        );

                $pdf = Pdf::loadView('reports.show', compact('student','marks','report','term','year'));
        return $pdf->download('Report_Card_' . $student->name . '.pdf');
    }

}
