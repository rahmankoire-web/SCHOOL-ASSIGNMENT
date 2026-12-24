<?php



// --- ROLE BASED DASHBOARD FIX ---
Route::get('/dashboard', function () {
    $u = auth()->user();
    if (!$u) return redirect('/login');
    if ($u->role === 'admin') return redirect('/admin/students');
    if ($u->role === 'teacher') return redirect('/teacher/students');
    return redirect('/parent/dashboard');
})->middleware(['auth'])->name('dashboard');


use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
Route::middleware(['auth', 'role:admin,teacher,parent'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('students', \App\Http\Controllers\StudentController::class)
        ->except(['show']);
});

Route::middleware(['auth', 'role:admin,teacher,parent'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('teachers', \App\Http\Controllers\TeacherController::class)
        ->except(['show']);
});

// Academic Report Routes
use App\Http\Controllers\ReportController;

Route::middleware(['auth'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/{student}', [ReportController::class, 'show'])
        ->name('reports.show');
Route::get('/reports/{student}/download', [ReportController::class, 'download'])->name('reports.download');
});

Route::middleware(['auth', 'role:admin,teacher,parent'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/{student}', [\App\Http\Controllers\ReportController::class, 'show'])->name('reports.show');
});

// Examination Marks Management
use App\Http\Controllers\StudentMarkController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\ExaminationController;

Route::get('/admin/school', [SchoolController::class,'index'])->name('admin.school');
Route::put('/admin/school', [SchoolController::class,'update'])->name('admin.school.update'); // school-management-routes
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::view('/classes', 'admin.classes.index')->name('admin.classes.index');
    Route::view('/subjects', 'admin.subjects.index')->name('admin.subjects.index');
        Route::get('/classes', [ClassController::class, 'index'])->middleware('role:admin,teacher,parent')->name('admin.classes.index');
    Route::post('/classes', [ClassController::class, 'store'])->middleware('role:admin,teacher,parent')->name('admin.classes.store');
    Route::delete('/classes/{id}', [ClassController::class, 'destroy'])->middleware('role:admin,teacher,parent')->name('admin.classes.destroy');
        Route::get('/subjects', [SubjectController::class, 'index'])->middleware('role:admin,teacher,parent')->name('admin.subjects.index');
    Route::post('/subjects', [SubjectController::class, 'store'])->middleware('role:admin,teacher,parent')->name('admin.subjects.store');
    Route::delete('/subjects/{id}', [SubjectController::class, 'destroy'])->middleware('role:admin,teacher,parent')->name('admin.subjects.destroy');
    Route::get('/examinations', [ExaminationController::class, 'index'])->middleware('role:admin,teacher,parent')->name('admin.examinations.index');
    Route::post('/examinations', [ExaminationController::class, 'store'])->middleware('role:admin,teacher,parent')->name('admin.examinations.store');
    Route::delete('/examinations/{examination}', [ExaminationController::class, 'destroy'])->middleware('role:admin,teacher,parent')->name('admin.examinations.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/marks/create', [StudentMarkController::class, 'create'])
        ->middleware('role:teacher,admin')->name('marks.create');

    Route::post('/marks', [StudentMarkController::class, 'store'])
        ->name('marks.store');
});

// Academic Report Approval Routes
Route::middleware(['auth', 'role:admin,teacher,parent'])->group(function () {
    Route::get('/approvals', [
        \App\Http\Controllers\ReportApprovalController::class,
        'index'
    ])->name('approvals.index');

    Route::post('/approvals/{mark}/submit', [
        \App\Http\Controllers\ReportApprovalController::class,
        'submit'
    ])->name('approvals.submit');

    Route::post('/approvals/{mark}/academic', [
        \App\Http\Controllers\ReportApprovalController::class,
        'academicApprove'
    ])->name('approvals.academic');

    Route::post('/approvals/{mark}/headteacher', [
        \App\Http\Controllers\ReportApprovalController::class,
        'headteacherApprove'
    ])->name('approvals.headteacher');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/parent/dashboard', [\App\Http\Controllers\ParentPortalController::class, 'index'])
        ->name('parent.dashboard');
});

Route::get('/fees', fn()=>view('admin.fees'))->middleware('role:admin,teacher,parent')->name('admin.fees.index');
Route::get('/announcements', fn()=>view('admin.announcements'))->middleware('role:admin,teacher,parent')->name('admin.announcements.index');
Route::get('/marks/create', fn()=>view('admin.marks.create'))->middleware('role:admin,teacher')->name('admin.marks.create');
Route::get('/approvals/create', fn()=>view('admin.approvals.create'))->middleware('role:admin,teacher')->name('admin.approvals.create');

Route::get('/admin/marks/create', fn()=>view('admin.marks.create'))->middleware(['auth','role:admin,teacher,parent'])->name('admin.marks.create');
Route::get('/admin/approvals/create', fn()=>view('admin.approvals.create'))->middleware(['auth','role:admin,teacher,parent'])->name('admin.approvals.create');
Route::get('/admin/fees', fn()=>view('admin.fees'))->middleware(['auth','role:admin,teacher,parent'])->name('admin.fees.index');
Route::get('/admin/announcements', fn()=>view('admin.announcements'))->middleware(['auth','role:admin,teacher,parent'])->name('admin.announcements.index');

Route::get('/admin/my-students', fn()=>view('admin.my-students'))->middleware(['auth','role:admin,teacher,parent'])->name('admin.my-students');

Route::get('/admin/my-children', function(){return view('admin.my-children',['children'=>App\Models\Student::where('parent_id',auth()->id())->get()]);})->middleware(['auth','role:admin,teacher,parent'])->name('admin.my-children');
Route::get('/admin/academic-reports', fn()=>view('admin.academic-reports'))->middleware(['auth','role:admin,teacher,parent'])->name('admin.academic-reports');

// TEMP MIGRATE - delete after it works
Route::get('/migrate-now-xyz123', function(){
Artisan::call('migrate', ['--force'=>true]);
return nl2br(Artisan::output());
});
