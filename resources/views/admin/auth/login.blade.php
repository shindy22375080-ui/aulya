<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Perpustakaan Sekolah</title>
    @fonts
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body style="background: linear-gradient(135deg, var(--sch-navy-dark), var(--sch-navy) 60%, var(--sch-navy-light)); min-height:100vh;">
    <div class="container">
        <div class="card auth-card">
            <div class="auth-head">
                <i class="bi bi-mortarboard-fill"></i>
                <h4 class="fw-bold mt-2 mb-0">Admin Perpustakaan</h4>
                <p class="small opacity-75 mb-0">Masuk untuk mengelola sistem perpustakaan</p>
            </div>
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger py-2 small">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                <form method="POST" action="{{ route('admin.login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>
                    <button type="submit" class="btn w-100 fw-semibold" style="background:var(--sch-navy); color:#fff;">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                    </button>
                </form>
                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali ke website</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
