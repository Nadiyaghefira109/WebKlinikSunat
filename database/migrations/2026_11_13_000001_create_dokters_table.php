<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokter', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('nama');
            $table->string('gelar')->nullable();
            $table->string('spesialisasi')->default('Praktisi Khitan Modern');
            $table->string('sip')->nullable(); // Surat Izin Praktik
            $table->string('no_hp')->nullable();
            $table->string('hari_praktik')->default('Senin - Sabtu');
            $table->string('jam_praktik')->default('08:00 - 17:00');
            $table->text('biografi')->nullable();
            $table->string('foto')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokter');
    }
};
