@extends('layouts.admin')

@section('title', 'Detail Buku')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="cover-wrap rounded-3 border" style="aspect-ratio:3/4;">
                    @if ($buku->cover)
                        <img src="{{ asset('storage/'.$buku->cover) }}" class="w-100 h-100" style="object-fit:cover">
                    @else
                        <i class="bi bi-book"></i>
                    @endif
                </div>
            </div>
            <div class="col-md-9">
                <span class="badge mb-2" style="background:var(--sch-navy)">{{ $buku->kategori->nama_kategori }}</span>
                <h4 class="fw-bold">{{ $buku->judul }}</h4>
                <p class="text-muted">{{ $buku->penulis }}</p>
                <div class="row g-3">
                    <div class="col-sm-4"><div class="small text-muted">Kode Buku</div><div class="fw-semibold">{{ $buku->kode_buku }}</div></div>
                    <div class="col-sm-4"><div class="small text-muted">ISBN</div><div class="fw-semibold">{{ $buku->isbn ?? '-' }}</div></div>
                    <div class="col-sm-4"><div class="small text-muted">Stok</div><div class="fw-semibold">{{ $buku->stok }}</div></div>
                    <div class="col-sm-4"><div class="small text-muted">Penerbit</div><div class="fw-semibold">{{ $buku->penerbit ?? '-' }}</div></div>
                    <div class="col-sm-4"><div class="small text-muted">Tahun</div><div class="fw-semibold">{{ $buku->tahun_terbit ?? '-' }}</div></div>
                    <div class="col-sm-4"><div class="small text-muted">Rak</div><div class="fw-semibold">{{ $buku->rak ?? '-' }}</div></div>
                </div>
                @if ($buku->deskripsi)
                    <p class="mt-3">{{ $buku->deskripsi }}</p>
                @endif
                <a href="{{ route('admin.buku.edit', $buku) }}" class="btn btn-sm fw-semibold mt-2" style="background:var(--sch-navy); color:#fff;"><i class="bi bi-pencil me-1"></i>Edit</a>
                <a href="{{ route('admin.buku.index') }}" class="btn btn-sm btn-outline-secondary mt-2">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
