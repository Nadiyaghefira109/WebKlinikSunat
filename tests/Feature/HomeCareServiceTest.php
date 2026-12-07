<?php

namespace Tests\Feature;

use App\Models\PaketSunat;
use App\Models\Pendaftaran;
use App\Services\WhatsAppService;
use Tests\TestCase;

class HomeCareServiceTest extends TestCase
{
    public function test_pendaftaran_home_care_dengan_cod_berhasil_dan_disimpan(): void
    {
        $paket = PaketSunat::first();
        $tgl = now()->addDays(20)->format('Y-m-d');
        Pendaftaran::where('nama_anak', 'Fatih Al-Ayyubi')->delete();
        Pendaftaran::whereDate('tanggal_tindakan', $tgl)->where('lokasi_pelayanan', 'rumah')->delete();

        $payload = [
            'nama_anak' => 'Fatih Al-Ayyubi',
            'nik_anak' => '1871011234567890',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '2018-05-10',
            'nama_orang_tua' => 'Hendra Setiawan',
            'no_whatsapp' => '081234567899',
            'email' => 'hendra@example.com',
            'alamat' => 'Perumahan Griya Indah Blok C No 12, Rajabasa',
            'lokasi_pelayanan' => 'rumah',
            'patokan_lokasi' => 'Depan Masjid Al-Ikhlas, pagar hitam',
            'paket_sunat_id' => $paket->id,
            'tanggal_tindakan' => $tgl,
            'sesi_waktu' => 'Pagi (08:00 - 12:00)',
            'metode_pembayaran' => 'COD',
        ];

        $response = $this->post(route('pendaftaran.store'), $payload);

        $response->assertStatus(302);

        $pendaftaran = Pendaftaran::where('nama_anak', 'Fatih Al-Ayyubi')->latest()->first();
        $this->assertNotNull($pendaftaran);
        $this->assertEquals('rumah', $pendaftaran->lokasi_pelayanan);
        $this->assertEquals('Depan Masjid Al-Ikhlas, pagar hitam', $pendaftaran->patokan_lokasi);
        $this->assertEquals('Bayar Tunai ke Dokter di Rumah (COD)', $pendaftaran->metode_pembayaran);
        $this->assertTrue($pendaftaran->isHomeCare());
        $this->assertNull($pendaftaran->no_antrean);

        // Test E-Tiket Render
        $tiketResponse = $this->get(route('pendaftaran.tiket', $pendaftaran->token));
        $tiketResponse->assertStatus(200);
        $tiketResponse->assertSee('Home Care');
        $tiketResponse->assertSee('data-copy="' . $pendaftaran->no_pendaftaran . '"', false);
        $tiketResponse->assertSee('Salin Nomor Registrasi');
        $tiketResponse->assertDontSee('Nomor Antrean Tindakan');
        $tiketResponse->assertSee('Depan Masjid Al-Ikhlas, pagar hitam');
        $tiketResponse->assertSee('Bayar Tunai ke Dokter di Rumah (COD)');

        // Test WhatsApp Notification Formatting
        $log = WhatsAppService::sendKonfirmasiPendaftaran($pendaftaran);
        $this->assertStringContainsString('Panggilan ke Rumah (Home Care)', $log->pesan);
        $this->assertStringContainsString('PANDUAN HOME CARE', $log->pesan);
        $this->assertStringContainsString('Depan Masjid Al-Ikhlas, pagar hitam', $log->pesan);
    }
}
