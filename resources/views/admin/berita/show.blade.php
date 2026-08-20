@extends('layouts.admin')

@section('title', $berita->judul)

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        @if ($berita->foto)
            <img src="{{ asset('storage/'.$berita->foto) }}" class="w-100 rounded mb-3" style="max-height:280px;object-fit:cover">
        @endif
        <div class="small text-muted mb-2">{{ $berita->tanggal?->translatedFormat('d F Y') }}</div>
        <h4 class="fw-bold">{{ $berita->judul }}</h4>
        <div style="white-space: pre-line;">{{ $berita->konten }}</div>
        <a href="{{ route('admin.berita.edit', $berita) }}" class="btn btn-sm fw-semibold mt-3" style="background:var(--sch-navy); color:#fff;"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('admin.berita.index') }}" class="btn btn-sm btn-outline-secondary mt-3">Kembali</a>
    </div>
</div>
@endsection
