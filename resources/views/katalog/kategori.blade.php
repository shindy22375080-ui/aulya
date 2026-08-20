@extends('layouts.public')

@section('title', $kategori->nama_kategori)

@section('content')
<div class="container py-5">
    <nav class="small mb-2"><a href="{{ route('katalog.index') }}" class="text-decoration-none">Katalog</a> / <span class="text-muted">{{ $kategori->nama_kategori }}</span></nav>
    <div class="section-title"><span class="bar"></span><h2>Kategori: {{ $kategori->nama_kategori }}</h2></div>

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
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">Belum ada buku di kategori ini.</div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">{{ $bukus->links() }}</div>
</div>
@endsection
