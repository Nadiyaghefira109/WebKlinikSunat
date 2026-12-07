<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappLog extends Model
{
    protected $table = 'log_whatsapp';

    use HasFactory;

    protected $fillable = [
        'pendaftaran_id',
        'no_whatsapp',
        'nama_penerima',
        'jenis_pesan',
        'pesan',
        'status',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }
}
