<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_sunat', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket');
            $table->string('metode');
            $table->string('kategori_usia')->default('Anak-anak');
            $table->text('deskripsi');
            $table->text('fasilitas'); // JSON atau baris-baris fasilitas
            $table->unsignedBigInteger('harga');
            $table->string('estimasi_durasi')->default('15 - 20 Menit');
            $table->string('keunggulan')->nullable();
            $table->string('badge')->nullable(); // e.g. 'Paling Populer', 'Tanpa Jahit', 'Terlaris'
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_sunat');
    }
};
