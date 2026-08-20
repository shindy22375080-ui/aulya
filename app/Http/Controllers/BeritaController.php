<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::published()->latest('tanggal')->paginate(9);

        return view('berita.index', compact('beritas'));
    }

    public function show(Berita $berita)
    {
        $lainnya = Berita::published()->where('id', '!=', $berita->id)->latest('tanggal')->take(3)->get();

        return view('berita.show', compact('berita', 'lainnya'));
    }
}
