<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(): View
    {
        $now = CarbonImmutable::now();
        $monthStart = $now->startOfMonth();

        $kpis = [
            'courses' => Course::count(),
            'open_courses' => Course::where('status', 'open')->count(),
            'participants' => Participant::count(),
            'enrollments' => Enrollment::count(),
            'this_month' => Enrollment::where('created_at', '>=', $monthStart)->count(),
            'completed' => Enrollment::where('status', 'completed')->count(),
        ];

        $enrollmentsByCourse = Course::query()
            ->withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->orderBy('name')
            ->limit(8)
            ->get();

        $driver = DB::connection()->getDriverName();
        $monthExpression = match ($driver) {
            'sqlite' => "strftime('%Y-%m', created_at)",
            'pgsql' => "TO_CHAR(created_at, 'YYYY-MM')",
            default => "DATE_FORMAT(created_at, '%Y-%m')",
        };
        $from = $monthStart->subMonths(5);
        $countsByMonth = DB::table('enrollments')
            ->selectRaw("{$monthExpression} as month_key, count(*) as total")
            ->where('created_at', '>=', $from)
            ->groupBy('month_key')
            ->pluck('total', 'month_key');

        $enrollmentTrend = collect(range(0, 5))->map(function (int $offset) use ($from, $countsByMonth) {
            $month = $from->addMonths($offset);
            $key = $month->format('Y-m');

            return [
                'key' => $key,
                'label' => $month->format('M y'),
                'total' => (int) ($countsByMonth[$key] ?? 0),
            ];
        });

        $maxCourseEnrollments = max(1, (int) $enrollmentsByCourse->max('enrollments_count'));
        $maxMonthlyEnrollments = max(1, (int) $enrollmentTrend->max('total'));
        $trendPoints = $enrollmentTrend->values()->map(function (array $item, int $index) use ($maxMonthlyEnrollments) {
            return [
                'x' => 80 + ($index * 150),
                'y' => 225 - (($item['total'] / $maxMonthlyEnrollments) * 170),
                'label' => $item['label'],
                'total' => $item['total'],
            ];
        });

        return view('admin.dashboard', compact(
            'kpis',
            'enrollmentsByCourse',
            'enrollmentTrend',
            'maxCourseEnrollments',
            'trendPoints',
        ));
    }
}
