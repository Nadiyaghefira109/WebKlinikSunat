<?php

namespace App\Models;

use App\Services\ProfileImageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table = 'dokter';

    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'gelar',
        'spesialisasi',
        'sip',
        'no_hp',
        'hari_praktik',
        'jam_praktik',
        'biografi',
        'foto',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jadwals()
    {
        return $this->hasMany(JadwalPelayanan::class);
    }

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }

    public function getNamaLengkapAttribute(): string
    {
        return $this->gelar ? "{$this->nama}, {$this->gelar}" : $this->nama;
    }

    public function getCustomFotoUrlAttribute(): ?string
    {
        $url = ProfileImageService::resolveUrl($this->foto);
        if ($url) {
            return $url;
        }

        return $this->user ? ProfileImageService::resolveUrl($this->user->avatar) : null;
    }

    public function getFotoUrlAttribute(): string
    {
        return $this->custom_foto_url ?? asset('images/dr-andrianus-mooy-hd.jpg');
    }
}
