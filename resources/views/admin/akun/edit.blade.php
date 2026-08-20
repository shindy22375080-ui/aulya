@extends('layouts.admin')

@section('title', 'Akun Saya')

@section('content')
<div class="card border-0 shadow-sm" style="max-width:520px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.akun.update') }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
            </div>
            <hr>
            <p class="small text-muted">Kosongkan jika tidak ingin mengganti kata sandi.</p>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Kata Sandi Baru</label>
                <input type="password" name="password" class="form-control" minlength="8">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
            <button class="btn fw-semibold" style="background:var(--sch-navy); color:#fff;"><i class="bi bi-check-lg me-1"></i>Simpan</button>
        </form>
    </div>
</div>
@endsection
