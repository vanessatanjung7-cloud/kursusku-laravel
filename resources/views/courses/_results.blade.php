<div id="course-results" aria-live="polite">
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Kursus</th>
                        <th scope="col">Biaya</th>
                        <th scope="col">Kuota</th>
                        <th scope="col">Tanggal mulai</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td><span class="text-secondary small">{{ $course->code }}</span><br><strong>{{ $course->name }}</strong></td>
                            <td>Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                            <td>{{ $course->quota }}</td>
                            <td>{{ $course->start_date->format('d M Y') }}</td>
                            <td><span class="badge text-bg-{{ $course->status === 'open' ? 'success' : ($course->status === 'closed' ? 'secondary' : 'warning') }}">{{ ucfirst($course->status) }}</span></td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-success">Edit</a>
                                    @if (session('role') === 'admin')
                                        <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Yakin ingin menghapus kursus ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-5">Tidak ada kursus yang sesuai pencarian atau filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($courses->hasPages())
            <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-secondary">Menampilkan {{ $courses->firstItem() }} - {{ $courses->lastItem() }} dari {{ $courses->total() }} kursus</small>
                {{ $courses->links() }}
            </div>
        @endif
    </div>
</div>
