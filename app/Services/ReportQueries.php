<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportQueries
{
    public function courses(Request $request): Builder
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'string', 'max:20'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);
        $filters['q'] = trim((string) ($filters['q'] ?? ''));

        return Course::query()
            ->when($filters['q'] ?? null, fn (Builder $query, string $q) => $query->where(fn (Builder $query) => $query
                ->where('code', 'like', "%{$q}%")
                ->orWhere('name', 'like', "%{$q}%")))
            ->when(in_array($filters['status'] ?? '', ['open', 'closed', 'draft'], true), fn (Builder $query) => $query->where('status', $filters['status']))
            ->when($filters['date_from'] ?? null, fn (Builder $query, string $date) => $query->whereDate('start_date', '>=', $date))
            ->when($filters['date_to'] ?? null, fn (Builder $query, string $date) => $query->whereDate('start_date', '<=', $date))
            ->orderBy('name');
    }

    public function participants(Request $request): Builder
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);
        $filters['q'] = trim((string) ($filters['q'] ?? ''));

        return Participant::query()
            ->when($filters['q'] ?? null, fn (Builder $query, string $q) => $query->where(fn (Builder $query) => $query
                ->where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")))
            ->when($filters['date_from'] ?? null, fn (Builder $query, string $date) => $query->whereDate('participants.created_at', '>=', $date))
            ->when($filters['date_to'] ?? null, fn (Builder $query, string $date) => $query->whereDate('participants.created_at', '<=', $date))
            ->orderBy('name');
    }

    public function enrollments(Request $request): Builder
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', Rule::in(['registered', 'completed', 'cancelled'])],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);
        $filters['q'] = trim((string) ($filters['q'] ?? ''));

        return Enrollment::query()
            ->with(['participant', 'course'])
            ->when($filters['q'] ?? null, fn (Builder $query, string $q) => $query->where(fn (Builder $query) => $query
                ->whereHas('participant', fn (Builder $participant) => $participant
                    ->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%"))
                ->orWhereHas('course', fn (Builder $course) => $course->where('name', 'like', "%{$q}%")
                    ->orWhere('code', 'like', "%{$q}%"))))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['course_id'] ?? null, fn (Builder $query, int $courseId) => $query->where('course_id', $courseId))
            ->when($filters['date_from'] ?? null, fn (Builder $query, string $date) => $query->whereDate('enrollments.created_at', '>=', $date))
            ->when($filters['date_to'] ?? null, fn (Builder $query, string $date) => $query->whereDate('enrollments.created_at', '<=', $date))
            ->latest('enrollments.created_at');
    }
}
