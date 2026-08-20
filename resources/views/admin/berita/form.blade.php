@extends('layouts.admin')

@section('title', $berita->exists ? 'Edit Berita' : 'Tambah Berita')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ $berita->exists ? route('admin.berita.update', $berita) : route('admin.berita.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($berita->exists) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Judul</label>
                        <input type="text" name="judul" value="{{ old('judul', $berita->judul) }}" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Ringkasan</label>
                        <textarea name="ringkasan" rows="2" class="form-control" maxlength="500">{{ old('ringkasan', $berita->ringkasan) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Konten</label>
                        <textarea name="konten" rows="10" class="form-control" required>{{ old('konten', $berita->konten) }}</textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', optional($berita->tanggal)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Status</label>
                        <select name="status" class="form-select">
                            <option value="published" @selected(old('status', $berita->status ?: 'published') === 'published')>Published</option>
                            <option value="draft" @selected(old('status', $berita->status) === 'draft')>Draft</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Foto</label>
                        @if ($berita->foto)
                            <img src="{{ asset('storage/'.$berita->foto) }}" class="w-100 rounded mb-2" style="max-height:140px;object-fit:cover">
                        @endif
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2 mt-2">
                <button class="btn fw-semibold" style="background:var(--sch-navy); color:#fff;"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
