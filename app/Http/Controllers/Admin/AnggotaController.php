<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $anggotas = Anggota::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = $request->get('q');
                $q->where('nama', 'like', "%{$term}%")
                    ->orWhere('id_anggota', 'like', "%{$term}%")
                    ->orWhere('nis', 'like', "%{$term}%");
            })
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('admin.anggota.index', compact('anggotas'));
    }

    public function create()
    {
        return view('admin.anggota.form', ['anggota' => new Anggota]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('anggota', 'public');
        }

        Anggota::create($data);

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(Anggota $anggotum)
    {
        $anggotum->load(['peminjaman.detail.buku']);

        return view('admin.anggota.show', ['anggota' => $anggotum]);
    }

    public function edit(Anggota $anggotum)
    {
        return view('admin.anggota.form', ['anggota' => $anggotum]);
    }

    public function update(Request $request, Anggota $anggotum)
    {
        $data = $this->validated($request, $anggotum->id);

        if ($request->hasFile('foto')) {
            if ($anggotum->foto) {
                Storage::disk('public')->delete($anggotum->foto);
            }
            $data['foto'] = $request->file('foto')->store('anggota', 'public');
        }

        $anggotum->update($data);

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggotum)
    {
        if ($anggotum->peminjaman()->where('status', 'dipinjam')->exists()) {
            return back()->with('error', 'Anggota masih memiliki peminjaman aktif.');
        }

        if ($anggotum->foto) {
            Storage::disk('public')->delete($anggotum->foto);
        }
        $anggotum->delete();

        return back()->with('success', 'Anggota berhasil dihapus.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'id_anggota' => ['required', 'string', 'max:30', 'unique:anggotas,id_anggota'.($ignoreId ? ",{$ignoreId}" : '')],
            'nis' => ['required', 'string', 'max:30', 'unique:anggotas,nis'.($ignoreId ? ",{$ignoreId}" : '')],
            'nama' => ['required', 'string', 'max:150'],
            'kelas' => ['nullable', 'string', 'max:30'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'alamat' => ['nullable', 'string'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}
