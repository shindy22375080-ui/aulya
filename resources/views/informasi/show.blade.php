@extends('layouts.public')

@section('title', $informasi->judul)

@section('content')
<div class="container py-5">
    <nav class="small mb-3"><a href="{{ route('informasi.index') }}" class="text-decoration-none">Informasi</a> / <span class="text-muted">{{ Str::limit($informasi->judul, 40) }}</span></nav>
    <h2 class="fw-bold mb-3" style="color:var(--sch-navy-dark)">{{ $informasi->judul }}</h2>
    <div class="fs-6" style="white-space: pre-line;">{{ $informasi->konten }}</div>
</div>
@endsection
