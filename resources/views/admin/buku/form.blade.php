@extends('layouts.admin')

@section('title', $buku->exists ? 'Edit Buku' : 'Tambah Buku')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ $buku->exists ? route('admin.buku.update', $buku) : route('admin.buku.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($buku->exists) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-8">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Kode Buku</label>
                            <input type="text" name="kode_buku" value="{{ old('kode_buku', $buku->kode_buku) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">ISBN</label>
                            <input type="text" name="isbn" value="{{ old('isbn', $buku->isbn) }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Judul Buku</label>
                            <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}" class="form-control" required autofocus>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Kategori</label>
                            <select name="kategori_id" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategoris as $k)
                                    <option value="{{ $k->id }}" @selected(old('kategori_id', $buku->kategori_id) == $k->id)>{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="tersedia" @selected(old('status', $buku->status ?: 'tersedia') === 'tersedia')>Tersedia</option>
                                <option value="nonaktif" @selected(old('status', $buku->status) === 'nonaktif')>Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Penulis</label>
                            <input type="text" name="penulis" value="{{ old('penulis', $buku->penulis) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Penerbit</label>
                            <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Rak</label>
                            <input type="text" name="rak" value="{{ old('rak', $buku->rak) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Stok</label>
                            <input type="number" name="stok" min="0" value="{{ old('stok', $buku->stok ?? 0) }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Deskripsi</label>
                            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Cover Buku</label>
                    <div class="cover-wrap rounded-3 border mb-2" style="aspect-ratio:3/4;">
                        @if ($buku->cover)
                            <img src="{{ asset('storage/'.$buku->cover) }}" class="w-100 h-100" style="object-fit:cover">
                        @else
                            <i class="bi bi-book"></i>
                        @endif
                    </div>
                    <input type="file" name="cover" class="form-control" accept="image/*">
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button class="btn fw-semibold" style="background:var(--sch-navy); color:#fff;"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                <a href="{{ route('admin.buku.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
