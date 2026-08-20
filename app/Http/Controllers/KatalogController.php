<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $bukus = Buku::query()
            ->with('kategori')
            ->search($request->get('q'))
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori_id', $request->get('kategori')))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('katalog.index', [
            'bukus' => $bukus,
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function kategori(Kategori $kategori)
    {
        $bukus = $kategori->bukus()->latest()->paginate(12);

        return view('katalog.kategori', compact('kategori', 'bukus'));
    }

    public function show(Buku $buku)
    {
        $buku->load('kategori');
        $terkait = Buku::where('kategori_id', $buku->kategori_id)->where('id', '!=', $buku->id)->take(4)->get();

        return view('katalog.show', compact('buku', 'terkait'));
    }
}
