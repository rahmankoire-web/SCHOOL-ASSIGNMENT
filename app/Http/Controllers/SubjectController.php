<?php
namespace App\Http\Controllers;
use App\Models\Subject;
use Illuminate\Http\Request;
class SubjectController extends Controller {
public function index(){
return view('admin.subjects.index',['subjects'=>Subject::latest()->get()]);
}
public function store(Request $r){
$r->validate(['name'=>'required']);
Subject::create($r->only(['name','code']));
return back()->with('success','Subject added.');
}
public function destroy($id){
Subject::findOrFail($id)->delete();
return back()->with('success','Subject deleted.');
}
}
