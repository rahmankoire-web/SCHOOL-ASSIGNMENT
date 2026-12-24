<?php
namespace App\Http\Controllers; use App\Models\School; use Illuminate\Http\Request;
class SchoolController extends Controller {
 public function index(){ return view('admin.school.index',['school'=>School::firstOrCreate(['id'=>1])]); }
 public function update(Request $r){ School::firstOrCreate(['id'=>1])->update($r->only('name','address','phone','email','motto')); return back()->with('success','School profile saved'); }
}
