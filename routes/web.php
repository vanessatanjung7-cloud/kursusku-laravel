<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ReportExportController;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

// ==========================================
// RUTE BAWAAN & PUBLIK (VISITOR TANPA LOGIN)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/pendaftaran', function () {
    $courses = Course::query()
        ->where('status', 'open')
        ->orderBy('name')
        ->get()
        ->mapWithKeys(fn (Course $course) => [$course->id => ['name' => $course->name]]);

    return view('registration.create', compact('courses'));
})->name('registration.create');

Route::post('/pendaftaran/preview', function (Request $request) {
    $data = $request->validate([
        'name'      => ['required', 'string', 'min:3', 'max:100'],
        'email'     => ['required', 'email'],
        'course_id' => ['required', 'integer'],
    ]);

    return back()
        ->with('success', 'Preview pendaftaran lolos validasi. Gunakan form enrollment untuk menyimpan pendaftaran.')
        ->withInput();
})->name('enrollments.preview');

// Rute Pendaftaran Publik Visitor (Sesuai Ketentuan Tugas)
Route::get('/register-course', [PublicRegistrationController::class, 'create'])->name('public.register');
Route::post('/register-course', [PublicRegistrationController::class, 'store'])->name('public.store');

Route::get('/courses/catalog', [CourseController::class, 'catalog'])
    ->name('courses.catalog');
Route::get('/courses/{course}/availability', [CourseController::class, 'availability'])
    ->name('courses.availability');


// ==========================================
// RUTE DENGAN HAK AKSES (CUSTOM SESSION CHECK)
// ==========================================
Route::middleware('role:admin,operator')->group(function () {
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::resource('participants', ParticipantController::class)
        ->except(['destroy']);
    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])->name('participants.destroy');

    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
});

Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AnalyticsController::class, 'index'])->name('dashboard');
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});

Route::middleware('role:admin,operator')->prefix('reports')->name('reports.')->group(function () {
    Route::get('/courses.csv', [ReportExportController::class, 'coursesCsv'])->name('courses.csv');
    Route::get('/courses.pdf', [ReportExportController::class, 'coursesPdf'])->name('courses.pdf');
    Route::get('/participants.csv', [ReportExportController::class, 'participantsCsv'])->name('participants.csv');
    Route::get('/participants.pdf', [ReportExportController::class, 'participantsPdf'])->name('participants.pdf');
    Route::get('/enrollments.csv', [ReportExportController::class, 'enrollmentsCsv'])->name('enrollments.csv');
    Route::get('/enrollments.pdf', [ReportExportController::class, 'enrollmentsPdf'])->name('enrollments.pdf');
});

// Penghapusan course dibatasi khusus untuk admin.
Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
    ->middleware('role:admin')
    ->name('courses.destroy');


// ==========================================
// RUTE LOGIN & PROFIL (KURSUSKU UI/UX)
// ==========================================
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'string', 'max:255'],
        'password' => ['required', 'string'],
    ]);
    $loginInput = $credentials['email'];
    $password = $credentials['password'];

    $user = DB::table('users')
        ->where('email', $loginInput)
        ->orWhere('name', $loginInput)
        ->first();

    if ($user && Hash::check($password, $user->password)) {
        $request->session()->regenerate();
        session([
            'login'    => true,
            'username' => $user->name ?? $user->email,
            'role'     => $user->role ?? 'operator'
        ]);
        return redirect()->route('profil');
    }

    return back()->with('error', 'Email atau Password salah!')->withInput();
})->name('login.proses');

Route::get('/profil', function () {
    if (!session('login')) {
        return redirect()->route('login');
    }
    return view('profil');
})->name('profil');

Route::post('/logout', function () {
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');
