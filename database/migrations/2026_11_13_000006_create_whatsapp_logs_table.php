<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_whatsapp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->nullable()->constrained('pendaftaran')->nullOnDelete();
            $table->string('no_whatsapp');
            $table->string('nama_penerima');
            $table->string('jenis_pesan'); // Konfirmasi Pendaftaran, Pengingat Jadwal, Panggilan Antrean
            $table->text('pesan');
            $table->enum('status', ['terkirim', 'terjadwal', 'gagal'])->default('terkirim');
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_whatsapp');
    }
};
