<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketSunat extends Model
{
    protected $table = 'paket_sunat';

    use HasFactory;

    protected $fillable = [
        'nama_paket',
        'metode',
        'kategori_usia',
        'deskripsi',
        'fasilitas',
        'harga',
        'estimasi_durasi',
        'keunggulan',
        'badge',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'harga' => 'integer',
    ];

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }

    public function getFasilitasArrayAttribute(): array
    {
        if (empty($this->fasilitas)) {
            return [];
        }
        // Jika format JSON
        $decoded = json_decode($this->fasilitas, true);
        if (is_array($decoded)) {
            return $decoded;
        }
        // Jika baris per baris teks
        return array_filter(array_map('trim', explode("\n", str_replace("\r", "", $this->fasilitas))));
    }

    public function getFormattedHargaAttribute(): string
    {
        if ($this->harga <= 0) {
            return 'GRATIS';
        }

        return 'Rp ' . number_format($this->harga, 2, ',', '.');
    }

    public function supportsHomeCare(): bool
    {
        if ($this->harga <= 0) {
            return false;
        }

        if (stripos($this->nama_paket, 'program sosial') !== false || stripos($this->nama_paket, 'yatim') !== false) {
            return false;
        }

        return stripos($this->nama_paket, 'paket khusus') !== false
            || stripos((string) $this->metode, 'home care') !== false;
    }
}
