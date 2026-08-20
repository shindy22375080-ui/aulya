@extends('layouts.public')

@section('title', $profil->nama_perpustakaan)

@section('content')
    <section class="hero-perpus">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge badge-gold rounded-pill px-3 py-2 mb-3"><i class="bi bi-mortarboard-fill me-1"></i>{{ $profil->nama_sekolah }}</span>
                    <h1 class="display-6 fw-bold mb-3">{{ $profil->nama_perpustakaan }}</h1>
                    <p class="lead mb-0" style="max-width: 620px;">{{ $profil->sambutan }}</p>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="row g-3 justify-content-center position-relative" style="margin-top: -2.25rem; z-index: 1;">
            <div class="col-6 col-md-3">
                <div class="stat-pill"><div class="num">{{ $totalBuku }}</div><div class="lbl">Koleksi Buku</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-pill"><div class="num">{{ $totalJudul }}</div><div class="lbl">Judul Buku</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-pill"><div class="num">{{ $totalKategori }}</div><div class="lbl">Kategori</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-pill"><div class="num"><i class="bi bi-clock"></i></div><div class="lbl">{{ $profil->jam_operasional }}</div></div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="cta-check">
            <div class="row align-items-center g-4">
                <div class="col-md-2 text-center">
                    <i class="bi bi-search cta-check-icon"></i>
                </div>
                <div class="col-md-7">
                    <h2 class="h4 fw-bold mb-2">Cek Peminjaman &amp; Pengembalian Buku</h2>
                    <p class="text-muted mb-0">Masukkan ID Anggota atau NIS untuk melihat buku yang sedang dipinjam, batas waktu pengembalian, dan status pengembaliannya. Tidak perlu login.</p>
                </div>
                <div class="col-md-3 text-md-end">
                    <a href="{{ route('cek-peminjaman.index') }}" class="btn btn-lg fw-semibold w-100" style="background:var(--sch-gold); color:var(--sch-navy-dark);">
                        Cek Sekarang <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="section-title"><span class="bar"></span><h2>Tentang Perpustakaan</h2></div>
                <p class="text-muted">{{ $profil->sambutan }}</p>
                <a href="{{ route('tentang') }}" class="small fw-semibold text-decoration-none">Selengkapnya tentang kami <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="col-lg-5">
                <div class="info-block mb-2">
                    <i class="bi bi-geo-alt"></i>
                    <div>
                        <div class="small text-muted">Alamat</div>
                        <div class="fw-semibold">{{ $profil->alamat }}</div>
                    </div>
                </div>
                <div class="info-block mb-2">
                    <i class="bi bi-telephone"></i>
                    <div>
                        <div class="small text-muted">Telepon / Email</div>
                        <div class="fw-semibold">{{ $profil->telepon }} &middot; {{ $profil->email }}</div>
                    </div>
                </div>
                <a href="{{ route('kontak') }}" class="small fw-semibold text-decoration-none">Lihat halaman kontak <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    @if ($layanan->count())
    <div class="container mt-5">
        <div class="section-title"><span class="bar"></span><h2>Layanan Perpustakaan</h2></div>
        <div class="row g-3">
            @foreach ($layanan as $item)
                <div class="col-sm-6 col-lg-3">
                    <div class="p-4 h-100 rounded-4 border bg-white text-center">
                        <i class="bi {{ $item->icon ?: 'bi-check-circle' }} fs-1 mb-2" style="color:var(--sch-navy)"></i>
                        <h6 class="fw-semibold mb-1">{{ $item->nama_layanan }}</h6>
                        <p class="small text-muted mb-0">{{ $item->deskripsi }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="section-title mb-0"><span class="bar"></span><h2>Buku Terbaru</h2></div>
            <a href="{{ route('katalog.index') }}" class="small fw-semibold">Lihat semua <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3 mt-1">
            @forelse ($bukuTerbaru as $buku)
                <div class="col-6 col-md-3">
                    <a href="{{ route('katalog.show', $buku) }}" class="text-decoration-none">
                        <div class="book-card">
                            <div class="cover-wrap">
                                @if ($buku->cover)
                                    <img src="{{ asset('storage/'.$buku->cover) }}" alt="{{ $buku->judul }}">
                                @else
                                    <i class="bi bi-book"></i>
                                @endif
                            </div>
                            <div class="card-body">
                                <div class="card-title">{{ Str::limit($buku->judul, 40) }}</div>
                                <div class="card-text author">{{ $buku->penulis ?? $buku->kategori->nama_kategori }}</div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <p class="text-muted">Belum ada buku.</p>
            @endforelse
        </div>
    </div>

    <div class="container mt-5">
        <div class="row g-4">
            @if ($informasiTerbaru->count())
            <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="section-title mb-0"><span class="bar"></span><h2>Informasi</h2></div>
                    <a href="{{ route('informasi.index') }}" class="small fw-semibold">Lihat semua <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="d-flex flex-column gap-2 mt-2">
                    @foreach ($informasiTerbaru as $info)
                        <a href="{{ route('informasi.show', $info) }}" class="text-decoration-none">
                            <div class="p-3 rounded-3 bg-white border">
                                <h6 class="fw-semibold mb-1" style="color:var(--sch-navy-dark)"><i class="bi bi-info-circle me-2"></i>{{ $info->judul }}</h6>
                                <p class="small text-muted mb-0">{{ Str::limit(strip_tags($info->konten), 90) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            @if ($beritaTerbaru->count())
            <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="section-title mb-0"><span class="bar"></span><h2>Berita &amp; Kegiatan</h2></div>
                    <a href="{{ route('berita.index') }}" class="small fw-semibold">Lihat semua <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="d-flex flex-column gap-2 mt-2">
                    @foreach ($beritaTerbaru as $berita)
                        <a href="{{ route('berita.show', $berita) }}" class="text-decoration-none">
                            <div class="p-3 rounded-3 bg-white border">
                                <div class="small text-muted mb-1">{{ $berita->tanggal?->translatedFormat('d F Y') }}</div>
                                <h6 class="fw-semibold mb-1" style="color:var(--sch-navy-dark)">{{ $berita->judul }}</h6>
                                <p class="small text-muted mb-0">{{ Str::limit($berita->ringkasan, 90) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    <div class="container my-5"></div>
@endsection
