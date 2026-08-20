@extends('layouts.admin')

@section('title', 'Kategori Buku')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari kategori...">
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-sm fw-semibold" style="background:var(--sch-navy); color:#fff;">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-admin align-middle mb-0">
            <thead><tr><th>Nama Kategori</th><th>Deskripsi</th><th>Jumlah Buku</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($kategoris as $k)
                    <tr>
                        <td class="fw-semibold">{{ $k->nama_kategori }}</td>
                        <td class="text-muted small">{{ Str::limit($k->deskripsi, 60) }}</td>
                        <td>{{ $k->bukus_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.kategori.edit', $k) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.kategori.destroy', $k) }}" method="POST" class="d-inline" data-confirm="Hapus kategori {{ $k->nama_kategori }}?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $kategoris->links() }}</div>
@endsection
