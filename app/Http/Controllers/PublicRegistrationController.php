<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PublicRegistrationController extends Controller
{
    // 1. Visitor membuka form pendaftaran (Berhasil tanpa login)
    public function create()
    {
        // Menampilkan course yang statusnya 'open' saja
        $courses = Course::where('status', 'open')->get();
        return view('registration.register', compact('courses'));
    }

    // Memproses data pendaftaran
    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'name'      => ['required', 'string', 'min:2', 'max:100'],
            'email'     => ['required', 'email', 'max:120'],
            'phone'     => ['nullable', 'string', 'max:20'],
            'photo'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'course_id.required' => 'Course wajib dipilih.',
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'photo.image'        => 'File harus berupa gambar (JPG/PNG/WEBP)!', // Pengujian: Upload file bukan gambar -> Ditolak
            'photo.mimes'        => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
        ]);

        $course = Course::findOrFail($data['course_id']);
        if ($course->status !== 'open') {
            return to_route('public.register')->withInput()->with('error', 'Maaf, pendaftaran untuk course ini sudah ditutup.');
        }

        $participant = Participant::where('email', $data['email'])->first();
        if ($participant && $participant->enrollments()->where('course_id', $course->id)->exists()) {
            return to_route('public.register')->withInput()->with('error', 'Peserta dengan email ini sudah terdaftar pada course yang sama!');
        }

        $photoPath = null;
        try {
            DB::transaction(function () use ($data, $request, $course, &$participant, &$photoPath) {
                if (! $participant && $request->hasFile('photo')) {
                    $photoPath = $request->file('photo')->store('participants', 'public');
                }

                if (! $participant) {
                    $participant = Participant::create([
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'phone' => $data['phone'] ?? null,
                        'photo' => $photoPath,
                    ]);
                }

                Enrollment::create([
                    'course_id' => $course->id,
                    'participant_id' => $participant->id,
                ]);
            });
        } catch (\Throwable $exception) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            throw $exception;
        }

        return redirect()->route('public.register')->with('success', 'Pendaftaran course berhasil!');
    }
}
