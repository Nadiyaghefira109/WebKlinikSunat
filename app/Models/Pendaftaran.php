<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';

    use HasFactory;

    protected $fillable = [
        'no_pendaftaran',
        'no_antrean',
        'user_id',
        'nama_anak',
        'nik_anak',
        'tanggal_lahir',
        'usia_tahun',
        'usia_bulan',
        'berat_badan',
        'tinggi_badan',
        'jenis_kelamin',
        'nama_orang_tua',
        'no_whatsapp',
        'email',
        'alamat',
        'patokan_lokasi',
        'lokasi_pelayanan',
        'paket_sunat_id',
        'dokter_id',
        'tanggal_tindakan',
        'sesi_waktu',
        'catatan_kesehatan',
        'status',
        'status_pembayaran',
        'metode_pembayaran',
        'total_biaya',
        'catatan_admin',
        'token',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_tindakan' => 'date',
        'total_biaya' => 'integer',
        'usia_tahun' => 'integer',
        'usia_bulan' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->token)) {
                $model->token = static::generateToken();
            }
            if (empty($model->no_pendaftaran)) {
                $model->no_pendaftaran = static::generateNoPendaftaran();
            }
        });
    }

    public static function generateNoPendaftaran(): string
    {
        $yearCode = date('y');
        $prefix = 'ELN-' . $yearCode . '-';

        $last = static::where('no_pendaftaran', 'LIKE', $prefix . '%')
            ->orderBy('no_pendaftaran', 'desc')
            ->first();

        $next = 1;
        if ($last) {
            $parts = explode('-', $last->no_pendaftaran);
            $lastNum = (int) end($parts);
            $next = $lastNum + 1;
        }

        $candidate = $prefix . str_pad($next, 3, '0', STR_PAD_LEFT);

        while (static::where('no_pendaftaran', $candidate)->exists()) {
            $next++;
            $candidate = $prefix . str_pad($next, 3, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }

    public static function generateToken(): string
    {
        do {
            $token = Str::random(32);
        } while (static::where('token', $token)->exists());

        return $token;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paketSunat()
    {
        return $this->belongsTo(PaketSunat::class);
    }

    public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }

    public function whatsappLogs()
    {
        return $this->hasMany(WhatsappLog::class);
    }

    public function order()
    {
        return $this->hasOne(Order::class);
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'pending' => ['bg' => 'bg-amber-100 text-amber-800 border-amber-300', 'label' => 'Menunggu Verifikasi', 'icon' => 'fa-clock'],
            'dikonfirmasi' => ['bg' => 'bg-blue-100 text-blue-800 border-blue-300', 'label' => 'Dikonfirmasi', 'icon' => 'fa-check-circle'],
            'menunggu_antrean' => ['bg' => 'bg-purple-100 text-purple-800 border-purple-300', 'label' => 'Dalam Antrean', 'icon' => 'fa-users'],
            'sedang_tindakan' => ['bg' => 'bg-emerald-100 text-emerald-800 border-emerald-300', 'label' => 'Sedang Tindakan', 'icon' => 'fa-user-md'],
            'selesai' => ['bg' => 'bg-teal-100 text-teal-800 border-teal-300', 'label' => 'Selesai', 'icon' => 'fa-check-double'],
            'dibatalkan' => ['bg' => 'bg-rose-100 text-rose-800 border-rose-300', 'label' => 'Dibatalkan', 'icon' => 'fa-times-circle'],
            default => ['bg' => 'bg-gray-100 text-gray-800 border-gray-300', 'label' => ucfirst($this->status), 'icon' => 'fa-info-circle'],
        };
    }

    public function getFormattedBiayaAttribute(): string
    {
        return 'Rp ' . number_format($this->total_biaya, 2, ',', '.');
    }

    public function getFormattedUsiaAttribute(): string
    {
        $tahun = (int) $this->usia_tahun;
        $bulan = (int) $this->usia_bulan;

        if ($tahun > 0 && $bulan > 0) {
            return "{$tahun} Tahun {$bulan} Bulan";
        }
        if ($tahun === 0 && $bulan > 0) {
            return "{$bulan} Bulan";
        }

        return "{$tahun} Tahun";
    }

    public function getFormattedUsiaSingkatAttribute(): string
    {
        $tahun = (int) $this->usia_tahun;
        $bulan = (int) $this->usia_bulan;

        if ($tahun > 0 && $bulan > 0) {
            return "{$tahun} Thn {$bulan} Bln";
        }
        if ($tahun === 0 && $bulan > 0) {
            return "{$bulan} Bln";
        }

        return "{$tahun} Thn";
    }

    public function isHomeCare(): bool
    {
        return $this->lokasi_pelayanan === 'rumah';
    }

    public function getLokasiLabelAttribute(): string
    {
        return $this->lokasi_pelayanan === 'rumah' ? 'Di Rumah (Home Visit)' : 'Di Klinik (Rumah Sunat Elnara)';
    }

    public function getLokasiBadgeAttribute(): array
    {
        return $this->lokasi_pelayanan === 'rumah'
            ? ['bg' => 'bg-indigo-100 text-indigo-800 border-indigo-300', 'label' => 'Kunjungan ke Rumah (Home Care)', 'icon' => 'fa-house-medical']
            : ['bg' => 'bg-emerald-100 text-emerald-800 border-emerald-300', 'label' => 'Di Klinik', 'icon' => 'fa-hospital'];
    }
}
