<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin / Operator - KursusKu</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card-login {
            border: 1px solid #e3e6f0;
            border-radius: 10px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        }
    </style>
</head>
<body>

    <!-- Navbar Atas -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="{{ route('home') }}">
                <i class="fas fa-graduation-cap me-1"></i> KursusKu
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text small text-muted me-2">AREA STAFF</span>
                <a class="btn btn-outline-success btn-sm px-3 fw-bold" href="{{ route('login') }}">Login Staff</a>
            </div>
        </div>
    </nav>

    <!-- Konten Form Login -->
    <div class="container py-5">
        <div class="text-center mb-4">
            <span class="text-muted small text-uppercase fw-bold">Area Staff</span>
            <h2 class="fw-bold text-dark mt-1">Login Admin / Operator</h2>
            <p class="text-muted small">Masuk sesuai akun dan izin yang diberikan.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card card-login bg-white p-4">
                    
                    <!-- Notifikasi Error jika login gagal -->
                    @if(session('error'))
                        <div class="alert alert-danger text-center py-2 small mb-3">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('login.proses') }}" method="POST">
                        @csrf
                        
                        <!-- Input Email / Username -->
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-bold text-secondary">Email / Username</label>
                            <input type="text" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="admin@kursusku.test" required autofocus>
                        </div>

                        <!-- Input Password dengan Fitur Hiding Password (Toggle Mata) -->
                        <div class="mb-3">
                            <label for="password" class="form-label small fw-bold text-secondary">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" placeholder="********" required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Opsi Remember Password & Forgot Password -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label small text-muted" for="remember">
                                    Remember Password
                                </label>
                            </div>
                            <div>
                                <a href="#" class="small text-success text-decoration-none" onclick="alert('Silahkan hubungi Administrator utama untuk reset password.')">Forgot password?</a>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success py-2 fw-bold">
                                <i class="fas fa-sign-in-alt me-1"></i> Masuk ke Dashboard
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script untuk Fitur Hiding Password (Show/Hide) -->
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        const eyeIcon = document.querySelector('#eyeIcon');

        togglePassword.addEventListener('click', function (e) {
            // Toggle tipe input password menjadi text atau password
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            // Toggle ikon mata FontAwesome
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>