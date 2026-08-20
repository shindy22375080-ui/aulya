<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerpustakaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function edit()
    {
        return view('admin.profil.edit', ['profil' => ProfilPerpustakaan::current()]);
    }

    public function update(Request $request)
    {
        $profil = ProfilPerpustakaan::current();

        $data = $request->validate([
            'nama_perpustakaan' => ['required', 'string', 'max:150'],
            'nama_sekolah' => ['nullable', 'string', 'max:150'],
            'sambutan' => ['nullable', 'string'],
            'alamat' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'jam_operasional' => ['nullable', 'string', 'max:150'],
            'lama_pinjam_hari' => ['required', 'integer', 'min:1', 'max:60'],
            'denda_per_hari' => ['required', 'integer', 'min:0'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'banner' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('logo')) {
            if ($profil->logo) {
                Storage::disk('public')->delete($profil->logo);
            }
            $data['logo'] = $request->file('logo')->store('profil', 'public');
        }

        if ($request->hasFile('banner')) {
            if ($profil->banner) {
                Storage::disk('public')->delete($profil->banner);
            }
            $data['banner'] = $request->file('banner')->store('profil', 'public');
        }

        $profil->update($data);

        return back()->with('success', 'Profil perpustakaan berhasil diperbarui.');
    }
}
