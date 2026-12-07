<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $table = 'ulasan';

    use HasFactory;

    protected $fillable = [
        'nama_orang_tua',
        'nama_anak',
        'rating',
        'komentar',
        'is_tampil',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_tampil' => 'boolean',
    ];
}
