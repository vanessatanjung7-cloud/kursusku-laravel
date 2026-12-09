<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
    <div class="container">
        <!-- Logo Brand -->
        <a class="navbar-brand fw-bold text-success" href="{{ route('home') }}">
            <i class="fas fa-graduation-cap me-1"></i> KursusKu
        </a>

        <!-- Tombol Hamburger untuk Mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Daftar Menu Navigasi -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold text-success' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('courses.catalog') ? 'active fw-bold text-success' : '' }}" href="{{ route('courses.catalog') }}">Daftar Kursus</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.register') ? 'active fw-bold text-success' : '' }}" href="{{ route('public.register') }}">Pendaftaran Publik</a>
                </li>
                @if (session('login'))
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('courses.*') && !request()->routeIs('courses.catalog') ? 'active fw-bold text-success' : '' }}" href="{{ route('courses.index') }}">Kelola Kursus</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('courses.create') }}">Tambah Kursus</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('participants.*') ? 'active fw-bold text-success' : '' }}" href="{{ route('participants.index') }}">Peserta</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('enrollments.create') }}">Tambah Enrollment</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('enrollments.index') ? 'active fw-bold text-success' : '' }}" href="{{ route('enrollments.index') }}">Kelola Enrollment</a></li>
                    @if (session('role') === 'admin')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-bold text-success' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard Analitik</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.activity-logs.*') ? 'active fw-bold text-success' : '' }}" href="{{ route('admin.activity-logs.index') }}">Audit Log</a></li>
                    @endif
                    <li class="nav-item ms-lg-2"><span class="nav-link">{{ session('username') }} ({{ ucfirst(session('role')) }})</span></li>
                    <li class="nav-item"><form action="{{ route('logout') }}" method="POST" class="m-0">@csrf<button class="btn btn-outline-danger btn-sm" type="submit">Logout</button></form></li>
                @else
                    <li class="nav-item ms-lg-2"><a class="nav-link {{ request()->routeIs('login') ? 'active fw-bold text-success' : '' }}" href="{{ route('login') }}"><i class="fas fa-sign-in-alt me-1"></i> Login Staff</a></li>
                @endif
            </ul>
        </div>
    </div>
</nav>
