<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\DetailPeminjaman;
use App\Models\ProfilPerpustakaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $anggota = null;
        if ($request->filled('anggota')) {
            $anggota = Anggota::query()
                ->where('id_anggota', $request->get('anggota'))
                ->orWhere('nis', $request->get('anggota'))
                ->first();
        }

        $dipinjam = collect();
        if ($anggota) {
            $dipinjam = DetailPeminjaman::with(['buku', 'peminjaman'])
                ->whereHas('peminjaman', fn ($q) => $q->where('anggota_id', $anggota->id)->where('status', 'dipinjam'))
                ->where('status', 'dipinjam')
                ->get();
        }

        return view('admin.pengembalian.index', [
            'anggota' => $anggota,
            'notFound' => $request->filled('anggota') && ! $anggota,
            'dipinjam' => $dipinjam,
            'denda' => ProfilPerpustakaan::current()->denda_per_hari,
            'riwayat' => $anggota
                ? \App\Models\Pengembalian::with('detailPeminjaman.buku')
                    ->whereHas('peminjaman', fn ($q) => $q->where('anggota_id', $anggota->id))
                    ->latest('tanggal_kembali')->take(10)->get()
                : collect(),
        ]);
    }

    public function cariAnggota(Request $request)
    {
        $request->validate(['id_anggota' => ['required', 'string']]);

        return redirect()->route('admin.pengembalian.index', ['anggota' => $request->get('id_anggota')]);
    }

    public function store(Request $request, DetailPeminjaman $detailPeminjaman)
    {
        if ($detailPeminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Buku ini sudah dikembalikan sebelumnya.');
        }

        $detailPeminjaman->load(['peminjaman', 'buku']);
        $tanggalKembali = Date::today();
        $jatuhTempo = $detailPeminjaman->peminjaman->tanggal_jatuh_tempo;
        $terlambatHari = $tanggalKembali->gt($jatuhTempo) ? $jatuhTempo->diffInDays($tanggalKembali) : 0;
        $dendaPerHari = ProfilPerpustakaan::current()->denda_per_hari;
        $denda = $terlambatHari * $dendaPerHari;

        DB::transaction(function () use ($detailPeminjaman, $tanggalKembali, $terlambatHari, $denda, $request) {
            $detailPeminjaman->update(['status' => 'dikembalikan']);

            $detailPeminjaman->pengembalian()->create([
                'peminjaman_id' => $detailPeminjaman->peminjaman_id,
                'user_id' => $request->user()->id,
                'tanggal_kembali' => $tanggalKembali,
                'terlambat_hari' => $terlambatHari,
                'denda' => $denda,
            ]);

            $detailPeminjaman->buku()->increment('stok', $detailPeminjaman->jumlah);

            $peminjaman = $detailPeminjaman->peminjaman;
            $sisaAktif = $peminjaman->detail()->where('status', 'dipinjam')->count();
            if ($sisaAktif === 0) {
                $peminjaman->update(['status' => 'selesai']);
            }
        });

        $pesan = $terlambatHari > 0
            ? "Buku dikembalikan. Terlambat {$terlambatHari} hari, denda Rp".number_format($denda, 0, ',', '.').'.'
            : 'Buku berhasil dikembalikan tepat waktu.';

        return back()->with('success', $pesan);
    }
}
