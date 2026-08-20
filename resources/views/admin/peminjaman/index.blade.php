@extends('layouts.admin')

@section('title', 'Peminjaman')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama/ID anggota...">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="dipinjam" @selected(request('status') === 'dipinjam')>Dipinjam</option>
                <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
            </select>
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-sm fw-semibold" style="background:var(--sch-navy); color:#fff;">
            <i class="bi bi-plus-lg me-1"></i>Peminjaman Baru
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-admin align-middle mb-0">
            <thead><tr><th>#</th><th>Anggota</th><th>Jml Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($peminjaman as $p)
                    <tr>
                        <td class="small text-muted">#{{ $p->id }}</td>
                        <td class="fw-semibold">{{ $p->anggota->nama }}</td>
                        <td>{{ $p->detail->count() }}</td>
                        <td>{{ $p->tanggal_pinjam->translatedFormat('d M Y') }}</td>
                        <td>{{ $p->tanggal_jatuh_tempo->translatedFormat('d M Y') }}</td>
                        <td>
                            @if ($p->status === 'selesai')
                                <span class="badge badge-status dikembalikan">Selesai</span>
                            @elseif ($p->tanggal_jatuh_tempo->isPast())
                                <span class="badge badge-status terlambat">Terlambat</span>
                            @else
                                <span class="badge badge-status dipinjam">Dipinjam</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.peminjaman.show', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i> Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada transaksi peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $peminjaman->links() }}</div>
@endsection
