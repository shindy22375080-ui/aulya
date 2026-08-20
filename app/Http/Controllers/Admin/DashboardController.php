<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\DetailPeminjaman;
use Illuminate\Support\Facades\Date;

class DashboardController extends Controller
{
    public function index()
    {
        $dipinjam = DetailPeminjaman::with(['buku', 'peminjaman.anggota'])
            ->where('status', 'dipinjam')
            ->get();

        $terlambat = $dipinjam->filter(fn ($d) => $d->peminjaman->tanggal_jatuh_tempo->isPast());

        $terpopuler = DetailPeminjaman::query()
            ->selectRaw('buku_id, count(*) as total')
            ->groupBy('buku_id')
            ->orderByDesc('total')
            ->with('buku')
            ->take(5)
            ->get();

        $aktivitas = DetailPeminjaman::with(['buku', 'peminjaman.anggota'])
            ->latest('updated_at')
            ->take(8)
            ->get();

        $peminjamanHariIni = DetailPeminjaman::with(['buku', 'peminjaman.anggota'])
            ->whereHas('peminjaman', fn ($q) => $q->whereDate('tanggal_pinjam', Date::today()))
            ->get();

        return view('admin.dashboard', [
            'totalBuku' => Buku::sum('stok'),
            'totalJudul' => Buku::count(),
            'totalAnggota' => Anggota::count(),
            'totalDipinjam' => $dipinjam->count(),
            'totalTerlambat' => $terlambat->count(),
            'terpopuler' => $terpopuler,
            'aktivitas' => $aktivitas,
            'peminjamanHariIni' => $peminjamanHariIni,
            'terlambatList' => $terlambat->take(5),
        ]);
    }
}
