@extends('layouts.public')

@section('title', 'Layanan Perpustakaan')

@section('content')
<div class="container py-5">
    <div class="section-title"><span class="bar"></span><h2>Layanan Perpustakaan</h2></div>
    <div class="row g-3">
        @forelse ($layanans as $item)
            <div class="col-sm-6 col-lg-3">
                <div class="p-4 h-100 rounded-4 border bg-white text-center">
                    <i class="bi {{ $item->icon ?: 'bi-check-circle' }} fs-1 mb-2" style="color:var(--sch-navy)"></i>
                    <h6 class="fw-semibold mb-1">{{ $item->nama_layanan }}</h6>
                    <p class="small text-muted mb-0">{{ $item->deskripsi }}</p>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">Belum ada data layanan.</div>
        @endforelse
    </div>
</div>
@endsection
