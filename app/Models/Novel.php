<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Novel extends Model
{
    use HasFactory;

    // IZINKAN FIELD INI UNTUK MASS ASSIGNMENT
    protected $fillable = [
        'cover',
        'nama',
        'penulis',
        'genre',
        'review',
    ];

    // Jika Anda gunakan created_at/updated_at default, tidak perlu $timestamps
}
