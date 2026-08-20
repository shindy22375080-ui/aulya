<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['judul', 'konten', 'status'])]
class Informasi extends Model
{
    use HasFactory;

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
