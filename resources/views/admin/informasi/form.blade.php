@extends('layouts.admin')

@section('title', $informasi->exists ? 'Edit Informasi' : 'Tambah Informasi')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ $informasi->exists ? route('admin.informasi.update', $informasi) : route('admin.informasi.store') }}">
            @csrf
            @if ($informasi->exists) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label fw-semibold small">Judul</label>
                <input type="text" name="judul" value="{{ old('judul', $informasi->judul) }}" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Konten</label>
                <textarea name="konten" rows="8" class="form-control" required>{{ old('konten', $informasi->konten) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Status</label>
                <select name="status" class="form-select" style="max-width:220px;">
                    <option value="published" @selected(old('status', $informasi->status ?: 'published') === 'published')>Published</option>
                    <option value="draft" @selected(old('status', $informasi->status) === 'draft')>Draft</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button class="btn fw-semibold" style="background:var(--sch-navy); color:#fff;"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                <a href="{{ route('admin.informasi.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
