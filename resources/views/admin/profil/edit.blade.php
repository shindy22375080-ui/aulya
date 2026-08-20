@extends('layouts.admin')

@section('title', 'Profil Perpustakaan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.profil.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Nama Perpustakaan</label>
                    <input type="text" name="nama_perpustakaan" value="{{ old('nama_perpustakaan', $profil->nama_perpustakaan) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Nama Sekolah</label>
                    <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah', $profil->nama_sekolah) }}" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Sambutan</label>
                    <textarea name="sambutan" rows="3" class="form-control">{{ old('sambutan', $profil->sambutan) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Alamat</label>
                    <textarea name="alamat" rows="2" class="form-control">{{ old('alamat', $profil->alamat) }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Telepon</label>
                    <input type="text" name="telepon" value="{{ old('telepon', $profil->telepon) }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Email</label>
                    <input type="email" name="email" value="{{ old('email', $profil->email) }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Jam Operasional</label>
                    <input type="text" name="jam_operasional" value="{{ old('jam_operasional', $profil->jam_operasional) }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Lama Peminjaman (hari)</label>
                    <input type="number" name="lama_pinjam_hari" min="1" value="{{ old('lama_pinjam_hari', $profil->lama_pinjam_hari) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Denda per Hari (Rp)</label>
                    <input type="number" name="denda_per_hari" min="0" value="{{ old('denda_per_hari', $profil->denda_per_hari) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Logo</label>
                    @if ($profil->logo)<img src="{{ asset('storage/'.$profil->logo) }}" class="d-block mb-2" style="height:60px;">@endif
                    <input type="file" name="logo" class="form-control" accept="image/*">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Banner</label>
                    @if ($profil->banner)<img src="{{ asset('storage/'.$profil->banner) }}" class="d-block mb-2" style="height:60px;">@endif
                    <input type="file" name="banner" class="form-control" accept="image/*">
                </div>
            </div>
            <button class="btn fw-semibold mt-4" style="background:var(--sch-navy); color:#fff;"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
