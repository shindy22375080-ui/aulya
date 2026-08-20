@extends('layouts.public')

@section('title', 'Tentang Perpustakaan')

@section('content')
<div class="container py-5">
    <div class="section-title"><span class="bar"></span><h2>Tentang Perpustakaan</h2></div>
    <div class="row g-4">
        <div class="col-lg-8">
            <p>{{ $profil->sambutan }}</p>
            <div class="row g-3 mt-2">
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-white border">
                        <div class="small text-muted">Nama Sekolah</div>
                        <div class="fw-semibold">{{ $profil->nama_sekolah }}</div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-white border">
                        <div class="small text-muted">Jam Operasional</div>
                        <div class="fw-semibold">{{ $profil->jam_operasional }}</div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-white border">
                        <div class="small text-muted">Lama Peminjaman</div>
                        <div class="fw-semibold">{{ $profil->lama_pinjam_hari }} hari</div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 bg-white border">
                        <div class="small text-muted">Denda Keterlambatan</div>
                        <div class="fw-semibold">Rp{{ number_format($profil->denda_per_hari, 0, ',', '.') }} / hari</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="p-4 rounded-4 bg-white border">
                <i class="bi bi-geo-alt fs-3" style="color:var(--sch-navy)"></i>
                <h6 class="fw-semibold mt-2">Alamat</h6>
                <p class="small text-muted">{{ $profil->alamat }}</p>
                <hr>
                <p class="small mb-1"><i class="bi bi-telephone me-2"></i>{{ $profil->telepon }}</p>
                <p class="small mb-0"><i class="bi bi-envelope me-2"></i>{{ $profil->email }}</p>
            </div>
        </div>
    </div>

    @if ($pustakawans->count())
    <div class="mt-5">
        <div class="section-title"><span class="bar"></span><h2>Pustakawan &amp; Petugas</h2></div>
        <div class="row g-3">
            @foreach ($pustakawans as $p)
                <div class="col-sm-6 col-md-3">
                    <div class="p-3 rounded-4 bg-white border text-center">
                        <div class="mx-auto rounded-circle bg-light d-flex align-items-center justify-content-center mb-2" style="width:72px;height:72px;overflow:hidden;">
                            @if ($p->foto)
                                <img src="{{ asset('storage/'.$p->foto) }}" class="w-100 h-100" style="object-fit:cover">
                            @else
                                <i class="bi bi-person fs-2 text-secondary"></i>
                            @endif
                        </div>
                        <div class="fw-semibold small">{{ $p->nama }}</div>
                        <div class="text-muted small">{{ $p->jabatan }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
