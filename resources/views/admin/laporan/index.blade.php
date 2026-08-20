@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')
<ul class="nav nav-pills mb-3">
    @foreach (['buku' => 'Buku', 'anggota' => 'Anggota', 'peminjaman' => 'Peminjaman', 'pengembalian' => 'Pengembalian', 'denda' => 'Denda'] as $key => $label)
        <li class="nav-item">
            <a class="nav-link {{ $jenis === $key ? 'active' : '' }}"
               style="{{ $jenis === $key ? 'background:var(--sch-navy)' : '' }}"
               href="{{ route('admin.laporan.index', array_merge(request()->except('jenis'), ['jenis' => $key])) }}">{{ $label }}</a>
        </li>
    @endforeach
</ul>

@if (in_array($jenis, ['peminjaman', 'pengembalian', 'denda']))
<form method="GET" class="row g-2 mb-3">
    <input type="hidden" name="jenis" value="{{ $jenis }}">
    <div class="col-auto">
        <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm">
    </div>
    <div class="col-auto">
        <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm">
    </div>
    <div class="col-auto">
        <button class="btn btn-sm btn-outline-secondary">Filter</button>
    </div>
</form>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Laporan {{ ucfirst($jenis) }}</span>
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer me-1"></i>Cetak</button>
    </div>
    <div class="table-responsive">
        <table class="table table-admin align-middle mb-0">
            @if ($jenis === 'buku')
                <thead><tr><th>Kode</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Stok</th></tr></thead>
                <tbody>
                    @forelse ($data as $b)
                        <tr><td>{{ $b->kode_buku }}</td><td>{{ $b->judul }}</td><td>{{ $b->kategori->nama_kategori }}</td><td>{{ $b->penulis }}</td><td>{{ $b->stok }}</td></tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            @elseif ($jenis === 'anggota')
                <thead><tr><th>ID Anggota</th><th>Nama</th><th>Kelas</th><th>Total Peminjaman</th></tr></thead>
                <tbody>
                    @forelse ($data as $a)
                        <tr><td>{{ $a->id_anggota }}</td><td>{{ $a->nama }}</td><td>{{ $a->kelas }}</td><td>{{ $a->peminjaman_count }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            @elseif ($jenis === 'peminjaman')
                <thead><tr><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($data as $p)
                        @foreach ($p->detail as $d)
                            <tr>
                                <td>{{ $p->anggota->nama }}</td><td>{{ $d->buku->judul }}</td>
                                <td>{{ $p->tanggal_pinjam->translatedFormat('d M Y') }}</td>
                                <td>{{ $p->tanggal_jatuh_tempo->translatedFormat('d M Y') }}</td>
                                <td><span class="badge badge-status {{ $d->status }}">{{ ucfirst($d->status) }}</span></td>
                            </tr>
                        @endforeach
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            @elseif ($jenis === 'pengembalian')
                <thead><tr><th>Anggota</th><th>Buku</th><th>Tgl Kembali</th><th>Terlambat</th><th>Denda</th></tr></thead>
                <tbody>
                    @forelse ($data as $r)
                        <tr>
                            <td>{{ $r->peminjaman->anggota->nama }}</td><td>{{ $r->detailPeminjaman->buku->judul }}</td>
                            <td>{{ $r->tanggal_kembali->translatedFormat('d M Y') }}</td>
                            <td>{{ $r->terlambat_hari }} hari</td>
                            <td>Rp{{ number_format($r->denda, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            @else
                <thead><tr><th>Anggota</th><th>Buku</th><th>Tgl Kembali</th><th>Denda</th></tr></thead>
                <tbody>
                    @forelse ($data as $r)
                        <tr>
                            <td>{{ $r->peminjaman->anggota->nama }}</td><td>{{ $r->detailPeminjaman->buku->judul }}</td>
                            <td>{{ $r->tanggal_kembali->translatedFormat('d M Y') }}</td>
                            <td class="text-danger fw-semibold">Rp{{ number_format($r->denda, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada denda.</td></tr>
                    @endforelse
                </tbody>
            @endif
        </table>
    </div>
</div>
@endsection
