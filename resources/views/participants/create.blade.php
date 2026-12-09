@extends('layouts.app')
@section('title', 'Tambah Participant - KursusKu')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7"><div class="card shadow-sm"><div class="card-body p-4"><h1 class="h3 mb-4">Tambah Participant</h1><form method="POST" action="{{ route('participants.store') }}" enctype="multipart/form-data">@csrf @include('participants._form')<button class="btn btn-success">Simpan</button> <a class="btn btn-outline-secondary" href="{{ route('participants.index') }}">Batal</a></form></div></div></div></div>
@endsection
