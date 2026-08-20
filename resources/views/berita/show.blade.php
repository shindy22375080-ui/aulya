@extends('layouts.public')

@section('title', $berita->judul)

@section('content')
<div class="container py-5">
    <nav class="small mb-3"><a href="{{ route('berita.index') }}" class="text-decoration-none">Berita</a> / <span class="text-muted">{{ Str::limit($berita->judul, 40) }}</span></nav>

    <div class="row">
        <div class="col-lg-8">
            @if ($berita->foto)
                <img src="{{ asset('storage/'.$berita->foto) }}" class="w-100 rounded-4 mb-3" style="max-height:380px;object-fit:cover" alt="">
            @endif
            <div class="small text-muted mb-2"><i class="bi bi-calendar3 me-1"></i>{{ $berita->tanggal?->translatedFormat('d F Y') }}</div>
            <h2 class="fw-bold mb-3" style="color:var(--sch-navy-dark)">{{ $berita->judul }}</h2>
            <div class="fs-6" style="white-space: pre-line;">{{ $berita->konten }}</div>
        </div>
        <div class="col-lg-4">
            @if ($lainnya->count())
                <h6 class="fw-semibold mb-3">Berita Lainnya</h6>
                @foreach ($lainnya as $l)
                    <a href="{{ route('berita.show', $l) }}" class="d-block text-decoration-none mb-3">
                        <div class="small text-muted">{{ $l->tanggal?->translatedFormat('d F Y') }}</div>
                        <div class="fw-semibold" style="color:var(--sch-navy-dark)">{{ Str::limit($l->judul, 60) }}</div>
                    </a>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection
