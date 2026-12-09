@extends('layouts.app')
@section('title', 'Edit Participant - KursusKu')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7"><div class="card shadow-sm"><div class="card-body p-4"><h1 class="h3 mb-4">Edit Participant</h1><form method="POST" action="{{ route('participants.update', $participant) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('participants._form')<button class="btn btn-success">Simpan Perubahan</button> <a class="btn btn-outline-secondary" href="{{ route('participants.index') }}">Kembali</a></form></div></div></div></div>
@endsection
