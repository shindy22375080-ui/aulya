@extends('layouts.admin')

@section('title', 'Data Anggota')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama/ID/NIS...">
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.anggota.create') }}" class="btn btn-sm fw-semibold" style="background:var(--sch-navy); color:#fff;">
            <i class="bi bi-plus-lg me-1"></i>Tambah Anggota
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-admin align-middle mb-0">
            <thead><tr><th>ID Anggota</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>No. HP</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($anggotas as $a)
                    <tr>
                        <td class="small text-muted">{{ $a->id_anggota }}</td>
                        <td class="small">{{ $a->nis }}</td>
                        <td class="fw-semibold">{{ $a->nama }}</td>
                        <td>{{ $a->kelas }}</td>
                        <td class="small">{{ $a->no_hp }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.anggota.show', $a) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.anggota.edit', $a) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.anggota.destroy', $a) }}" method="POST" class="d-inline" data-confirm="Hapus anggota {{ $a->nama }}?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada anggota.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $anggotas->links() }}</div>
@endsection
