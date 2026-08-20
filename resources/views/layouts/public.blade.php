<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $profil->nama_perpustakaan ?? 'Perpustakaan Sekolah')</title>
    <meta name="description" content="Perpustakaan digital sekolah — katalog buku, informasi, berita, dan layanan cek peminjaman & pengembalian.">
    @fonts
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-school sticky-top py-2">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-book-half me-1"></i>{{ $profil->nama_perpustakaan ?? 'Perpustakaan Sekolah' }}
                <small>{{ $profil->nama_sekolah ?? '' }}</small>
            </a>
            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('katalog.*') ? 'active' : '' }}" href="{{ route('katalog.index') }}">Katalog</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs(['tentang', 'informasi.*', 'berita.*', 'layanan.*', 'kontak']) ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Informasi
                        </a>
                        <ul class="dropdown-menu dropdown-menu-school">
                            <li><a class="dropdown-item" href="{{ route('tentang') }}">Tentang Perpustakaan</a></li>
                            <li><a class="dropdown-item" href="{{ route('informasi.index') }}">Informasi</a></li>
                            <li><a class="dropdown-item" href="{{ route('berita.index') }}">Berita &amp; Kegiatan</a></li>
                            <li><a class="dropdown-item" href="{{ route('layanan.index') }}">Layanan</a></li>
                            <li><a class="dropdown-item" href="{{ route('kontak') }}">Kontak</a></li>
                        </ul>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-sm fw-semibold text-nowrap" style="background:var(--sch-gold); color:var(--sch-navy-dark);" href="{{ route('cek-peminjaman.index') }}">
                            <i class="bi bi-search me-1"></i>Cek Peminjaman
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link small text-nowrap" href="{{ route('admin.login') }}"><i class="bi bi-box-arrow-in-right me-1"></i>Login Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @if (session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="container mt-3">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer-school">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h6><i class="bi bi-book-half me-1"></i>{{ $profil->nama_perpustakaan ?? 'Perpustakaan Sekolah' }}</h6>
                    <p class="small mb-0">{{ $profil->nama_sekolah ?? '' }}</p>
                    <p class="small">{{ $profil->alamat ?? '' }}</p>
                </div>
                <div class="col-md-4">
                    <h6>Tautan</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-1">
                        <li><a href="{{ route('tentang') }}">Tentang</a></li>
                        <li><a href="{{ route('informasi.index') }}">Informasi</a></li>
                        <li><a href="{{ route('berita.index') }}">Berita</a></li>
                        <li><a href="{{ route('katalog.index') }}">Katalog Buku</a></li>
                        <li><a href="{{ route('layanan.index') }}">Layanan</a></li>
                        <li><a href="{{ route('cek-peminjaman.index') }}">Cek Peminjaman &amp; Pengembalian</a></li>
                        <li><a href="{{ route('admin.login') }}">Login Admin</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6>Kontak</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-1">
                        <li><i class="bi bi-telephone me-1"></i>{{ $profil->telepon ?? '-' }}</li>
                        <li><i class="bi bi-envelope me-1"></i>{{ $profil->email ?? '-' }}</li>
                        <li><i class="bi bi-clock me-1"></i>{{ $profil->jam_operasional ?? '-' }}</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-3">
            <p class="small text-center mb-0">&copy; {{ date('Y') }} {{ $profil->nama_perpustakaan ?? 'Perpustakaan Sekolah' }}. Seluruh hak cipta dilindungi.</p>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
