<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->enum('lokasi_pelayanan', ['klinik', 'rumah'])->default('klinik')->after('paket_sunat_id');
            $table->text('patokan_lokasi')->nullable()->after('alamat');
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropColumn(['lokasi_pelayanan', 'patokan_lokasi']);
        });
    }
};
