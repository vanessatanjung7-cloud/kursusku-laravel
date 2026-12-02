@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Form Pendaftaran Kursus</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('public.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- 1. Course -->
        <div class="mb-3">
            <label for="course_id" class="form-label">Course (Course yang dipilih)</label>
            <select name="course_id" id="course_id" class="form-control" required>
                <option value="">-- Pilih Kursus --</option>
                @foreach($courses as $id => $course)
                    <option value="{{ $id }}">{{ $course['name'] }}</option>
                @endforeach
            </select>
        </div>

        <!-- 2. Nama -->
        <div class="mb-3">
            <label for="name" class="form-label">Nama (Wajib)</label>
            <input type="text" name="name" id="name" class="form-control" required minlength="3" maxlength="100" value="{{ old('name') }}">
        </div>

        <!-- 3. Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Email (Wajib dan format email valid)</label>
            <input type="email" name="email" id="email" class="form-control" required value="{{ old('email') }}">
        </div>

        <!-- 4. No. HP -->
        <div class="mb-3">
            <label for="phone" class="form-label">No. HP (Wajib/Opsional)</label>
            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}">
        </div>

        <!-- 5. Foto Participant -->
        <div class="mb-3">
            <label for="photo" class="form-label">Foto Participant (JPG/JPEG/PNG/WEBP)</label>
            <input type="file" name="photo" id="photo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        </div>

        <!-- 6. Tombol Daftar -->
        <button type="submit" class="btn btn-success">Daftar</button>
    </form>
</div>
@endsection