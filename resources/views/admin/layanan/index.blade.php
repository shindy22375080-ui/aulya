@extends('layouts.admin')

@section('title', 'Layanan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-end">
        <a href="{{ route('admin.layanan.create') }}" class="btn btn-sm fw-semibold" style="background:var(--sch-navy); color:#fff;">
            <i class="bi bi-plus-lg me-1"></i>Tambah Layanan
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-admin align-middle mb-0">
            <thead><tr><th>Icon</th><th>Nama Layanan</th><th>Deskripsi</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($layanans as $l)
                    <tr>
                        <td><i class="bi {{ $l->icon ?: 'bi-check-circle' }} fs-5" style="color:var(--sch-navy)"></i></td>
                        <td class="fw-semibold">{{ $l->nama_layanan }}</td>
                        <td class="small text-muted">{{ Str::limit($l->deskripsi, 60) }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.layanan.edit', $l) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.layanan.destroy', $l) }}" method="POST" class="d-inline" data-confirm="Hapus layanan ini?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada layanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $layanans->links() }}</div>
@endsection
