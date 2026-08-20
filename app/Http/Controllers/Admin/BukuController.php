<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $bukus = Buku::with('kategori')
            ->search($request->get('q'))
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori_id', $request->get('kategori')))
            ->orderBy('judul')
            ->paginate(15)
            ->withQueryString();

        return view('admin.buku.index', [
            'bukus' => $bukus,
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.buku.form', [
            'buku' => new Buku,
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('buku', 'public');
        }

        Buku::create($data);

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Buku $buku)
    {
        $buku->load('kategori');

        return view('admin.buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        return view('admin.buku.form', [
            'buku' => $buku,
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $this->validated($request, $buku->id);

        if ($request->hasFile('cover')) {
            if ($buku->cover) {
                Storage::disk('public')->delete($buku->cover);
            }
            $data['cover'] = $request->file('cover')->store('buku', 'public');
        }

        $buku->update($data);

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->detailPeminjaman()->where('status', 'dipinjam')->exists()) {
            return back()->with('error', 'Buku tidak bisa dihapus karena sedang dipinjam.');
        }

        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }
        $buku->delete();

        return back()->with('success', 'Buku berhasil dihapus.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'kode_buku' => ['required', 'string', 'max:50', 'unique:bukus,kode_buku'.($ignoreId ? ",{$ignoreId}" : '')],
            'isbn' => ['nullable', 'string', 'max:50'],
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['nullable', 'string', 'max:150'],
            'penerbit' => ['nullable', 'string', 'max:150'],
            'tahun_terbit' => ['nullable', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'rak' => ['nullable', 'string', 'max:50'],
            'stok' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:tersedia,nonaktif'],
            'cover' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}
