@extends('layouts.public')

@section('title', 'Informasi')

@section('content')
<div class="container py-5">
    <div class="section-title"><span class="bar"></span><h2>Informasi</h2></div>
    <div class="d-flex flex-column gap-3">
        @forelse ($informasis as $info)
            <a href="{{ route('informasi.show', $info) }}" class="text-decoration-none">
                <div class="p-4 rounded-4 bg-white border">
                    <h6 class="fw-semibold mb-1" style="color:var(--sch-navy-dark)"><i class="bi bi-info-circle me-2"></i>{{ $info->judul }}</h6>
                    <p class="small text-muted mb-0">{{ Str::limit(strip_tags($info->konten), 140) }}</p>
                </div>
            </a>
        @empty
            <div class="text-center text-muted py-5">Belum ada informasi.</div>
        @endforelse
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $informasis->links() }}</div>
</div>
@endsection
