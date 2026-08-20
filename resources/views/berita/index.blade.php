@extends('layouts.public')

@section('title', 'Berita & Kegiatan')

@section('content')
<div class="container py-5">
    <div class="section-title"><span class="bar"></span><h2>Berita &amp; Kegiatan</h2></div>
    <div class="row g-3">
        @forelse ($beritas as $berita)
            <div class="col-md-4">
                <a href="{{ route('berita.show', $berita) }}" class="text-decoration-none">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="ratio ratio-16x9 bg-light overflow-hidden">
                            @if ($berita->foto)
                                <img src="{{ asset('storage/'.$berita->foto) }}" class="w-100 h-100" style="object-fit:cover" alt="">
                            @else
                                <div class="d-flex align-items-center justify-content-center"><i class="bi bi-newspaper fs-1 text-secondary"></i></div>
                            @endif
                        </div>
                        <div class="card-body">
                            <div class="small text-muted mb-1">{{ $berita->tanggal?->translatedFormat('d F Y') }}</div>
                            <h6 class="fw-semibold" style="color:var(--sch-navy-dark)">{{ $berita->judul }}</h6>
                            <p class="small text-muted mb-0">{{ Str::limit($berita->ringkasan, 100) }}</p>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">Belum ada berita.</div>
        @endforelse
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $beritas->links() }}</div>
</div>
@endsection
