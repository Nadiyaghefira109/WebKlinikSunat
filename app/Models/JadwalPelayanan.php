<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPelayanan extends Model
{
    protected $table = 'jadwal_pelayanan';

    use HasFactory;

    protected $fillable = [
        'dokter_id',
        'hari',
        'sesi',
        'jam_mulai',
        'jam_selesai',
        'kuota_maksimal',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'kuota_maksimal' => 'integer',
    ];

    public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }
}
