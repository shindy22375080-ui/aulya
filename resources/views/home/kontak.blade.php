@extends('layouts.public')

@section('title', 'Kontak')

@section('content')
<div class="container py-5">
    <div class="section-title"><span class="bar"></span><h2>Kontak Kami</h2></div>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="p-4 rounded-4 bg-white border h-100">
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                    <li class="d-flex gap-3"><i class="bi bi-geo-alt fs-4" style="color:var(--sch-navy)"></i><div><strong>Alamat</strong><br><span class="text-muted">{{ $profil->alamat }}</span></div></li>
                    <li class="d-flex gap-3"><i class="bi bi-telephone fs-4" style="color:var(--sch-navy)"></i><div><strong>Telepon</strong><br><span class="text-muted">{{ $profil->telepon }}</span></div></li>
                    <li class="d-flex gap-3"><i class="bi bi-envelope fs-4" style="color:var(--sch-navy)"></i><div><strong>Email</strong><br><span class="text-muted">{{ $profil->email }}</span></div></li>
                    <li class="d-flex gap-3"><i class="bi bi-clock fs-4" style="color:var(--sch-navy)"></i><div><strong>Jam Operasional</strong><br><span class="text-muted">{{ $profil->jam_operasional }}</span></div></li>
                </ul>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-4 rounded-4 h-100 d-flex flex-column justify-content-center text-center" style="background:linear-gradient(135deg,var(--sch-navy-dark),var(--sch-navy)); color:#fff;">
                <i class="bi bi-book-half display-4 mb-2" style="color:var(--sch-gold)"></i>
                <h5 class="fw-bold">{{ $profil->nama_perpustakaan }}</h5>
                <p class="mb-0 opacity-75">{{ $profil->nama_sekolah }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
