@extends('layouts.admin')

@section('title', 'Data Buku')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari judul/penulis/kode...">
            <select name="kategori" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.buku.create') }}" class="btn btn-sm fw-semibold" style="background:var(--sch-navy); color:#fff;">
            <i class="bi bi-plus-lg me-1"></i>Tambah Buku
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-admin align-middle mb-0">
            <thead><tr><th>Kode</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Stok</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($bukus as $b)
                    <tr>
                        <td class="small text-muted">{{ $b->kode_buku }}</td>
                        <td class="fw-semibold">{{ Str::limit($b->judul, 35) }}</td>
                        <td><span class="badge text-bg-light border">{{ $b->kategori->nama_kategori }}</span></td>
                        <td class="small">{{ $b->penulis }}</td>
                        <td>{{ $b->stok }}</td>
                        <td>
                            <span class="badge {{ $b->status === 'tersedia' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($b->status) }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.buku.show', $b) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.buku.edit', $b) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.buku.destroy', $b) }}" method="POST" class="d-inline" data-confirm="Hapus buku {{ $b->judul }}?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada buku.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $bukus->links() }}</div>
@endsection
