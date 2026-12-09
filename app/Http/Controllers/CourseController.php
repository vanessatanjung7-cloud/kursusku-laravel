<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Services\ActivityLogger;
use App\Services\ReportQueries;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function catalog(): View
    {
        $courses = Course::query()
            ->where('status', 'open')
            ->orderBy('start_date')
            ->orderBy('name')
            ->get();

        return view('courses.catalog', compact('courses'));
    }

    public function index(Request $request): View
    {
        $courses = app(ReportQueries::class)->courses($request)->paginate(10)->withQueryString();
        $search = (string) $request->query('q', '');
        $status = (string) $request->query('status', '');
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');

        if ($request->boolean('partial')) {
            return view('courses._results', compact('courses'));
        }

        return view('courses.index', compact('courses', 'search', 'status', 'dateFrom', 'dateTo'));
    }

    public function create(): View
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $course = Course::create($request->validated());
        $logger->record('CREATE', 'Course', $course, "Menambahkan Course {$course->name} ({$course->code})");

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function show(Course $course): View
    {
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course): View
    {
        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course, ActivityLogger $logger): RedirectResponse
    {
        $course->update($request->validated());
        $logger->record('UPDATE', 'Course', $course, "Mengubah Course {$course->name} ({$course->code})");

        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(Course $course, ActivityLogger $logger): RedirectResponse
    {
        foreach ($course->enrollments()->with('participant')->get() as $enrollment) {
            $logger->record('DELETE', 'Enrollment', $enrollment, "Menghapus enrollment {$enrollment->participant->name} dari Course {$course->name} karena Course dihapus");
        }
        $name = $course->name;
        $course->delete();
        $logger->record('DELETE', 'Course', $course, "Menghapus Course {$name} ({$course->code})");

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }

    public function availability(Course $course): JsonResponse
    {
        $registered = $course->enrollments()->count();
        $remaining = max(0, $course->quota - $registered);

        return response()->json([
            'course' => $course->name,
            'remaining' => $remaining,
            'quota' => $course->quota,
            'registered' => $registered,
            'status' => $course->status,
        ]);
    }
}
