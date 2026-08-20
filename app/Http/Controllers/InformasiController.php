<?php

namespace App\Http\Controllers;

use App\Models\Informasi;

class InformasiController extends Controller
{
    public function index()
    {
        $informasis = Informasi::published()->latest()->paginate(10);

        return view('informasi.index', compact('informasis'));
    }

    public function show(Informasi $informasi)
    {
        return view('informasi.show', compact('informasi'));
    }
}
