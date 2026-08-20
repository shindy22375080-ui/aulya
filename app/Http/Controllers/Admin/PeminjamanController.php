<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\ProfilPerpustakaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with(['anggota', 'detail'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->get('status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = $request->get('q');
                $q->whereHas('anggota', fn ($qa) => $qa->where('nama', 'like', "%{$term}%")->orWhere('id_anggota', 'like', "%{$term}%"));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function create(Request $request)
    {
        $anggota = null;
        if ($request->filled('anggota')) {
            $anggota = Anggota::with(['peminjaman' => fn ($q) => $q->where('status', 'dipinjam')])
                ->where('id_anggota', $request->get('anggota'))
                ->orWhere('nis', $request->get('anggota'))
                ->first();
        }

        return view('admin.peminjaman.create', [
            'anggota' => $anggota,
            'notFound' => $request->filled('anggota') && ! $anggota,
            'bukus' => Buku::where('status', 'tersedia')->where('stok', '>', 0)->orderBy('judul')->get(),
            'profil' => ProfilPerpustakaan::current(),
        ]);
    }

    public function cariAnggota(Request $request)
    {
        $request->validate(['id_anggota' => ['required', 'string']]);

        return redirect()->route('admin.peminjaman.create', ['anggota' => $request->get('id_anggota')]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => ['required', 'exists:anggotas,id'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'buku_id' => ['required', 'array', 'min:1'],
            'buku_id.*' => ['required', 'exists:bukus,id'],
            'jumlah' => ['required', 'array', 'min:1'],
            'jumlah.*' => ['required', 'integer', 'min:1'],
        ]);

        $peminjaman = DB::transaction(function () use ($data, $request) {
            $peminjaman = Peminjaman::create([
                'anggota_id' => $data['anggota_id'],
                'user_id' => $request->user()->id,
                'tanggal_pinjam' => $data['tanggal_pinjam'],
                'tanggal_jatuh_tempo' => $data['tanggal_jatuh_tempo'],
                'status' => 'dipinjam',
            ]);

            foreach ($data['buku_id'] as $i => $bukuId) {
                $jumlah = (int) $data['jumlah'][$i];
                $buku = Buku::lockForUpdate()->findOrFail($bukuId);

                if ($buku->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'buku_id' => "Stok buku \"{$buku->judul}\" tidak mencukupi (sisa {$buku->stok}).",
                    ]);
                }

                $peminjaman->detail()->create([
                    'buku_id' => $bukuId,
                    'jumlah' => $jumlah,
                    'status' => 'dipinjam',
                ]);

                $buku->decrement('stok', $jumlah);
            }

            return $peminjaman;
        });

        return redirect()->route('admin.peminjaman.show', $peminjaman)->with('success', 'Peminjaman berhasil disimpan.');
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['anggota', 'user', 'detail.buku', 'detail.pengembalian']);

        return view('admin.peminjaman.show', compact('peminjaman'));
    }
}
