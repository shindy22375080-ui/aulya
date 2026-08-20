@extends('layouts.public')

@section('title', 'Katalog Buku')

@section('content')
<div class="container py-5">
    <div class="section-title"><span class="bar"></span><h2>Katalog Buku</h2></div>

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul, penulis, atau kode buku...">
        </div>
        <div class="col-md-4">
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn w-100 fw-semibold" style="background:var(--sch-navy); color:#fff;"><i class="bi bi-search"></i> Cari</button>
        </div>
    </form>

    <div class="row g-3">
        @forelse ($bukus as $buku)
            <div class="col-6 col-md-4 col-lg-3">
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
                            <div class="card-text author">{{ $buku->penulis ?? '-' }}</div>
                            <span class="badge mt-2 {{ $buku->stok > 0 ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $buku->stok > 0 ? 'Tersedia ('.$buku->stok.')' : 'Stok Habis' }}
                            </span>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>Buku tidak ditemukan.
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">{{ $bukus->links() }}</div>
</div>
@endsection
