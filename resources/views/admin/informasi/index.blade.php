@extends('layouts.admin')

@section('title', 'Informasi')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-end">
        <a href="{{ route('admin.informasi.create') }}" class="btn btn-sm fw-semibold" style="background:var(--sch-navy); color:#fff;">
            <i class="bi bi-plus-lg me-1"></i>Tambah Informasi
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-admin align-middle mb-0">
            <thead><tr><th>Judul</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($informasis as $i)
                    <tr>
                        <td class="fw-semibold">{{ $i->judul }}</td>
                        <td><span class="badge {{ $i->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($i->status) }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.informasi.edit', $i) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.informasi.destroy', $i) }}" method="POST" class="d-inline" data-confirm="Hapus informasi ini?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada informasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $informasis->links() }}</div>
@endsection
