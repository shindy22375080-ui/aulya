<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama_layanan', 'icon', 'deskripsi'])]
class Layanan extends Model
{
    use HasFactory;
}
