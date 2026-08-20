@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card-stat">
            <i class="bi bi-journal-bookmark"></i>
            <div class="val">{{ $totalBuku }}</div>
            <div class="lbl">Total Buku (eksemplar)</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-stat stat-gold">
            <i class="bi bi-people"></i>
            <div class="val">{{ $totalAnggota }}</div>
            <div class="lbl">Anggota</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-stat stat-info">
            <i class="bi bi-box-arrow-right"></i>
            <div class="val">{{ $totalDipinjam }}</div>
            <div class="lbl">Sedang Dipinjam</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card-stat stat-maroon">
            <i class="bi bi-exclamation-triangle"></i>
            <div class="val">{{ $totalTerlambat }}</div>
            <div class="lbl">Terlambat</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-calendar-check me-1"></i>Peminjaman Hari Ini</div>
            <div class="table-responsive">
                <table class="table table-admin mb-0">
                    <thead><tr><th>Anggota</th><th>Buku</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($peminjamanHariIni as $d)
                            <tr>
                                <td>{{ $d->peminjaman->anggota->nama }}</td>
                                <td>{{ $d->buku->judul }}</td>
                                <td><span class="badge badge-status {{ $d->status }}">{{ ucfirst($d->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada transaksi hari ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-exclamation-triangle me-1 text-danger"></i>Peminjaman Terlambat</div>
            <div class="table-responsive">
                <table class="table table-admin mb-0">
                    <thead><tr><th>Anggota</th><th>Buku</th><th>Jatuh Tempo</th></tr></thead>
                    <tbody>
                        @forelse ($terlambatList as $d)
                            <tr>
                                <td>{{ $d->peminjaman->anggota->nama }}</td>
                                <td>{{ $d->buku->judul }}</td>
                                <td class="text-danger">{{ $d->peminjaman->tanggal_jatuh_tempo->translatedFormat('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada keterlambatan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-star me-1"></i>Buku Terpopuler</div>
            <ul class="list-group list-group-flush">
                @forelse ($terpopuler as $t)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $t->buku->judul ?? '-' }}</span>
                        <span class="badge rounded-pill" style="background:var(--sch-navy)">{{ $t->total }}x</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted text-center py-3">Belum ada data.</li>
                @endforelse
            </ul>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-activity me-1"></i>Aktivitas Terbaru</div>
            <ul class="list-group list-group-flush">
                @forelse ($aktivitas as $a)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <span class="small fw-semibold">{{ $a->peminjaman->anggota->nama }}</span>
                            <span class="badge badge-status {{ $a->status }}">{{ ucfirst($a->status) }}</span>
                        </div>
                        <div class="small text-muted">{{ $a->buku->judul }} &middot; {{ $a->updated_at->diffForHumans() }}</div>
                    </li>
                @empty
                    <li class="list-group-item text-muted text-center py-3">Belum ada aktivitas.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
