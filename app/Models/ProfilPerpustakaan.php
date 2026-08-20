<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nama_perpustakaan', 'nama_sekolah', 'sambutan', 'logo', 'banner',
    'alamat', 'telepon', 'email', 'jam_operasional', 'lama_pinjam_hari', 'denda_per_hari',
])]
class ProfilPerpustakaan extends Model
{
    use HasFactory;

    protected $table = 'profil_perpustakaan';

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'nama_perpustakaan' => 'Perpustakaan Sekolah',
        ]);
    }
}
