<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['id_anggota', 'nis', 'nama', 'kelas', 'jenis_kelamin', 'alamat', 'no_hp', 'foto'])]
class Anggota extends Model
{
    use HasFactory;

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }
}
