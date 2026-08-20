<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pustakawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PustakawanController extends Controller
{
    public function index()
    {
        $pustakawans = Pustakawan::query()->orderBy('nama')->paginate(15);

        return view('admin.pustakawan.index', compact('pustakawans'));
    }

    public function create()
    {
        return view('admin.pustakawan.form', ['pustakawan' => new Pustakawan]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pustakawan', 'public');
        }

        Pustakawan::create($data);

        return redirect()->route('admin.pustakawan.index')->with('success', 'Pustakawan berhasil ditambahkan.');
    }

    public function edit(Pustakawan $pustakawan)
    {
        return view('admin.pustakawan.form', compact('pustakawan'));
    }

    public function update(Request $request, Pustakawan $pustakawan)
    {
        $data = $this->validated($request);

        if ($request->hasFile('foto')) {
            if ($pustakawan->foto) {
                Storage::disk('public')->delete($pustakawan->foto);
            }
            $data['foto'] = $request->file('foto')->store('pustakawan', 'public');
        }

        $pustakawan->update($data);

        return redirect()->route('admin.pustakawan.index')->with('success', 'Pustakawan berhasil diperbarui.');
    }

    public function destroy(Pustakawan $pustakawan)
    {
        if ($pustakawan->foto) {
            Storage::disk('public')->delete($pustakawan->foto);
        }
        $pustakawan->delete();

        return back()->with('success', 'Pustakawan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}
