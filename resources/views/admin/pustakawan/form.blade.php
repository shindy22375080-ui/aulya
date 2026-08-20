@extends('layouts.admin')

@section('title', $pustakawan->exists ? 'Edit Pustakawan' : 'Tambah Pustakawan')

@section('content')
<div class="card border-0 shadow-sm" style="max-width:600px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ $pustakawan->exists ? route('admin.pustakawan.update', $pustakawan) : route('admin.pustakawan.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($pustakawan->exists) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama</label>
                <input type="text" name="nama" value="{{ old('nama', $pustakawan->nama) }}" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Jabatan</label>
                <input type="text" name="jabatan" value="{{ old('jabatan', $pustakawan->jabatan) }}" class="form-control" placeholder="Kepala Perpustakaan">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">No. HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $pustakawan->no_hp) }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Alamat</label>
                <textarea name="alamat" rows="2" class="form-control">{{ old('alamat', $pustakawan->alamat) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Foto</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
            </div>
            <div class="d-flex gap-2">
                <button class="btn fw-semibold" style="background:var(--sch-navy); color:#fff;"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                <a href="{{ route('admin.pustakawan.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
