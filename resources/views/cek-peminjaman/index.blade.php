@extends('layouts.public')

@section('title', 'Cek Peminjaman & Pengembalian')

@section('content')
<div class="container py-5">
    <div class="section-title"><span class="bar"></span><h2>Cek Peminjaman &amp; Pengembalian</h2></div>
    <p class="text-muted">Masukkan ID Anggota atau NIS untuk melihat buku yang sedang dipinjam, batas waktu pengembalian, dan status pengembaliannya. Tidak perlu login.</p>

    <form method="POST" action="{{ route('cek-peminjaman.cari') }}" class="row g-2 mb-4" style="max-width: 480px;">
        @csrf
        <div class="col-8">
            <input type="text" name="id_anggota" value="{{ old('id_anggota', request('id_anggota')) }}" class="form-control form-control-lg" placeholder="Contoh: AGT001" required>
            @error('id_anggota')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="col-4">
            <button class="btn btn-lg w-100 fw-semibold" style="background:var(--sch-navy); color:#fff;"><i class="bi bi-search"></i> Cari</button>
        </div>
    </form>

    @isset($anggota)
        @if (! $anggota)
            <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-1"></i>ID Anggota / NIS tidak ditemukan. Periksa kembali data Anda.</div>
        @else
            <div class="p-4 rounded-4 bg-white border mb-4">
                <div class="row">
                    <div class="col-sm-4"><div class="small text-muted">Nama</div><div class="fw-semibold">{{ $anggota->nama }}</div></div>
                    <div class="col-sm-4"><div class="small text-muted">ID Anggota</div><div class="fw-semibold">{{ $anggota->id_anggota }}</div></div>
                    <div class="col-sm-4"><div class="small text-muted">Kelas</div><div class="fw-semibold">{{ $anggota->kelas ?? '-' }}</div></div>
                </div>
            </div>

            <h6 class="fw-semibold mb-2">Daftar Peminjaman</h6>
            <div class="table-responsive rounded-4 border bg-white">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($anggota->peminjaman->flatMap->detail as $detail)
                            @php
                                $today = \Illuminate\Support\Facades\Date::today();
                                $jatuhTempo = $detail->peminjaman->tanggal_jatuh_tempo;
                                $isLate = $detail->status === 'dipinjam' && $today->gt($jatuhTempo);
                                $estimasiDenda = $isLate ? $jatuhTempo->diffInDays($today) * $denda : 0;
                            @endphp
                            <tr>
                                <td>{{ $detail->buku->judul }}</td>
                                <td>{{ $detail->peminjaman->tanggal_pinjam->translatedFormat('d M Y') }}</td>
                                <td>{{ $jatuhTempo->translatedFormat('d M Y') }}</td>
                                <td>
                                    @if ($detail->status === 'dikembalikan')
                                        <span class="badge badge-status dikembalikan">Dikembalikan</span>
                                    @elseif ($isLate)
                                        <span class="badge badge-status terlambat">Terlambat</span>
                                    @else
                                        <span class="badge badge-status dipinjam">Dipinjam</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($detail->status === 'dikembalikan')
                                        Rp{{ number_format($detail->pengembalian->denda ?? 0, 0, ',', '.') }}
                                    @elseif ($isLate)
                                        <span class="text-danger">Rp{{ number_format($estimasiDenda, 0, ',', '.') }}*</span>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat peminjaman.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="small text-muted mt-2">*Estimasi denda berjalan, dihitung hingga hari ini. Segera kembalikan buku ke petugas perpustakaan.</p>
        @endif
    @endisset
</div>
@endsection
