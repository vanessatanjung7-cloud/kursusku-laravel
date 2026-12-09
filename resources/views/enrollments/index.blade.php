@extends('layouts.app')

@section('title', 'Laporan Enrollment - KursusKu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Kelola Enrollment</h1>
        <p class="text-secondary mb-0">Lihat, tambah, edit, atau hapus pendaftaran peserta ke kursus.</p>
    </div>
    <div class="d-flex flex-wrap gap-2"><a href="{{ route('reports.enrollments.csv', request()->query()) }}" class="btn btn-outline-primary">Export CSV</a><a href="{{ route('reports.enrollments.pdf', request()->query()) }}" class="btn btn-outline-danger">Export PDF</a><a href="{{ route('enrollments.create') }}" class="btn btn-success">Tambah Enrollment</a></div>
</div>

<form method="GET" action="{{ route('enrollments.index') }}" class="card card-body mb-3"><div class="row g-2 align-items-end">
    <div class="col-md-3"><label class="form-label" for="q">Cari participant/course</label><input class="form-control" name="q" id="q" value="{{ $filters['q'] ?? '' }}"></div>
    <div class="col-md-2"><label class="form-label" for="status">Status</label><select class="form-select" name="status" id="status"><option value="">Semua</option>@foreach(['registered', 'completed', 'cancelled'] as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>@endforeach</select></div>
    <div class="col-md-2"><label class="form-label" for="course_id">Course</label><select class="form-select" name="course_id" id="course_id"><option value="">Semua Course</option>@foreach($courses as $course)<option value="{{ $course->id }}" @selected((string)($filters['course_id'] ?? '') === (string)$course->id)>{{ $course->name }}</option>@endforeach</select></div>
    <div class="col-md-2"><label class="form-label" for="date_from">Dari</label><input class="form-control" type="date" name="date_from" id="date_from" value="{{ $filters['date_from'] ?? '' }}"></div>
    <div class="col-md-2"><label class="form-label" for="date_to">Sampai</label><input class="form-control" type="date" name="date_to" id="date_to" value="{{ $filters['date_to'] ?? '' }}"></div>
    <div class="col-auto d-flex gap-2"><button class="btn btn-outline-success">Filter</button><a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</div></form>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col">Nomor</th>
                    <th scope="col">Nama Participant</th>
                    <th scope="col">Nama Course</th>
                    <th scope="col">Start Date</th>
                    <th scope="col">Status Enrollment</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($enrollments as $enrollment)
                    <tr>
                        <td>{{ $enrollment->id }}</td>
                        <td>{{ $enrollment->participant->name }}</td>
                        <td>{{ $enrollment->course->name }}</td>
                        <td>{{ $enrollment->course->start_date->format('d M Y') }}</td>
                        <td><span class="badge text-bg-{{ $enrollment->status === 'completed' ? 'primary' : ($enrollment->status === 'cancelled' ? 'secondary' : 'success') }}">{{ $enrollment->status }}</span></td>
                        <td><div class="d-flex justify-content-end gap-2"><a href="{{ route('enrollments.show', $enrollment) }}" class="btn btn-sm btn-outline-primary">Detail</a><a href="{{ route('enrollments.edit', $enrollment) }}" class="btn btn-sm btn-outline-success">Edit</a><form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}" onsubmit="return confirm('Yakin ingin menghapus enrollment ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form></div></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-5">
                            Belum ada enrollment. <a href="{{ route('enrollments.create') }}">Tambah enrollment pertama</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $enrollments->links() }}</div>
</div>
@endsection
