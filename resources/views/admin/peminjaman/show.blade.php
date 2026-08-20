@extends('layouts.admin')

@section('title', 'Detail Peminjaman #'.$peminjaman->id)

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-4">
        <div class="row">
            <div class="col-sm-3"><div class="small text-muted">Anggota</div><div class="fw-semibold">{{ $peminjaman->anggota->nama }}</div></div>
            <div class="col-sm-3"><div class="small text-muted">ID Anggota</div><div class="fw-semibold">{{ $peminjaman->anggota->id_anggota }}</div></div>
            <div class="col-sm-3"><div class="small text-muted">Tgl Pinjam</div><div class="fw-semibold">{{ $peminjaman->tanggal_pinjam->translatedFormat('d M Y') }}</div></div>
            <div class="col-sm-3"><div class="small text-muted">Jatuh Tempo</div><div class="fw-semibold">{{ $peminjaman->tanggal_jatuh_tempo->translatedFormat('d M Y') }}</div></div>
        </div>
        <div class="mt-2">
            @if ($peminjaman->status === 'selesai')
                <span class="badge badge-status dikembalikan">Selesai</span>
            @else
                <span class="badge badge-status dipinjam">Berjalan</span>
            @endif
            <span class="small text-muted ms-2">Dicatat oleh {{ $peminjaman->user->name ?? '-' }}</span>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Daftar Buku</div>
    <div class="table-responsive">
        <table class="table table-admin align-middle mb-0">
            <thead><tr><th>Buku</th><th>Jumlah</th><th>Status</th><th>Tgl Kembali</th><th>Denda</th></tr></thead>
            <tbody>
                @foreach ($peminjaman->detail as $d)
                    <tr>
                        <td>{{ $d->buku->judul }}</td>
                        <td>{{ $d->jumlah }}</td>
                        <td><span class="badge badge-status {{ $d->status }}">{{ ucfirst($d->status) }}</span></td>
                        <td>{{ $d->pengembalian?->tanggal_kembali?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td>{{ $d->pengembalian ? 'Rp'.number_format($d->pengembalian->denda, 0, ',', '.') : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<a href="{{ route('admin.peminjaman.index') }}" class="btn btn-outline-secondary mt-3"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
@endsection
