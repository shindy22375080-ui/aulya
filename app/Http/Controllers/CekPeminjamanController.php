<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\ProfilPerpustakaan;
use Illuminate\Http\Request;

class CekPeminjamanController extends Controller
{
    public function index()
    {
        return view('cek-peminjaman.index');
    }

    public function cari(Request $request)
    {
        $request->validate([
            'id_anggota' => ['required', 'string'],
        ]);

        $key = trim($request->get('id_anggota'));

        $anggota = Anggota::query()
            ->where('id_anggota', $key)
            ->orWhere('nis', $key)
            ->with(['peminjaman' => function ($q) {
                $q->with(['detail.buku', 'detail.pengembalian'])->latest();
            }])
            ->first();

        $denda = ProfilPerpustakaan::current()->denda_per_hari;

        return view('cek-peminjaman.index', compact('anggota', 'denda'));
    }
}
