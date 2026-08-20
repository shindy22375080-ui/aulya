<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['judul', 'slug', 'foto', 'ringkasan', 'konten', 'status', 'tanggal'])]
class Berita extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
