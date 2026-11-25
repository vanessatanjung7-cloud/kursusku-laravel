<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ParticipantController;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

// ==========================================
// RUTE BAWAAN PROJECT KURSUSKU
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

Route::get('/courses/catalog', [CourseController::class, 'catalog'])
    ->name('courses.catalog');
Route::get('/courses/{course}/availability', [CourseController::class, 'availability'])
    ->name('courses.availability');

Route::resource('courses', CourseController::class);
Route::resource('participants', ParticipantController::class)->only(['index']);
Route::resource('enrollments', EnrollmentController::class)
    ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);


// ==========================================
// RUTE LOGIN & PROFIL (KURSUSKU UI/UX)
// ==========================================

// Tampilkan halaman login
Route::get('/login', function () {
    return view('login');
})->name('login');

// Proses autentikasi login
Route::post('/login', function (Request $request) {
    $loginInput = $request->input('email');
    $password = $request->input('password');

    // Cari user berdasarkan email atau nama/username
    $user = DB::table('users')
        ->where('email', $loginInput)
        ->orWhere('name', $loginInput)
        ->first();

    if ($user && Hash::check($password, $user->password)) {
        // Set session login
        session([
            'login' => true,
            'username' => $user->name ?? $user->email,
            'role' => 'admin'
        ]);
        return redirect()->route('profil');
    }

    return back()->with('error', 'Email atau Password salah!')->withInput();
})->name('login.proses');

// Tampilkan halaman profil setelah login
Route::get('/profil', function () {
    if (!session('login')) {
        return redirect()->route('login');
    }
    return view('profil');
})->name('profil');

// Proses logout
Route::post('/logout', function () {
    session()->flush();
    return redirect()->route('login');
})->name('logout');