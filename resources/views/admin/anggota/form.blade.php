@extends('layouts.admin')

@section('title', $anggota->exists ? 'Edit Anggota' : 'Tambah Anggota')

@section('content')
<div class="card border-0 shadow-sm" style="max-width:720px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ $anggota->exists ? route('admin.anggota.update', $anggota) : route('admin.anggota.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($anggota->exists) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">ID Anggota</label>
                    <input type="text" name="id_anggota" value="{{ old('id_anggota', $anggota->id_anggota) }}" class="form-control" placeholder="AGT001" required autofocus>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">NIS</label>
                    <input type="text" name="nis" value="{{ old('nis', $anggota->nis) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama', $anggota->nama) }}" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Kelas</label>
                    <input type="text" name="kelas" value="{{ old('kelas', $anggota->kelas) }}" class="form-control" placeholder="VIII A">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select">
                        <option value="">-</option>
                        <option value="L" @selected(old('jenis_kelamin', $anggota->jenis_kelamin) === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('jenis_kelamin', $anggota->jenis_kelamin) === 'P')>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">No. HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $anggota->no_hp) }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Alamat</label>
                    <textarea name="alamat" rows="2" class="form-control">{{ old('alamat', $anggota->alamat) }}</textarea>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button class="btn fw-semibold" style="background:var(--sch-navy); color:#fff;"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                <a href="{{ route('admin.anggota.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
