@extends('layouts.app')
@section('title', 'Kelola Kursus - KursusKu')
@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4"><div><p class="text-success fw-semibold mb-1">KURSUSKU</p><h1 class="h2 mb-0">Kelola Kursus</h1><p class="text-secondary mb-0">Tambah, perbarui, lihat detail, atau hapus data Course.</p></div><div class="d-flex flex-wrap gap-2"><a href="{{ route('reports.courses.csv', request()->query()) }}" class="btn btn-outline-primary">Export CSV</a><a href="{{ route('reports.courses.pdf', request()->query()) }}" class="btn btn-outline-danger">Export PDF</a><a href="{{ route('courses.catalog') }}" class="btn btn-outline-success">Lihat Katalog</a><a href="{{ route('courses.create') }}" class="btn btn-success">+ Tambah Kursus</a></div></div>
<form method="GET" action="{{ route('courses.index') }}" class="card card-body mb-3" role="search">
    <div class="row g-2 align-items-end">
        <div class="col-md">
            <label class="form-label" for="q">Cari kode atau nama kursus</label>
            <input id="q" name="q" type="search" value="{{ $search }}" class="form-control" placeholder="Contoh: Laravel atau WEB-016">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="status">Filter status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (['open' => 'Open', 'closed' => 'Closed', 'draft' => 'Draft'] as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><label class="form-label" for="date_from">Mulai dari</label><input class="form-control" type="date" name="date_from" id="date_from" value="{{ $dateFrom }}"></div>
        <div class="col-md-2"><label class="form-label" for="date_to">Mulai sampai</label><input class="form-control" type="date" name="date_to" id="date_to" value="{{ $dateTo }}"></div>
        <div class="col-auto d-flex gap-2">
            <button type="submit" class="btn btn-outline-success">Cari</button>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

@include('courses._results')
@endsection
