<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Buku;
use App\Models\Informasi;
use App\Models\Kategori;
use App\Models\Layanan;
use App\Models\ProfilPerpustakaan;
use App\Models\Pustakawan;

class HomeController extends Controller
{
    public function index()
    {
        return view('home.index', [
            'profil' => ProfilPerpustakaan::current(),
            'totalBuku' => Buku::sum('stok'),
            'totalKategori' => Kategori::count(),
            'totalJudul' => Buku::count(),
            'layanan' => Layanan::query()->latest()->take(4)->get(),
            'informasiTerbaru' => Informasi::published()->latest()->take(3)->get(),
            'beritaTerbaru' => Berita::published()->latest('tanggal')->take(3)->get(),
            'bukuTerbaru' => Buku::with('kategori')->latest()->take(8)->get(),
        ]);
    }

    public function tentang()
    {
        return view('home.tentang', [
            'profil' => ProfilPerpustakaan::current(),
            'pustakawans' => Pustakawan::query()->get(),
        ]);
    }

    public function kontak()
    {
        return view('home.kontak', [
            'profil' => ProfilPerpustakaan::current(),
        ]);
    }
}
