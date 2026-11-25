<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - KursusKu</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-brand {
            font-weight: 700;
            color: #198754 !important;
        }
        .card-profile {
            border: 1px solid #e3e6f0;
            border-radius: 8px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        }
    </style>
</head>
<body>

    <!-- Navbar Atas KursusKu -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <div class="bg-success text-white rounded p-1 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                KursusKu
            </a>
            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item me-3">
                        <span class="text-secondary small">Masuk sebagai: <strong>{{ session('username') }}</strong></span>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-sign-out-alt me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Utama Profil Saya -->
    <div class="container py-4">
        <!-- Breadcrumb / Subheader -->
        <div class="mb-3">
            <span class="text-muted small">akunku / profil</span>
            <h3 class="fw-bold text-dark mt-1">Profil Saya</h3>
            <p class="text-muted small">Tinjau dan kelola data pribadi dan informasi akun anda.</p>
        </div>

        <!-- Card Box Utama -->
        <div class="card card-profile bg-white p-4">
            <div class="row align-items-center mb-4">
                <div class="col-auto">
                    <div class="bg-light text-success border rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 24px;">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                <div class="col">
                    <h5 class="fw-bold mb-1">Identitas & Kontak</h5>
                    <p class="text-muted small mb-0">Informasi nama, email, dan password anda.</p>
                </div>
            </div>

            <hr class="text-muted opacity-25 mb-4">

            <!-- Detail Data Profil -->
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label text-muted small fw-bold">Nama Lengkap</label>
                    <div class="form-control bg-light text-dark fw-semibold">
                        {{ session('username') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted small fw-bold">Email / Akun</label>
                    <div class="form-control bg-light text-dark fw-semibold">
                        {{ session('username') }}@kursusku.test
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted small fw-bold">Hak Akses / Role</label>
                    <div class="form-control bg-light text-dark fw-semibold text-uppercase">
                        {{ session('role') ?? 'Administrator / Operator' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted small fw-bold">Nomor Kontak</label>
                    <div class="form-control bg-light text-dark fw-semibold">
                        +62 812-3456-7890
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi Bawah -->
            <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                <a href="{{ route('home') }}" class="btn btn-success px-4">
                    <i class="fas fa-home me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>