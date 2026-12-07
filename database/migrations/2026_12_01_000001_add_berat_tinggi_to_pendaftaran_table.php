<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->date('tanggal_lahir')->nullable()->change();
            $table->string('berat_badan', 20)->nullable()->after('usia_bulan');
            $table->string('tinggi_badan', 20)->nullable()->after('berat_badan');
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropColumn(['berat_badan', 'tinggi_badan']);
        });
    }
};
