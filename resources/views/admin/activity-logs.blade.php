@extends('layouts.app')
@section('title', 'Audit Log - KursusKu')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><div><p class="text-success fw-semibold mb-1">ADMINISTRASI</p><h1 class="h2 mb-1">Audit Log Aktivitas</h1><p class="text-secondary mb-0">Catatan perubahan yang dilakukan Admin dan Operator.</p></div><a class="btn btn-outline-success" href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a></div>

<form method="GET" action="{{ route('admin.activity-logs.index') }}" class="card card-body mb-3"><div class="row g-2 align-items-end">
    <div class="col-md-2"><label class="form-label" for="action">Action</label><select class="form-select" id="action" name="action"><option value="">Semua</option>@foreach(['CREATE', 'UPDATE', 'DELETE'] as $action)<option value="{{ $action }}" @selected(($filters['action'] ?? '') === $action)>{{ $action }}</option>@endforeach</select></div>
    <div class="col-md-2"><label class="form-label" for="module">Module</label><select class="form-select" id="module" name="module"><option value="">Semua</option>@foreach(['Course', 'Participant', 'Enrollment'] as $module)<option value="{{ $module }}" @selected(($filters['module'] ?? '') === $module)>{{ $module }}</option>@endforeach</select></div>
    <div class="col-md-2"><label class="form-label" for="user">User</label><select class="form-select" id="user" name="user"><option value="">Semua</option>@foreach($users as $user)<option value="{{ $user }}" @selected(($filters['user'] ?? '') === $user)>{{ $user }}</option>@endforeach</select></div>
    <div class="col-md-2"><label class="form-label" for="date_from">Tanggal dari</label><input class="form-control" type="date" id="date_from" name="date_from" value="{{ $filters['date_from'] ?? '' }}"></div>
    <div class="col-md-2"><label class="form-label" for="date_to">Tanggal sampai</label><input class="form-control" type="date" id="date_to" name="date_to" value="{{ $filters['date_to'] ?? '' }}"></div>
    <div class="col-auto d-flex gap-2"><button class="btn btn-success">Filter</button><a href="{{ route('admin.activity-logs.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</div></form>

<div class="card shadow-sm border-0"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>Waktu</th><th>User</th><th>Role</th><th>Action</th><th>Module</th><th>Record ID</th><th>Deskripsi</th><th>IP Address</th></tr></thead><tbody>
    @forelse($logs as $log)<tr><td class="text-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td><td>{{ $log->user_name }}</td><td><span class="badge text-bg-secondary">{{ $log->role }}</span></td><td><span class="badge text-bg-{{ $log->action === 'DELETE' ? 'danger' : ($log->action === 'CREATE' ? 'success' : 'primary') }}">{{ $log->action }}</span></td><td>{{ $log->module }}</td><td>{{ $log->record_id }}</td><td>{{ $log->description }}</td><td>{{ $log->ip_address ?: '—' }}</td></tr>
    @empty<tr><td colspan="8" class="text-center text-secondary py-5">Belum ada aktivitas sesuai filter.</td></tr>@endforelse
</tbody></table></div><div class="card-footer">{{ $logs->links() }}</div></div>
@endsection
