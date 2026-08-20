<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Admin Perpustakaan</title>
    @fonts
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-light">
    @php($profilAdmin = \App\Models\ProfilPerpustakaan::current())
    <div class="admin-wrapper">
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="brand">
                <i class="bi bi-mortarboard-fill"></i>
                <div>
                    Perpustakaan
                    <small>{{ $profilAdmin->nama_sekolah ?? 'Panel Admin' }}</small>
                </div>
            </div>
            <nav class="pb-4">
                <div class="nav-section-label">Menu Utama</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                <div class="nav-section-label">Master Data</div>
                <a href="{{ route('admin.buku.index') }}" class="nav-link {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-bookmark"></i> Buku
                </a>
                <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> Kategori Buku
                </a>
                <a href="{{ route('admin.anggota.index') }}" class="nav-link {{ request()->routeIs('admin.anggota.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Anggota
                </a>
                <a href="{{ route('admin.pustakawan.index') }}" class="nav-link {{ request()->routeIs('admin.pustakawan.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> Pustakawan
                </a>

                <div class="nav-section-label">Transaksi</div>
                <a href="{{ route('admin.peminjaman.index') }}" class="nav-link {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                    <i class="bi bi-box-arrow-right"></i> Peminjaman
                </a>
                <a href="{{ route('admin.pengembalian.index') }}" class="nav-link {{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}">
                    <i class="bi bi-box-arrow-in-left"></i> Pengembalian
                </a>

                <div class="nav-section-label">Konten Website</div>
                <a href="{{ route('admin.berita.index') }}" class="nav-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                    <i class="bi bi-newspaper"></i> Berita
                </a>
                <a href="{{ route('admin.informasi.index') }}" class="nav-link {{ request()->routeIs('admin.informasi.*') ? 'active' : '' }}">
                    <i class="bi bi-info-circle"></i> Informasi
                </a>
                <a href="{{ route('admin.layanan.index') }}" class="nav-link {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i> Layanan
                </a>

                <div class="nav-section-label">Laporan &amp; Pengaturan</div>
                <a href="{{ route('admin.laporan.index') }}" class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                </a>
                <a href="{{ route('admin.profil.edit') }}" class="nav-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
                    <i class="bi bi-building"></i> Profil Perpustakaan
                </a>
                <a href="{{ route('admin.akun.edit') }}" class="nav-link {{ request()->routeIs('admin.akun.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> Akun Saya
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </button>
                </form>
            </nav>
        </aside>
        <div class="admin-backdrop" id="adminBackdrop"></div>

        <div class="admin-content">
            <div class="admin-topbar">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-outline-secondary d-lg-none" id="adminSidebarToggle">
                        <i class="bi bi-list"></i>
                    </button>
                    <h5 class="mb-0 fw-semibold text-navy" style="color:var(--sch-navy-dark)">@yield('title', 'Dashboard')</h5>
                </div>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light d-flex align-items-center gap-2 border" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5" style="color:var(--sch-navy)"></i>
                        <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('admin.akun.edit') }}"><i class="bi bi-person-gear me-2"></i>Akun Saya</a></li>
                        <li><a class="dropdown-item" href="{{ route('home') }}" target="_blank"><i class="bi bi-globe me-2"></i>Lihat Website</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-left me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="admin-main">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-1"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong><i class="bi bi-exclamation-triangle me-1"></i>Terjadi kesalahan:</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
