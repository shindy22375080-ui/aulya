@extends('layouts.admin')

@section('title', $layanan->exists ? 'Edit Layanan' : 'Tambah Layanan')

@section('content')
<div class="card border-0 shadow-sm" style="max-width:600px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ $layanan->exists ? route('admin.layanan.update', $layanan) : route('admin.layanan.store') }}">
            @csrf
            @if ($layanan->exists) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama Layanan</label>
                <input type="text" name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Icon (Bootstrap Icons class)</label>
                <input type="text" name="icon" value="{{ old('icon', $layanan->icon) }}" class="form-control" placeholder="bi-journal-bookmark">
                <div class="form-text">Lihat referensi di <a href="https://icons.getbootstrap.com" target="_blank">icons.getbootstrap.com</a>, contoh: bi-book, bi-people.</div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button class="btn fw-semibold" style="background:var(--sch-navy); color:#fff;"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
