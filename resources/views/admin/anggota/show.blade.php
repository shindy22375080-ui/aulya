@extends('layouts.admin')

@section('title', 'Detail Anggota')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center p-4">
            <div class="mx-auto rounded-circle bg-light d-flex align-items-center justify-content-center mb-2" style="width:90px;height:90px;overflow:hidden;">
                @if ($anggota->foto)
                    <img src="{{ asset('storage/'.$anggota->foto) }}" class="w-100 h-100" style="object-fit:cover">
                @else
                    <i class="bi bi-person fs-1 text-secondary"></i>
                @endif
            </div>
            <h5 class="fw-bold mb-0">{{ $anggota->nama }}</h5>
            <p class="text-muted small">{{ $anggota->kelas }}</p>
            <div class="small text-start mt-2">
                <div class="d-flex justify-content-between border-bottom py-1"><span class="text-muted">ID Anggota</span><span class="fw-semibold">{{ $anggota->id_anggota }}</span></div>
                <div class="d-flex justify-content-between border-bottom py-1"><span class="text-muted">NIS</span><span class="fw-semibold">{{ $anggota->nis }}</span></div>
                <div class="d-flex justify-content-between border-bottom py-1"><span class="text-muted">No. HP</span><span class="fw-semibold">{{ $anggota->no_hp ?? '-' }}</span></div>
                <div class="d-flex justify-content-between py-1"><span class="text-muted">Alamat</span><span class="fw-semibold text-end">{{ $anggota->alamat ?? '-' }}</span></div>
            </div>
            <a href="{{ route('admin.anggota.edit', $anggota) }}" class="btn btn-sm fw-semibold mt-3" style="background:var(--sch-navy); color:#fff;"><i class="bi bi-pencil me-1"></i>Edit</a>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Riwayat Peminjaman</div>
            <div class="table-responsive">
                <table class="table table-admin align-middle mb-0">
                    <thead><tr><th>Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($anggota->peminjaman->flatMap->detail as $d)
                            <tr>
                                <td>{{ $d->buku->judul }}</td>
                                <td>{{ $d->peminjaman->tanggal_pinjam->translatedFormat('d M Y') }}</td>
                                <td>{{ $d->peminjaman->tanggal_jatuh_tempo->translatedFormat('d M Y') }}</td>
                                <td><span class="badge badge-status {{ $d->status }}">{{ ucfirst($d->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada riwayat peminjaman.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
