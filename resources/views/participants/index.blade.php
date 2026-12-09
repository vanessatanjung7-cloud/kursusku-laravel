@extends('layouts.app')

@section('title', 'Peserta - KursusKu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><p class="text-success fw-semibold mb-1">DATA PESERTA</p><h1 class="h2 mb-1">Peserta</h1><p class="text-secondary mb-0">Kelola peserta dan jumlah enrollment mereka.</p></div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('reports.participants.csv', request()->query()) }}" class="btn btn-outline-primary">Export CSV</a>
        <a href="{{ route('reports.participants.pdf', request()->query()) }}" class="btn btn-outline-danger">Export PDF</a>
        <a href="{{ route('participants.create') }}" class="btn btn-success">Tambah Participant</a>
    </div>
</div>

<form method="GET" action="{{ route('participants.index') }}" class="card card-body mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-5"><label class="form-label" for="q">Cari nama, email, atau telepon</label><input class="form-control" name="q" id="q" value="{{ $filters['q'] ?? '' }}"></div>
        <div class="col-md-2"><label class="form-label" for="date_from">Dibuat dari</label><input class="form-control" type="date" name="date_from" id="date_from" value="{{ $filters['date_from'] ?? '' }}"></div>
        <div class="col-md-2"><label class="form-label" for="date_to">Dibuat sampai</label><input class="form-control" type="date" name="date_to" id="date_to" value="{{ $filters['date_to'] ?? '' }}"></div>
        <div class="col-auto d-flex gap-2"><button class="btn btn-outline-success">Filter</button><a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Reset</a></div>
    </div>
</form>

<div class="card shadow-sm border-0"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Jumlah Enrollment</th><th>Aksi</th></tr></thead>
    <tbody>
        @forelse ($participants as $participant)
            <tr>
                <td class="fw-semibold">{{ $participant->name }}</td><td>{{ $participant->email }}</td><td>{{ $participant->phone ?: '—' }}</td><td>{{ $participant->enrollments_count }}</td>
                <td><div class="d-flex flex-wrap gap-2"><a href="{{ route('participants.show', $participant) }}" class="btn btn-sm btn-outline-primary">Detail</a><a href="{{ route('participants.edit', $participant) }}" class="btn btn-sm btn-outline-success">Edit</a><a href="{{ route('enrollments.create', ['participant_id' => $participant->id]) }}" class="btn btn-sm btn-outline-secondary">Daftarkan</a><form method="POST" action="{{ route('participants.destroy', $participant) }}" onsubmit="return confirm('Yakin menghapus participant ini? Enrollment terkait juga akan dihapus.')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form></div></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-secondary py-5">Tidak ada Participant sesuai filter.</td></tr>
        @endforelse
    </tbody>
</table></div><div class="card-footer">{{ $participants->links() }}</div></div>
@endsection
