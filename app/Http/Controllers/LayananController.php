<?php

namespace App\Http\Controllers;

use App\Models\Layanan;

class LayananController extends Controller
{
    public function index()
    {
        return view('layanan.index', [
            'layanans' => Layanan::query()->get(),
        ]);
    }
}
