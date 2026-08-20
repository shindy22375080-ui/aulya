<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::query()->latest()->paginate(15);

        return view('admin.layanan.index', compact('layanans'));
    }

    public function create()
    {
        return view('admin.layanan.form', ['layanan' => new Layanan]);
    }

    public function store(Request $request)
    {
        Layanan::create($this->validated($request));

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.form', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $layanan->update($this->validated($request));

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_layanan' => ['required', 'string', 'max:150'],
            'icon' => ['nullable', 'string', 'max:60'],
            'deskripsi' => ['nullable', 'string'],
        ]);
    }
}
