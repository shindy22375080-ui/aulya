@extends('layouts.admin')

@section('title', 'Pustakawan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-end">
        <a href="{{ route('admin.pustakawan.create') }}" class="btn btn-sm fw-semibold" style="background:var(--sch-navy); color:#fff;">
            <i class="bi bi-plus-lg me-1"></i>Tambah Pustakawan
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-admin align-middle mb-0">
            <thead><tr><th>Nama</th><th>Jabatan</th><th>No. HP</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($pustakawans as $p)
                    <tr>
                        <td class="fw-semibold">{{ $p->nama }}</td>
                        <td>{{ $p->jabatan }}</td>
                        <td class="small">{{ $p->no_hp }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.pustakawan.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.pustakawan.destroy', $p) }}" method="POST" class="d-inline" data-confirm="Hapus pustakawan {{ $p->nama }}?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data pustakawan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $pustakawans->links() }}</div>
@endsection
