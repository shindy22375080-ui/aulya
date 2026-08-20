<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->get('jenis', 'buku');
        $dari = $request->get('dari');
        $sampai = $request->get('sampai');

        $data = match ($jenis) {
            'anggota' => Anggota::query()->withCount('peminjaman')->orderBy('nama')->get(),
            'peminjaman' => Peminjaman::with(['anggota', 'detail.buku'])
                ->when($dari, fn ($q) => $q->whereDate('tanggal_pinjam', '>=', $dari))
                ->when($sampai, fn ($q) => $q->whereDate('tanggal_pinjam', '<=', $sampai))
                ->latest()->get(),
            'pengembalian' => Pengembalian::with(['detailPeminjaman.buku', 'peminjaman.anggota'])
                ->when($dari, fn ($q) => $q->whereDate('tanggal_kembali', '>=', $dari))
                ->when($sampai, fn ($q) => $q->whereDate('tanggal_kembali', '<=', $sampai))
                ->latest('tanggal_kembali')->get(),
            'denda' => Pengembalian::with(['detailPeminjaman.buku', 'peminjaman.anggota'])
                ->where('denda', '>', 0)
                ->when($dari, fn ($q) => $q->whereDate('tanggal_kembali', '>=', $dari))
                ->when($sampai, fn ($q) => $q->whereDate('tanggal_kembali', '<=', $sampai))
                ->latest('tanggal_kembali')->get(),
            default => Buku::with('kategori')->orderBy('judul')->get(),
        };

        return view('admin.laporan.index', compact('jenis', 'data', 'dari', 'sampai'));
    }
}
