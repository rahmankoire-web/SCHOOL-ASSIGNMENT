<?php
namespace App\Http\Controllers;
use App\Models\Examination;
use Illuminate\Http\Request;
class ExaminationController extends Controller {
    public function index() {
        return view('admin.examinations.index', ['examinations' => Examination::latest()->get()]);
    }
    public function store(Request $request) {
        $request->validate(['name' => 'required|string|max:255']);
        Examination::create($request->only(['name','term','year','exam_date','description']));
        return back()->with('success', 'Examination added successfully.');
    }
    public function destroy(Examination $examination) {
        $examination->delete();
        return back()->with('success', 'Examination deleted.');
    }
}
