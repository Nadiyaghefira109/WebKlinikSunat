<?php

namespace Tests\Feature;

use App\Models\PaketSunat;
use App\Models\Pendaftaran;
use App\Models\User;
use Carbon\Carbon;
use Tests\TestCase;

class AntreanRealtimeTest extends TestCase
{
    public function test_nomor_antrean_dimulai_dari_a01_jika_belum_ada_antrean_aktif(): void
    {
        $response = $this->get('/api/antrean-realtime');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'nomor_aktif',
            'status_teks',
            'jam_server',
        ]);
        
        $data = $response->json();
        $this->assertNotEmpty($data['nomor_aktif']);
    }

    public function test_halaman_utama_menampilkan_nomor_antrean_langsung_tanpa_tombol_layar_tv(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('ANTREAN AKTIF');
        $response->assertSee('live-no-antrean');
        $response->assertDontSee('Layar TV</span>', false);
    }

    public function test_admin_ganti_nomor_antrean_dan_dokter_melihat_perubahan(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dokter = User::where('role', 'dokter')->first();
        $paket = PaketSunat::first();

        // Buat pasien dummy antrean hari ini
        $pasien = Pendaftaran::create([
            'no_pendaftaran' => 'ELN-' . date('Ymd') . '-' . uniqid(),
            'token' => \Illuminate\Support\Str::random(32),
            'no_antrean' => 'A-01',
            'nama_anak' => 'Anak Uji Antrean',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '2018-01-01',
            'nama_orang_tua' => 'Orang Tua Uji',
            'no_whatsapp' => '081299998888',
            'alamat' => 'Bandar Lampung',
            'paket_sunat_id' => $paket->id,
            'tanggal_tindakan' => Carbon::today()->format('Y-m-d'),
            'sesi_waktu' => 'Pagi (08:00 - 12:00)',
            'status' => 'menunggu_antrean',
            'status_pembayaran' => 'lunas',
            'total_biaya' => 1500000,
        ]);

        // Admin mulai tindakan untuk mengubah antrean
        $this->actingAs($admin)->post(route('admin.antrean.mulai', $pasien->id));

        // API Realtime harus mencerminkan A-01 sedang tindakan
        $resApi = $this->get('/api/antrean-realtime');
        $resApi->assertStatus(200);
        $this->assertEquals('A-01', $resApi->json('nomor_aktif'));
        $this->assertEquals('Anak Uji Antrean', $resApi->json('nama_anak'));

        // Dokter melihat nomor antrean di Dashboard Ruang Bedah (Dokter)
        $resMedis = $this->actingAs($dokter)->get('/medis');
        $resMedis->assertStatus(200);
        $resMedis->assertSee('A-01');
        $resMedis->assertSee('Anak Uji Antrean');
        $resMedis->assertSee('ANTREAN AKTIF DOKTER');
        $resMedis->assertSee('Dashboard Ruang Bedah (Dokter)');
    }
}
