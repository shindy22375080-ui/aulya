@extends('layouts.admin')

@section('title', $kategori->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="card border-0 shadow-sm" style="max-width:600px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ $kategori->exists ? route('admin.kategori.update', $kategori) : route('admin.kategori.store') }}">
            @csrf
            @if ($kategori->exists) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button class="btn fw-semibold" style="background:var(--sch-navy); color:#fff;"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
