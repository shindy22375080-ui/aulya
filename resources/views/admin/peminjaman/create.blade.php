@extends('layouts.admin')

@section('title', 'Peminjaman Baru')

@section('content')
<div class="card border-0 shadow-sm mb-3" style="max-width:520px;">
    <div class="card-body p-4">
        <h6 class="fw-semibold mb-3"><i class="bi bi-search me-1"></i>Cari Anggota</h6>
        <form method="POST" action="{{ route('admin.peminjaman.cari-anggota') }}" class="d-flex gap-2">
            @csrf
            <input type="text" name="id_anggota" value="{{ request('anggota') }}" class="form-control" placeholder="Masukkan ID Anggota / NIS" required autofocus>
            <button class="btn fw-semibold" style="background:var(--sch-navy); color:#fff;">Cari</button>
        </form>
        @if ($notFound)
            <div class="text-danger small mt-2"><i class="bi bi-exclamation-triangle me-1"></i>Anggota tidak ditemukan.</div>
        @endif
    </div>
</div>

@if ($anggota)
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body p-4">
            <div class="row mb-3">
                <div class="col-sm-4"><div class="small text-muted">Nama</div><div class="fw-semibold">{{ $anggota->nama }}</div></div>
                <div class="col-sm-4"><div class="small text-muted">ID Anggota</div><div class="fw-semibold">{{ $anggota->id_anggota }}</div></div>
                <div class="col-sm-4"><div class="small text-muted">Kelas</div><div class="fw-semibold">{{ $anggota->kelas ?? '-' }}</div></div>
            </div>

            @if ($anggota->peminjaman->count())
                <div class="alert alert-warning small py-2 mb-3">
                    <i class="bi bi-info-circle me-1"></i>Anggota ini masih memiliki {{ $anggota->peminjaman->count() }} peminjaman aktif.
                </div>
            @endif

            <form method="POST" action="{{ route('admin.peminjaman.store') }}">
                @csrf
                <input type="hidden" name="anggota_id" value="{{ $anggota->id }}">

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', now()->format('Y-m-d')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Tanggal Kembali (Jatuh Tempo)</label>
                        <input type="date" name="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo', now()->addDays($profil->lama_pinjam_hari)->format('Y-m-d')) }}" class="form-control" required>
                    </div>
                </div>

                <label class="form-label fw-semibold small">Pilih Buku</label>
                <div id="bukuRows">
                    <div class="row g-2 mb-2 buku-row">
                        <div class="col-7">
                            <select name="buku_id[]" class="form-select" required>
                                <option value="">-- Pilih Buku --</option>
                                @foreach ($bukus as $b)
                                    <option value="{{ $b->id }}">{{ $b->judul }} (stok: {{ $b->stok }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-3">
                            <input type="number" name="jumlah[]" value="1" min="1" class="form-control" placeholder="Jumlah" required>
                        </div>
                        <div class="col-2">
                            <button type="button" class="btn btn-outline-danger w-100 btn-remove-row"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                </div>
                <button type="button" id="btnTambahBaris" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-plus-lg me-1"></i>Tambah Buku</button>

                @if ($bukus->isEmpty())
                    <div class="alert alert-secondary small">Tidak ada buku dengan stok tersedia saat ini.</div>
                @endif

                <div class="d-flex gap-2">
                    <button class="btn fw-semibold" style="background:var(--sch-navy); color:#fff;" {{ $bukus->isEmpty() ? 'disabled' : '' }}>
                        <i class="bi bi-check-lg me-1"></i>Simpan Peminjaman
                    </button>
                    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const rows = document.getElementById('bukuRows');
    const btnAdd = document.getElementById('btnTambahBaris');

    btnAdd?.addEventListener('click', () => {
        const clone = rows.firstElementChild.cloneNode(true);
        clone.querySelector('select').selectedIndex = 0;
        clone.querySelector('input').value = 1;
        rows.appendChild(clone);
    });

    rows?.addEventListener('click', (e) => {
        if (e.target.closest('.btn-remove-row') && rows.children.length > 1) {
            e.target.closest('.buku-row').remove();
        }
    });
});
</script>
@endpush
