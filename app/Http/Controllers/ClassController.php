<?php
namespace App\Http\Controllers;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
class ClassController extends Controller {
public function index(){
return view('admin.classes.index',['classes'=>SchoolClass::latest()->get()]);
}
public function store(Request $r){
$r->validate(['name'=>'required']);
SchoolClass::create($r->only(['name','level']));
return back()->with('success','Class added.');
}
public function destroy($id){
SchoolClass::findOrFail($id)->delete();
return back()->with('success','Class deleted.');
}
}
