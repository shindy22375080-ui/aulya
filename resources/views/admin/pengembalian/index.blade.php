@extends('layouts.admin')

@section('title', 'Pengembalian Buku')

@section('content')
<div class="card border-0 shadow-sm mb-3" style="max-width:520px;">
    <div class="card-body p-4">
        <h6 class="fw-semibold mb-3"><i class="bi bi-search me-1"></i>Cari Anggota</h6>
        <form method="POST" action="{{ route('admin.pengembalian.cari-anggota') }}" class="d-flex gap-2">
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
            <div class="row">
                <div class="col-sm-4"><div class="small text-muted">Nama</div><div class="fw-semibold">{{ $anggota->nama }}</div></div>
                <div class="col-sm-4"><div class="small text-muted">ID Anggota</div><div class="fw-semibold">{{ $anggota->id_anggota }}</div></div>
                <div class="col-sm-4"><div class="small text-muted">Kelas</div><div class="fw-semibold">{{ $anggota->kelas ?? '-' }}</div></div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white fw-semibold">Buku yang Sedang Dipinjam</div>
        <div class="table-responsive">
            <table class="table table-admin align-middle mb-0">
                <thead><tr><th>Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th><th>Estimasi Denda</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($dipinjam as $d)
                        @php
                            $today = \Illuminate\Support\Facades\Date::today();
                            $jatuhTempo = $d->peminjaman->tanggal_jatuh_tempo;
                            $isLate = $today->gt($jatuhTempo);
                            $estimasi = $isLate ? $jatuhTempo->diffInDays($today) * $denda : 0;
                        @endphp
                        <tr>
                            <td>{{ $d->buku->judul }}</td>
                            <td>{{ $d->peminjaman->tanggal_pinjam->translatedFormat('d M Y') }}</td>
                            <td>{{ $jatuhTempo->translatedFormat('d M Y') }}</td>
                            <td>
                                @if ($isLate)
                                    <span class="badge badge-status terlambat">Terlambat</span>
                                @else
                                    <span class="badge badge-status dipinjam">Dipinjam</span>
                                @endif
                            </td>
                            <td class="{{ $isLate ? 'text-danger fw-semibold' : '' }}">
                                {{ $isLate ? 'Rp'.number_format($estimasi, 0, ',', '.') : '-' }}
                            </td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.pengembalian.store', $d) }}" data-confirm="Kembalikan buku {{ $d->buku->judul }}?">
                                    @csrf
                                    <button class="btn btn-sm fw-semibold" style="background:var(--sch-navy); color:#fff;">
                                        <i class="bi bi-check-lg me-1"></i>Kembalikan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada buku yang sedang dipinjam.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($riwayat->count())
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Riwayat Pengembalian Terakhir</div>
            <div class="table-responsive">
                <table class="table table-admin align-middle mb-0">
                    <thead><tr><th>Buku</th><th>Tgl Kembali</th><th>Terlambat</th><th>Denda</th></tr></thead>
                    <tbody>
                        @foreach ($riwayat as $r)
                            <tr>
                                <td>{{ $r->detailPeminjaman->buku->judul }}</td>
                                <td>{{ $r->tanggal_kembali->translatedFormat('d M Y') }}</td>
                                <td>{{ $r->terlambat_hari }} hari</td>
                                <td>Rp{{ number_format($r->denda, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endif
@endsection
