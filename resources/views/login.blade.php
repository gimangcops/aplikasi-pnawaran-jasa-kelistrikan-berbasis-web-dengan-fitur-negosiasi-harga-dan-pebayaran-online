<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - PT Cahaya Fitri Mandiri Energi</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('foto') }}/logo.jpg">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(to right, #e3f2fd, #ffffff);
        }

        .card {
            border-radius: 1rem;
        }

        .input-group:focus-within {
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
            transition: box-shadow 0.2s ease-in-out;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #86b7fe;
        }

        .btn-primary {
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .form-check-input:checked {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .social-login button:hover {
            transform: translateY(-2px);
            transition: transform 0.2s ease;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100 pt-5 pb-5">
    <div class="w-100" style="max-width: 520px;">
        <div class="card shadow-lg border-0">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <i class="bi bi-shield-lock text-primary fs-1"></i>
                    <h4 class="text-primary fw-bold mt-3">PT Cahaya Fitri Mandiri Energi</h4>
                    <h5 class="fw-semibold mt-2 text-dark">Selamat Datang Kembali</h5>
                    <p class="text-muted small">Silakan masuk ke akun Anda</p>
                </div>

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ url('login') }}" id="loginForm" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-person text-muted"></i>
                            </span>
                            <input type="username" name="username"
                                class="form-control border-start-0 ps-0 @error('username') is-invalid @enderror"
                                id="username" value="{{ old('username') }}" />
                        </div>
                        @error('username')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-lock text-muted"></i>
                            </span>
                            <input type="password" name="password"
                                class="form-control border-start-0 border-end-0 ps-0 @error('password') is-invalid @enderror"
                                id="password" />
                            <button class="btn btn-outline-secondary border-start-0" type="button" id="togglePassword">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe" />
                            <label class="form-check-label text-muted" for="rememberMe">Ingat saya</label>
                        </div>
                        <a href="#" class="small text-decoration-none" id="forgotPassword">Lupa password?</a>
                    </div> --}}

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                    </button>
                </form>

                <div class="text-center mt-4">
                    <small class="text-muted">Belum punya akun?
                        <a href="{{ url('register') }}" class="fw-semibold text-decoration-none">Daftar sekarang</a>
                    </small>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <small class="text-muted">© {{ date('Y') }} PT Cahaya Fitri Mandiri Energi. All rights reserved.</small>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    </script>
</body>

</html>
