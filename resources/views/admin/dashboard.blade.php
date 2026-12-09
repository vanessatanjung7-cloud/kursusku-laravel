@extends('layouts.app')
@section('title', 'Dashboard Analitik - KursusKu')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><div><p class="text-success fw-semibold mb-1">RINGKASAN ADMIN</p><h1 class="h2 mb-1">Dashboard Analitik</h1><p class="text-secondary mb-0">Semua metrik dihitung dari data database saat halaman dimuat.</p></div><a class="btn btn-outline-success" href="{{ route('admin.activity-logs.index') }}">Lihat Audit Log</a></div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-2"><div class="card h-100 border-0 shadow-sm"><div class="card-body"><div class="text-secondary small">Total Course</div><div class="h2 mb-0">{{ number_format($kpis['courses']) }}</div></div></div></div>
    <div class="col-6 col-xl-2"><div class="card h-100 border-0 shadow-sm"><div class="card-body"><div class="text-secondary small">Course dibuka</div><div class="h2 mb-0">{{ number_format($kpis['open_courses']) }}</div></div></div></div>
    <div class="col-6 col-xl-2"><div class="card h-100 border-0 shadow-sm"><div class="card-body"><div class="text-secondary small">Total Participant</div><div class="h2 mb-0">{{ number_format($kpis['participants']) }}</div></div></div></div>
    <div class="col-6 col-xl-2"><div class="card h-100 border-0 shadow-sm"><div class="card-body"><div class="text-secondary small">Total Enrollment</div><div class="h2 mb-0">{{ number_format($kpis['enrollments']) }}</div></div></div></div>
    <div class="col-6 col-xl-2"><div class="card h-100 border-0 shadow-sm"><div class="card-body"><div class="text-secondary small">Enrollment bulan ini</div><div class="h2 mb-0">{{ number_format($kpis['this_month']) }}</div></div></div></div>
    <div class="col-6 col-xl-2"><div class="card h-100 border-0 shadow-sm"><div class="card-body"><div class="text-secondary small">Selesai</div><div class="h2 mb-0">{{ number_format($kpis['completed']) }}</div></div></div></div>
</div>

<div class="row g-4">
    <div class="col-12"><section class="card shadow-sm border-0 h-100"><div class="card-body"><h2 class="h5">Enrollment per Course</h2><p class="text-secondary small">Perbandingan jumlah peserta pada maksimal delapan Course.</p>
        <div class="table-responsive"><svg role="img" aria-label="Grafik batang enrollment per Course" viewBox="0 0 900 300" style="width:100%;min-width:680px;height:auto"><line x1="45" y1="235" x2="870" y2="235" stroke="#adb5bd" />
        @forelse($enrollmentsByCourse as $course)
            @php($barHeight = max(2, ($course->enrollments_count / $maxCourseEnrollments) * 170))
            <rect x="{{ 75 + ($loop->index * 100) }}" y="{{ 235 - $barHeight }}" width="48" height="{{ $barHeight }}" rx="5" fill="#198754"><title>{{ $course->name }}: {{ $course->enrollments_count }} enrollment</title></rect>
            <text x="{{ 99 + ($loop->index * 100) }}" y="{{ 225 - $barHeight }}" text-anchor="middle" font-size="13" fill="#212529">{{ $course->enrollments_count }}</text>
            <text x="{{ 99 + ($loop->index * 100) }}" y="258" text-anchor="middle" font-size="11" fill="#495057">{{ \Illuminate\Support\Str::limit($course->code, 12) }}</text>
        @empty<text x="450" y="150" text-anchor="middle" fill="#6c757d">Belum ada Course untuk dianalisis.</text>@endforelse
        </svg></div>
    </div></section></div>

    <div class="col-12"><section class="card shadow-sm border-0"><div class="card-body"><h2 class="h5">Trend Enrollment</h2><p class="text-secondary small">Perkembangan pendaftaran bulanan selama enam bulan terakhir.</p>
        <div class="table-responsive"><svg role="img" aria-label="Grafik garis trend enrollment enam bulan" viewBox="0 0 900 300" style="width:100%;min-width:680px;height:auto"><line x1="55" y1="230" x2="860" y2="230" stroke="#adb5bd" /><line x1="55" y1="45" x2="55" y2="230" stroke="#adb5bd" />
            <polyline points="{{ $trendPoints->map(fn ($point) => $point['x'].','.$point['y'])->implode(' ') }}" fill="none" stroke="#0d6efd" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
            @foreach($trendPoints as $point)<circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="6" fill="#0d6efd"><title>{{ $point['label'] }}: {{ $point['total'] }}</title></circle><text x="{{ $point['x'] }}" y="{{ $point['y'] - 12 }}" text-anchor="middle" font-size="13" fill="#212529">{{ $point['total'] }}</text><text x="{{ $point['x'] }}" y="258" text-anchor="middle" font-size="11" fill="#495057">{{ $point['label'] }}</text>@endforeach
        </svg></div>
    </div></section></div>
</div>
@endsection
