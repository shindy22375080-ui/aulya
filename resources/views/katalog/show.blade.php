@extends('layouts.public')

@section('title', $buku->judul)

@section('content')
<div class="container py-5">
    <nav class="small mb-3">
        <a href="{{ route('katalog.index') }}" class="text-decoration-none">Katalog</a> /
        <a href="{{ route('katalog.kategori', $buku->kategori) }}" class="text-decoration-none">{{ $buku->kategori->nama_kategori }}</a> /
        <span class="text-muted">{{ Str::limit($buku->judul, 40) }}</span>
    </nav>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="cover-wrap rounded-4 border" style="aspect-ratio:3/4;">
                @if ($buku->cover)
                    <img src="{{ asset('storage/'.$buku->cover) }}" alt="{{ $buku->judul }}" class="rounded-4">
                @else
                    <i class="bi bi-book" style="font-size:4rem;"></i>
                @endif
            </div>
        </div>
        <div class="col-md-8">
            <span class="badge mb-2" style="background:var(--sch-navy)">{{ $buku->kategori->nama_kategori }}</span>
            <h2 class="fw-bold" style="color:var(--sch-navy-dark)">{{ $buku->judul }}</h2>
            <p class="text-muted mb-3">oleh {{ $buku->penulis ?? '-' }}</p>

            <span class="badge fs-6 mb-3 {{ $buku->stok > 0 ? 'text-bg-success' : 'text-bg-secondary' }}">
                <i class="bi {{ $buku->stok > 0 ? 'bi-check-circle' : 'bi-x-circle' }} me-1"></i>
                {{ $buku->stok > 0 ? 'Tersedia · '.$buku->stok.' eksemplar' : 'Stok Habis' }}
            </span>

            <div class="row g-3 mb-3">
                <div class="col-sm-4"><div class="small text-muted">Penerbit</div><div class="fw-semibold">{{ $buku->penerbit ?? '-' }}</div></div>
                <div class="col-sm-4"><div class="small text-muted">Tahun Terbit</div><div class="fw-semibold">{{ $buku->tahun_terbit ?? '-' }}</div></div>
                <div class="col-sm-4"><div class="small text-muted">Rak</div><div class="fw-semibold">{{ $buku->rak ?? '-' }}</div></div>
                <div class="col-sm-4"><div class="small text-muted">Kode Buku</div><div class="fw-semibold">{{ $buku->kode_buku }}</div></div>
                <div class="col-sm-4"><div class="small text-muted">ISBN</div><div class="fw-semibold">{{ $buku->isbn ?? '-' }}</div></div>
            </div>

            @if ($buku->deskripsi)
                <h6 class="fw-semibold">Deskripsi</h6>
                <p class="text-muted">{{ $buku->deskripsi }}</p>
            @endif
        </div>
    </div>

    @if ($terkait->count())
    <div class="mt-5">
        <div class="section-title"><span class="bar"></span><h2>Buku Terkait</h2></div>
        <div class="row g-3">
            @foreach ($terkait as $t)
                <div class="col-6 col-md-3">
                    <a href="{{ route('katalog.show', $t) }}" class="text-decoration-none">
                        <div class="book-card">
                            <div class="cover-wrap">
                                @if ($t->cover)
                                    <img src="{{ asset('storage/'.$t->cover) }}" alt="{{ $t->judul }}">
                                @else
                                    <i class="bi bi-book"></i>
                                @endif
                            </div>
                            <div class="card-body">
                                <div class="card-title">{{ Str::limit($t->judul, 40) }}</div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
