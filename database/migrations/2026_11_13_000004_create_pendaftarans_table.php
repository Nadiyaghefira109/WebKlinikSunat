<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->string('no_pendaftaran')->unique();
            $table->string('no_antrean')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('pengguna')->nullOnDelete();
            
            // Data Pasien Anak
            $table->string('nama_anak');
            $table->string('nik_anak')->nullable();
            $table->date('tanggal_lahir');
            $table->integer('usia_tahun')->default(0);
            $table->integer('usia_bulan')->default(0);
            $table->string('jenis_kelamin')->default('Laki-laki');
            
            // Data Orang Tua / Wali
            $table->string('nama_orang_tua');
            $table->string('no_whatsapp');
            $table->string('email')->nullable();
            $table->text('alamat');

            // Pilihan Layanan
            $table->foreignId('paket_sunat_id')->constrained('paket_sunat')->cascadeOnDelete();
            $table->foreignId('dokter_id')->nullable()->constrained('dokter')->nullOnDelete();
            $table->date('tanggal_tindakan');
            $table->string('sesi_waktu')->default('Sesi Pagi (08:00 - 12:00)');
            
            // Riwayat Kesehatan
            $table->text('catatan_kesehatan')->nullable(); // riwayat alergi obat, pendarahan, dll

            // Status Pelayanan & Administrasi
            $table->enum('status', ['pending', 'dikonfirmasi', 'menunggu_antrean', 'sedang_tindakan', 'selesai', 'dibatalkan'])->default('pending');
            $table->enum('status_pembayaran', ['belum_bayar', 'lunas'])->default('belum_bayar');
            $table->string('metode_pembayaran')->default('Bayar di Klinik (Tunai/Debit/QRIS)');
            $table->unsignedBigInteger('total_biaya');
            $table->text('catatan_admin')->nullable();
            $table->string('token', 64)->unique();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
