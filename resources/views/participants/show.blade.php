@extends('layouts.app')
@section('title', 'Detail Participant - KursusKu')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><p class="text-success fw-semibold mb-1">DETAIL PESERTA</p><h1 class="h2 mb-0">{{ $participant->name }}</h1></div><div class="d-flex gap-2"><a href="{{ route('participants.edit', $participant) }}" class="btn btn-success">Edit</a><a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Kembali</a></div></div>
<div class="card"><div class="card-body"><dl class="row mb-0"><dt class="col-sm-3">Email</dt><dd class="col-sm-9">{{ $participant->email }}</dd><dt class="col-sm-3">Telepon</dt><dd class="col-sm-9">{{ $participant->phone ?: '—' }}</dd><dt class="col-sm-3">Terdaftar sejak</dt><dd class="col-sm-9">{{ $participant->created_at?->format('d M Y H:i') }}</dd></dl></div></div>
<h2 class="h5 mt-4">Enrollment</h2><div class="card"><ul class="list-group list-group-flush">@forelse($participant->enrollments as $enrollment)<li class="list-group-item d-flex justify-content-between"><span>{{ $enrollment->course->name }}</span><span class="badge text-bg-success">{{ $enrollment->status }}</span></li>@empty<li class="list-group-item text-secondary">Belum memiliki enrollment.</li>@endforelse</ul></div>
@endsection
