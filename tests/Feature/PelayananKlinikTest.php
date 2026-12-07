<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\PaketSunat;
use App\Models\Pendaftaran;
use App\Models\Setting;
use App\Models\Ulasan;
use App\Models\User;
use App\Models\WhatsappLog;
use App\Services\ProfileImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PelayananKlinikTest extends TestCase
{
    // Skenario 1: Informasi Klinik
    public function test_01_informasi_klinik_tampil_di_halaman_utama(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('RUMAH SUNAT ELNARA');
        $response->assertSee('Klinik El Medika');
        $response->assertDontSee('Daftar Sunat Online');
    }

    // Skenario 2: Informasi Paket Layanan
    public function test_02_halaman_daftar_paket_sunat_tampil(): void
    {
        $response = $this->get('/paket-layanan');
        $response->assertStatus(200);
        $response->assertSee('Paket Khitan Modern');
    }

    // Skenario 3: Detail Paket & Biaya
    public function test_03_informasi_biaya_dan_fasilitas_tersedia(): void
    {
        $paket = PaketSunat::first();
        $response = $this->get('/paket-layanan');
        $response->assertStatus(200);
        $response->assertSee($paket->nama_paket);
    }

    // Skenario 4: Jadwal Pelayanan & Dokter
    public function test_04_halaman_jadwal_dokter_tampil(): void
    {
        $response = $this->get('/jadwal-dokter');
        $response->assertStatus(200);
        $response->assertSee('Jadwal Praktik Dokter');
        $response->assertSee('Dr. Andrianus Mooy');
        $response->assertDontSee('Dr. M. Yusuf Pratama');
        $response->assertDontSee('Pilih Dokter & Daftar');
        $this->assertEquals(1, Dokter::count());
    }

    // Skenario 5: Halaman Registrasi / Login Form
    public function test_05_halaman_login_dan_autentikasi_tersedia(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Portal Masuk Petugas');
    }

    // Skenario 6: Login Berhasil dengan Kredensial Valid
    public function test_06_login_berhasil_untuk_admin(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@elnara.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    // Skenario 7: Login Gagal dengan Kredensial Salah
    public function test_07_login_gagal_kredensial_salah(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@elnara.com',
            'password' => 'passwordsalah123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    // Skenario 8: Pendaftaran Pasien Mandiri Valid
    public function test_08_pendaftaran_pasien_online_berhasil(): void
    {
        $paket = PaketSunat::first();

        $response = $this->post('/daftar-sunat', [
            'nama_anak' => 'Ananda Fatih Ramadhan',
            'tanggal_lahir' => '2017-04-10',
            'jenis_kelamin' => 'Laki-laki',
            'nama_orang_tua' => 'Bapak Bambang',
            'no_whatsapp' => '081234567890',
            'alamat' => 'Jl. Teuku Umar No. 10, Bandar Lampung',
            'paket_sunat_id' => $paket->id,
            'tanggal_tindakan' => date('Y-m-d', strtotime('+2 days')),
            'sesi_waktu' => 'Sesi Pagi (08:00 - 12:00)',
            'metode_pembayaran' => 'Bayar di Kasir Klinik',
        ]);

        $this->assertDatabaseHas('pendaftaran', [
            'nama_anak' => 'Ananda Fatih Ramadhan',
            'nama_orang_tua' => 'Bapak Bambang',
        ]);

        $pendaftaran = Pendaftaran::where('nama_anak', 'Ananda Fatih Ramadhan')->latest()->first();
        $response->assertRedirect(route('pendaftaran.tiket', $pendaftaran->token));
    }

    // Skenario 9: Validasi Pendaftaran (Kolom Wajib Kosong Ditolak)
    public function test_09_validasi_pendaftaran_menolak_kolom_kosong(): void
    {
        $response = $this->post('/daftar-sunat', [
            'nama_anak' => '',
            'nama_orang_tua' => '',
        ]);

        $response->assertSessionHasErrors(['nama_anak', 'nama_orang_tua', 'no_whatsapp', 'paket_sunat_id']);
    }

    // Skenario 10: Pengelolaan Pasien oleh Admin
    public function test_10_admin_dapat_melihat_detail_pendaftaran(): void
    {
        $admin = User::where('role', 'admin')->first();
        $pendaftaran = Pendaftaran::first();

        $response = $this->actingAs($admin)->get("/admin/pendaftaran/{$pendaftaran->id}");
        $response->assertStatus(200);
        $response->assertSee($pendaftaran->nama_anak);
    }

    // Skenario 11: Dashboard Ruang Bedah (Dokter) oleh Tenaga Medis
    public function test_11_tenaga_medis_dapat_mengakses_dashboard_tindakan(): void
    {
        $dokter = User::where('role', 'dokter')->first();

        $response = $this->actingAs($dokter)->get('/medis');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Ruang Bedah (Dokter)');
        $response->assertSee('Pasien Tindakan Hari Ini');
    }

    // Skenario 12: Pengelolaan Paket oleh Admin
    public function test_12_admin_dapat_mengakses_manajemen_paket(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get('/admin/paket');
        $response->assertStatus(200);
        $response->assertSee('Paket Sunat & Estimasi Tarif');
    }

    // Skenario 13: Perbaruan Status Pendaftaran
    public function test_13_admin_dapat_memperbarui_status_pendaftaran(): void
    {
        $admin = User::where('role', 'admin')->first();
        $pendaftaran = Pendaftaran::first();

        $response = $this->actingAs($admin)->patch("/admin/pendaftaran/{$pendaftaran->id}/status", [
            'status' => 'dikonfirmasi',
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals('dikonfirmasi', $pendaftaran->fresh()->status);
    }

    // Skenario 14: WhatsApp Gateway Log Tercatat Otomatis
    public function test_14_whatsapp_gateway_log_tercatat(): void
    {
        $this->assertGreaterThan(0, WhatsappLog::count());
    }

    // Skenario 15: Pembatasan Hak Akses (Guest tidak bisa akses admin)
    public function test_15_pembatasan_hak_akses_mencegah_tamu_ke_admin(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/login');
    }

    // Skenario 16: Pengguna Login Dapat Melihat Profil & Email
    public function test_16_pengguna_login_dapat_mengakses_halaman_profil_dan_melihat_email(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get('/profil');
        $response->assertStatus(200);
        $response->assertSee($admin->email);
        $response->assertSee('Pengaturan Profil');
        $response->assertSee('Ubah Kata Sandi Akun');
    }

    // Skenario 17: Pengguna Dapat Memperbarui Kata Sandi dengan Aman
    public function test_17_pengguna_dapat_memperbarui_kata_sandi_dengan_aman(): void
    {
        $uniqueEmail = 'user_' . uniqid() . '@elnara.com';
        $user = User::create([
            'name' => 'Staf Pengujian Sandi',
            'email' => $uniqueEmail,
            'password' => Hash::make('oldpassword123'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->put('/profil/password', [
            'current_password' => 'oldpassword123',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ]);

        $response->assertSessionHas('success');
        $this->assertTrue(Hash::check('newpassword456', $user->fresh()->password));
    }

    // Skenario 18: Gagal Ubah Kata Sandi Jika Sandi Lama Salah
    public function test_18_gagal_ubah_kata_sandi_jika_sandi_lama_salah(): void
    {
        $uniqueEmail = 'user_' . uniqid() . '@elnara.com';
        $user = User::create([
            'name' => 'Staf Pengujian Sandi Salah',
            'email' => $uniqueEmail,
            'password' => Hash::make('oldpassword123'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->put('/profil/password', [
            'current_password' => 'passwordsalah',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ]);

        $response->assertSessionHasErrors('current_password');
    }

    // Skenario 19: Admin Dapat Mengakses Riwayat Pesanan Selesai & Sidebar Ruang Bedah (Dokter)
    public function test_19_admin_dapat_mengakses_riwayat_pesanan_selesai(): void
    {
        $admin = User::where('role', 'admin')->first();
        $pendaftaran = Pendaftaran::first();
        $pendaftaran->update(['status' => 'selesai']);

        $response = $this->actingAs($admin)->get('/admin/pendaftaran/riwayat');
        $response->assertStatus(200);
        $response->assertSee('Riwayat Pesanan Selesai');
        $response->assertSee($pendaftaran->nama_anak);
        $response->assertSee('Dashboard Ruang Bedah (Dokter)');
    }

    // Skenario 20: Pengunjung Dapat Mengirim Ulasan Kepuasan & Bintang
    public function test_20_pengunjung_dapat_mengirim_ulasan_dan_rating_bintang(): void
    {
        $response = $this->post('/ulasan', [
            'nama_orang_tua' => 'Ibu Maya Lestari',
            'nama_anak' => 'Kenzo (7 Tahun)',
            'rating' => 5,
            'komentar' => 'Sangat puas dengan pelayanan sunat di Elnara. Dokter ramah dan anak tidak cemas.',
        ]);

        $response->assertSessionHas('ulasan_success');
        $this->assertDatabaseHas('ulasan', [
            'nama_orang_tua' => 'Ibu Maya Lestari',
            'rating' => 5,
        ]);
    }

    // Skenario 21: Layar TV Display Antrean Publik Tampil Tanpa Error
    public function test_21_display_antrean_layar_tv_tampil_tanpa_error(): void
    {
        $response = $this->get('/display-antrean');
        $response->assertStatus(200);
        $response->assertSee('RUMAH SUNAT ELNARA');
        $response->assertSee('Dr. Andrianus Mooy');

        $apiResponse = $this->get('/api/antrean-realtime');
        $apiResponse->assertStatus(200);
        $apiResponse->assertJsonStructure([
            'nomor_aktif',
            'nama_anak',
            'status_teks',
            'paket',
            'dokter',
        ]);
    }

    // Skenario 22: Admin Kelola Status Antrean Aktif/Non-Aktif & Slider Clean
    public function test_22_admin_toggle_status_antrean_dan_slider_bersih(): void
    {
        $admin = User::where('role', 'admin')->first();

        // Pastikan elemen carousel (dots, 1/4, prev/next) sudah dihapus dari beranda
        $homeRes = $this->get('/');
        $homeRes->assertStatus(200);
        $homeRes->assertDontSee('hero-dot');
        $homeRes->assertDontSee('hero-prev-btn');
        $homeRes->assertDontSee('hero-next-btn');
        $homeRes->assertDontSee('1 / 4');

        // Default aktif
        $homeRes->assertSee('ANTREAN AKTIF');

        // Admin menonaktifkan antrean (saat klinik tutup/belum mulai)
        $toggleOff = $this->actingAs($admin)->post(route('admin.antrean.toggleStatus'));
        $toggleOff->assertRedirect();

        $homeOff = $this->get('/');
        $homeOff->assertStatus(200);
        $homeOff->assertSee('ANTREAN NON-AKTIF');
        $homeOff->assertSee('Rumah Sunat Tutup / Belum Mulai');

        $apiOff = $this->get('/api/antrean-realtime');
        $apiOff->assertJson([
            'antrean_aktif' => false,
            'nomor_aktif' => '-',
        ]);

        // Admin mengaktifkan kembali antrean (saat klinik buka)
        $toggleOn = $this->actingAs($admin)->post(route('admin.antrean.toggleStatus'));
        $toggleOn->assertRedirect();

        $homeOn = $this->get('/');
        $homeOn->assertStatus(200);
        $homeOn->assertSee('ANTREAN AKTIF');

        $apiOn = $this->get('/api/antrean-realtime');
        $apiOn->assertJson([
            'antrean_aktif' => true,
        ]);
    }

    // Skenario 23: Pendaftaran Usia/BB/TB Tanpa Tanggal Lahir, Tampilan Tiket Bersih, & Proteksi Bentrok Home Care
    public function test_23_pendaftaran_usia_bb_tb_dan_proteksi_jadwal_homecare(): void
    {
        $paket = PaketSunat::first();
        $tgl = now()->addDays(25)->format('Y-m-d');
        Pendaftaran::where('nama_anak', 'Fathan Pasien Uji')->delete();
        Pendaftaran::whereDate('tanggal_tindakan', $tgl)->where('lokasi_pelayanan', 'rumah')->delete();
        $sesi = 'Sesi Pagi (08:00 - 12:00)';

        // Form create tidak menampilkan Khitan Bayi Putri, tanggal lahir, dan alamat email
        $createRes = $this->get('/daftar-sunat');
        $createRes->assertStatus(200);
        $createRes->assertDontSee('Khitan Bayi Putri');
        $createRes->assertDontSee('Alamat Email (Opsional)');
        $createRes->assertSee('Usia Pasien');
        $createRes->assertSee('Berat Badan');
        $createRes->assertSee('Tinggi Badan');
        $createRes->assertDontSee('<i class="fa-solid fa-angle-right text-xs text-emerald-500"></i> Login Staff', false);

        // Pendaftaran Home Care pertama berhasil
        $res1 = $this->post('/daftar-sunat', [
            'nama_anak' => 'Fathan Pasien Uji',
            'usia_tahun' => 8,
            'berat_badan' => 26.5,
            'tinggi_badan' => 128,
            'nama_orang_tua' => 'Bapak Andi',
            'no_whatsapp' => '081234560001',
            'alamat' => 'Jl. Pramuka No. 12',
            'lokasi_pelayanan' => 'rumah',
            'paket_sunat_id' => $paket->id,
            'tanggal_tindakan' => $tgl,
            'sesi_waktu' => $sesi,
        ]);
        $res1->assertRedirect();

        $pasien1 = Pendaftaran::where('nama_anak', 'Fathan Pasien Uji')->first();
        $this->assertNotNull($pasien1);
        $this->assertNull($pasien1->tanggal_lahir);
        $this->assertEquals(8, $pasien1->usia_tahun);
        $this->assertEquals(26.5, (float) $pasien1->berat_badan);

        // Cek halaman E-Tiket sesuai perubahan UI & mengarah ke nomor WA 085783323019
        $tiketRes = $this->get(route('pendaftaran.tiket', $pasien1->token));
        $tiketRes->assertStatus(200);
        $tiketRes->assertSee('phone=6285783323019', false);
        $tiketRes->assertSee('Nama Pasien:');
        $tiketRes->assertDontSee('BELUM LUNAS');
        $tiketRes->assertDontSee('Status Pendaftaran:');
        $tiketRes->assertDontSee('Terima kasih atas kepercayaan Anda');

        // API Cek Home Care menyatakan tidak tersedia pada tanggal & sesi yang sama
        $cekRes = $this->getJson(route('api.cek.homecare', [
            'lokasi_pelayanan' => 'rumah',
            'tanggal_tindakan' => $tgl,
            'sesi_waktu' => $sesi,
        ]));
        $cekRes->assertStatus(200)->assertJson(['available' => false]);

        // Pendaftaran Home Care kedua di tanggal & sesi sama ditolak
        $res2 = $this->post('/daftar-sunat', [
            'nama_anak' => 'Pasien Bentrok',
            'usia_tahun' => 6,
            'berat_badan' => 20,
            'tinggi_badan' => 115,
            'nama_orang_tua' => 'Ibu Sari',
            'no_whatsapp' => '081234560002',
            'alamat' => 'Jl. Z.A. Pagar Alam No. 5',
            'lokasi_pelayanan' => 'rumah',
            'paket_sunat_id' => $paket->id,
            'tanggal_tindakan' => $tgl,
            'sesi_waktu' => $sesi,
        ]);
        $res2->assertSessionHasErrors('sesi_waktu');
        $this->assertDatabaseMissing('pendaftaran', ['nama_anak' => 'Pasien Bentrok']);

        // Ketika status pasien selesai, tiket berubah hitam-putih (grayscale + PESANAN SELESAI)
        $pasien1->update(['status' => 'selesai']);
        $tiketSelesaiRes = $this->get(route('pendaftaran.tiket', $pasien1->token));
        $tiketSelesaiRes->assertStatus(200);
        $tiketSelesaiRes->assertSee('PESANAN SELESAI');
        $tiketSelesaiRes->assertSee('grayscale');

        // Tabel daftar pasien admin menampilkan kolom penting (Nama Pasien, No. Antrean, Tanggal Tindakan, Status Pelayanan, Aksi)
        $admin = User::where('role', 'admin')->first();
        $listRes = $this->actingAs($admin)->get('/admin/pendaftaran');
        $listRes->assertStatus(200);
        $listRes->assertSee('Nama Pasien');
        $listRes->assertDontSee('<th class="py-3.5 px-6 whitespace-nowrap">No. Pendaftaran</th>', false);
        $listRes->assertSee('No. Antrean');
        $listRes->assertSee('Tanggal Tindakan');
        $listRes->assertSee('Status Pelayanan');
        $listRes->assertDontSee('Pasien Anak');
        $listRes->assertDontSee('Orang Tua / No. WA');
        $listRes->assertDontSee('Status Bayar');
        $listRes->assertSee('Lokasi Antrean (Klinik / Home Care)');
    }

    // Skenario 24: Menu Tetap Cek Status, Banner Kembali Semula, & Hapus Hotline WA
    public function test_24_cek_status_dan_banner_kembali_semula(): void
    {
        // Home: tidak ada Hotline WA, menu tetap Cek Status, banner E-Tiket Tersimpan kembali seperti semula
        $homeRes = $this->get('/');
        $homeRes->assertStatus(200);
        $homeRes->assertDontSee('Hubungi Hotline');
        $homeRes->assertDontSee('Hotline WA: 0812-7890-1234');
        $homeRes->assertSee('Cek Status');
        $homeRes->assertDontSee('Cek Antrean');
        $homeRes->assertSee('E-Tiket Tersimpan');
        $homeRes->assertSee('Pendaftaran Anda Belum Dikonfirmasi');
        $homeRes->assertSee('Buka Kembali E-Tiket');

        // Halaman Lacak Status kembali ke judul & tampilan semula
        $lacakRes = $this->get('/lacak-pendaftaran');
        $lacakRes->assertStatus(200);
        $lacakRes->assertSee('Cek Status & E-Tiket Pendaftaran', false);

        // Pendaftaran paket Program Sosial / Anak Yatim (Rp 0) berhasil tanpa exception Nominal pembayaran tidak valid: Rp 0
        $paketGratis = PaketSunat::where('harga', 0)->first();
        if (!$paketGratis) {
            $paketGratis = PaketSunat::create([
                'nama_paket' => 'Program Sosial Yatim Piatu',
                'metode' => 'Super Klamp / Laser',
                'harga' => 0,
                'deskripsi' => 'Khitan gratis khusus yatim piatu dan dhuafa',
                'is_active' => true,
            ]);
        }

        $tglYatim = now()->addDays(28)->format('Y-m-d');
        Pendaftaran::where('nama_anak', 'Ananda Yatim Uji')->delete();

        $resGratis = $this->post('/daftar-sunat', [
            'nama_anak' => 'Ananda Yatim Uji',
            'usia_tahun' => 9,
            'berat_badan' => 25,
            'tinggi_badan' => 125,
            'nama_orang_tua' => 'Ibu Amina',
            'no_whatsapp' => '081299990000',
            'alamat' => 'Jl. Kebun Jeruk No. 7',
            'lokasi_pelayanan' => 'klinik',
            'paket_sunat_id' => $paketGratis->id,
            'tanggal_tindakan' => $tglYatim,
            'sesi_waktu' => 'Sesi Pagi (08:00 - 12:00)',
        ]);
        $resGratis->assertRedirect();

        $pYatim = Pendaftaran::where('nama_anak', 'Ananda Yatim Uji')->firstOrFail();
        $this->assertEquals(0, $pYatim->total_biaya);
        $this->assertEquals('Program Sosial (Gratis - Verifikasi Klinik)', $pYatim->metode_pembayaran);

        $tiketYatim = $this->get(route('pendaftaran.tiket', $pYatim->token));
        $tiketYatim->assertStatus(200);
        $tiketYatim->assertSee('phone=6285783323019', false);
    }

    // Skenario 25: Menu Log WhatsApp Dihilangkan & Notifikasi Admin Pendaftar Baru Aktif
    public function test_25_menu_log_whatsapp_dihilangkan_dan_notifikasi_admin_aktif(): void
    {
        $admin = User::where('role', 'admin')->first();

        // Customer baru mendaftar -> muncul di Notifikasi Dashboard & API polling Admin
        $paket = PaketSunat::where('harga', '>', 0)->first();
        $this->post('/daftar-sunat', [
            'nama_anak' => 'Ananda Notif Baru',
            'usia_tahun' => 7,
            'nama_orang_tua' => 'Bapak Notif',
            'no_whatsapp' => '081355554444',
            'alamat' => 'Jl. Melati No. 12',
            'lokasi_pelayanan' => 'klinik',
            'paket_sunat_id' => $paket->id,
            'tanggal_tindakan' => now()->addDays(29)->format('Y-m-d'),
            'sesi_waktu' => 'Sesi Sore (15:00 - 18:00)',
        ])->assertRedirect();

        $dashboard = $this->actingAs($admin)->get('/admin');
        $dashboard->assertStatus(200);
        $dashboard->assertDontSee('Kelola Semua Pendaftar Baru');
        $dashboard->assertSee('Ananda Notif Baru');
        $dashboard->assertSee('admin-notif-btn', false);
        $dashboard->assertDontSee('Log WhatsApp Gateway');

        $this->actingAs($admin)->get('/admin/whatsapp')->assertStatus(404);

        $notifApi = $this->actingAs($admin)->getJson('/admin/api/notifikasi-pendaftar');
        $notifApi->assertStatus(200);
        $notifApi->assertJsonFragment(['nama_anak' => 'Ananda Notif Baru']);
        $this->assertGreaterThanOrEqual(1, $notifApi->json('pending_count'));
    }

    // Skenario 26: Semua Profil (Admin, Dokter, Manajemen Tenaga Medis) Bisa Upload, Edit, dan Hapus Gambar
    public function test_26_semua_profil_bisa_upload_edit_dan_hapus_gambar(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dokterUser = User::where('role', 'dokter')->first();
        $dokter = Dokter::where('user_id', $dokterUser->id)->firstOrFail();

        // 1. Admin upload & edit foto profil via /profil
        $adminFoto = UploadedFile::fake()->image('admin_profil.png', 200, 200);
        $this->actingAs($admin)->put('/profil', [
            'name' => $admin->name,
            'email' => $admin->email,
            'phone' => $admin->phone,
            'avatar' => $adminFoto,
        ])->assertRedirect('/profil');

        $admin->refresh();
        $this->assertNotNull($admin->avatar);
        $this->assertStringStartsWith('uploads/avatars/', $admin->avatar);
        $this->assertFileExists(public_path($admin->avatar));

        $adminPage = $this->actingAs($admin)->get('/admin');
        $adminPage->assertSee($admin->avatar, false);

        // Hapus foto admin
        $oldAdminAvatar = $admin->avatar;
        $this->actingAs($admin)->put('/profil', [
            'name' => $admin->name,
            'email' => $admin->email,
            'phone' => $admin->phone,
            'hapus_avatar' => 1,
        ])->assertRedirect('/profil');

        $admin->refresh();
        $this->assertNull($admin->avatar);
        $this->assertFileDoesNotExist(public_path($oldAdminAvatar));

        // 2. Dokter upload foto profil via /profil (tersinkron dengan Dokter->foto & tampil di /jadwal-dokter)
        $dokterFoto = UploadedFile::fake()->image('dokter_profil.jpg', 200, 200);
        $this->actingAs($dokterUser)->put('/profil', [
            'name' => $dokterUser->name,
            'email' => $dokterUser->email,
            'phone' => $dokterUser->phone,
            'avatar' => $dokterFoto,
        ])->assertRedirect('/profil');

        $dokterUser->refresh();
        $dokter->refresh();
        $this->assertNotNull($dokterUser->avatar);
        $this->assertEquals($dokterUser->avatar, $dokter->foto);
        $this->assertFileExists(public_path($dokter->foto));

        $this->get('/jadwal-dokter')->assertSee($dokter->foto, false);

        // 3. Admin mengedit foto dokter via /admin/dokter/{id} dan membersihkan file uji
        $dokterFotoBaru = UploadedFile::fake()->image('dokter_baru.webp', 200, 200);
        $oldDokterFoto = $dokter->foto;

        $this->actingAs($admin)->put(route('admin.dokter.update', $dokter->id), [
            'nama' => $dokter->nama,
            'gelar' => $dokter->gelar,
            'spesialisasi' => $dokter->spesialisasi,
            'sip' => $dokter->sip,
            'no_hp' => $dokter->no_hp,
            'hari_praktik' => $dokter->hari_praktik,
            'jam_praktik' => $dokter->jam_praktik,
            'biografi' => $dokter->biografi,
            'foto' => $dokterFotoBaru,
            'is_active' => 1,
        ])->assertRedirect(route('admin.dokter.index'));

        $dokter->refresh();
        $dokterUser->refresh();
        $this->assertStringStartsWith('uploads/dokter/', $dokter->foto);
        $this->assertEquals($dokter->foto, $dokterUser->avatar);
        $this->assertFileDoesNotExist(public_path($oldDokterFoto));
        $this->assertFileExists(public_path($dokter->foto));

        $this->actingAs($admin)->get(route('admin.dokter.index'))->assertSee($dokter->foto, false);

        // Hapus foto dokter agar workspace bersih
        $finalFoto = $dokter->foto;
        $this->actingAs($admin)->put(route('admin.dokter.update', $dokter->id), [
            'nama' => $dokter->nama,
            'gelar' => $dokter->gelar,
            'spesialisasi' => $dokter->spesialisasi,
            'sip' => $dokter->sip,
            'no_hp' => $dokter->no_hp,
            'hari_praktik' => $dokter->hari_praktik,
            'jam_praktik' => $dokter->jam_praktik,
            'biografi' => $dokter->biografi,
            'hapus_foto' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.dokter.index'));

        ProfileImageService::delete($finalFoto);
        $this->assertNull($dokter->fresh()->foto);
        $this->assertNull($dokterUser->fresh()->avatar);
    }

    // Skenario 27: Admin Dapat Mengunggah & Mengedit Poster Pembuka Website
    public function test_27_admin_kelola_poster_pembuka_website(): void
    {
        $admin = User::where('role', 'admin')->first();

        // Pastikan kondisi awal bersih
        Setting::setValue('poster_aktif', '1');
        Setting::setValue('poster_image', 'images/poster-dr-mooy.jpg');

        $uploadedPath = null;
        try {
            // 1. Default beranda menampilkan poster pembuka
            $homeDefault = $this->get('/');
            $homeDefault->assertStatus(200);
            $homeDefault->assertSee('welcome-poster-modal', false);
            $homeDefault->assertSee('images/poster-dr-mooy.jpg', false);

            // 2. Admin membuka halaman kelola poster & mengunggah poster custom baru
            $this->actingAs($admin)->get('/admin/poster')->assertStatus(200)->assertSee('Poster Pembuka Website');

            $posterFile = UploadedFile::fake()->image('promo_khitan.png', 600, 800);
            $this->actingAs($admin)->put('/admin/poster', [
                'poster_aktif' => 1,
                'poster_image' => $posterFile,
                'poster_judul' => 'Promo Khitan Liburan Sekolah',
                'poster_deskripsi' => 'Daftar sekarang untuk kuota terbatas minggu ini.',
                'poster_tombol_teks' => 'Daftar Promo',
                'poster_tombol_url' => '/daftar-sunat',
            ])->assertRedirect('/admin/poster');

            $uploadedPath = Setting::getValue('poster_image');
            $this->assertStringStartsWith('uploads/posters/', $uploadedPath);
            $this->assertFileExists(public_path($uploadedPath));

            $homeCustom = $this->get('/');
            $homeCustom->assertStatus(200);
            $homeCustom->assertSee($uploadedPath, false);
            $homeCustom->assertSee('Promo Khitan Liburan Sekolah');
            $homeCustom->assertSee('Daftar Promo');

            // 3. Admin dapat menonaktifkan poster & reset ke default (beserta pembersihan file uji)
            $this->actingAs($admin)->put('/admin/poster', [
                'poster_aktif' => 0,
                'reset_default' => 1,
                'poster_judul' => '',
                'poster_deskripsi' => '',
            ])->assertRedirect('/admin/poster');

            $this->assertFileDoesNotExist(public_path($uploadedPath));
            $this->get('/')->assertDontSee('welcome-poster-modal', false);
        } finally {
            ProfileImageService::delete($uploadedPath);
            Setting::setValue('poster_aktif', '1');
            Setting::setValue('poster_image', 'images/poster-dr-mooy.jpg');
            Setting::setValue('poster_judul', '');
            Setting::setValue('poster_deskripsi', '');
        }
    }

    // Skenario 28: Pilihan Paket Khitan Didahulukan & Home Care Khusus Paket Khusus
    public function test_28_urutan_paket_khitan_sebelum_lokasi_dan_homecare_hanya_paket_khusus(): void
    {
        $res = $this->get('/daftar-sunat');
        $res->assertStatus(200);

        $html = $res->getContent();
        $posPaket = strpos($html, 'Pilihan Paket Khitan &amp; Praktisi');
        if ($posPaket === false) {
            $posPaket = strpos($html, 'Pilihan Paket Khitan & Praktisi');
        }
        $posLokasi = strpos($html, 'Pilihan Lokasi Tindakan Sunat');

        $this->assertNotFalse($posPaket);
        $this->assertNotFalse($posLokasi);
        $this->assertLessThan($posLokasi, $posPaket, 'Pilihan Paket Khitan harus didahulukan sebelum Pilihan Lokasi Tindakan');

        // Default terpilih bukan Paket Khusus -> kartu Home Care disembunyikan
        $res->assertSee('id="info-klinik-only" class=" p-3.5', false);
        $res->assertSee('data-supports-homecare="1"', false);
        $res->assertSee('data-supports-homecare="0"', false);

        // Jika membuka /daftar-sunat dengan ?paket_id= milik Paket Khusus, opsi Home Care langsung tampil
        $paketKhusus = PaketSunat::where('nama_paket', 'like', '%Khusus%')->first();
        if ($paketKhusus) {
            $resKhusus = $this->get('/daftar-sunat?paket_id=' . $paketKhusus->id);
            $resKhusus->assertStatus(200);
            $resKhusus->assertSee('id="info-klinik-only" class="hidden p-3.5', false);
        }
    }

    // Skenario 29: Usia Pasien Satu Pilihan Mulai dari Bulan hingga Tahun
    public function test_29_usia_pasien_bisa_memilih_tahun_dan_bulan(): void
    {
        $createRes = $this->get('/daftar-sunat');
        $createRes->assertStatus(200);
        $createRes->assertSee('name="usia_pasien"', false);
        $createRes->assertDontSee('name="usia_tahun"', false);
        $createRes->assertDontSee('name="usia_bulan"', false);
        $createRes->assertSee('1 Bulan');
        $createRes->assertSee('11 Bulan');
        $createRes->assertSee('1 Tahun');

        // Urutan opsi dimulai dari bulan (1 Bulan) baru tahun (1 Tahun)
        $html = $createRes->getContent();
        $this->assertLessThan(strpos($html, '>1 Tahun<'), strpos($html, '>1 Bulan<'));

        $paket = PaketSunat::where('harga', '>', 0)->first();
        Pendaftaran::whereIn('nama_anak', ['Anak Tujuh Tahun', 'Bayi Enam Bulan'])->delete();

        // 1. Daftar pasien bayi usia 6 Bulan menggunakan dropdown tunggal usia_pasien (0-6)
        $this->post('/daftar-sunat', [
            'nama_anak' => 'Bayi Enam Bulan',
            'usia_pasien' => '0-6',
            'nama_orang_tua' => 'Bapak Dani',
            'no_whatsapp' => '081288882222',
            'alamat' => 'Jl. Anggrek No. 8',
            'lokasi_pelayanan' => 'klinik',
            'paket_sunat_id' => $paket->id,
            'tanggal_tindakan' => now()->addDays(30)->format('Y-m-d'),
            'sesi_waktu' => 'Sesi Pagi (08:00 - 12:00)',
        ])->assertRedirect();

        $pBayi = Pendaftaran::where('nama_anak', 'Bayi Enam Bulan')->firstOrFail();
        $this->assertEquals(0, $pBayi->usia_tahun);
        $this->assertEquals(6, $pBayi->usia_bulan);
        $this->assertEquals('6 Bulan', $pBayi->formatted_usia);
        $this->get(route('pendaftaran.tiket', $pBayi->token))->assertSee('6 Bln');

        // 2. Daftar pasien anak usia 7 Tahun menggunakan dropdown tunggal usia_pasien (7-0)
        $this->post('/daftar-sunat', [
            'nama_anak' => 'Anak Tujuh Tahun',
            'usia_pasien' => '7-0',
            'nama_orang_tua' => 'Ibu Rina',
            'no_whatsapp' => '081288881111',
            'alamat' => 'Jl. Dahlia No. 3',
            'lokasi_pelayanan' => 'klinik',
            'paket_sunat_id' => $paket->id,
            'tanggal_tindakan' => now()->addDays(30)->format('Y-m-d'),
            'sesi_waktu' => 'Sesi Pagi (08:00 - 12:00)',
        ])->assertRedirect();

        $pAnak = Pendaftaran::where('nama_anak', 'Anak Tujuh Tahun')->firstOrFail();
        $this->assertEquals(7, $pAnak->usia_tahun);
        $this->assertEquals(0, $pAnak->usia_bulan);
        $this->assertEquals('7 Tahun', $pAnak->formatted_usia);
        $this->get(route('pendaftaran.tiket', $pAnak->token))->assertSee('7 Thn');

        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin)->get(route('admin.pendaftaran.show', $pBayi->id))->assertSee('6 Bulan');
        $this->actingAs($admin)->get(route('admin.pendaftaran.show', $pAnak->id))->assertSee('7 Tahun');
    }

    // Skenario 30: Admin Dapat Memperbarui Status Pembayaran Kasir Tanpa Error
    public function test_30_admin_dapat_memperbarui_pembayaran_kasir(): void
    {
        $admin = User::where('role', 'admin')->first();
        $pendaftaran = Pendaftaran::latest()->firstOrFail();

        $res = $this->actingAs($admin)->patch(route('admin.pendaftaran.updatePembayaran', $pendaftaran->id), [
            'status_pembayaran' => 'lunas',
            'metode_pembayaran' => 'QRIS (Semua Bank / E-Wallet)',
        ]);

        $res->assertRedirect();
        $res->assertSessionHas('success');
        $this->assertEquals('lunas', $pendaftaran->fresh()->status_pembayaran);
        $this->assertEquals('QRIS (Semua Bank / E-Wallet)', $pendaftaran->fresh()->metode_pembayaran);
    }

    // Skenario 31: Program Sosial Hanya Di Klinik & Komentar Maksimal 3 Plus Modal Komentar Lainnya
    public function test_31_program_sosial_hanya_klinik_dan_modal_komentar_lainnya(): void
    {
        // 1. Program Sosial (Yatim Piatu / Tidak Mampu) TIDAK boleh mengaktifkan opsi Home Care
        $paketSosial = PaketSunat::where('harga', 0)->firstOrFail();
        $this->assertFalse($paketSosial->supportsHomeCare());

        $resSosial = $this->get('/daftar-sunat?paket_id=' . $paketSosial->id);
        $resSosial->assertStatus(200);
        $resSosial->assertSee('id="info-klinik-only" class=" p-3.5', false);

        $paketKhusus = PaketSunat::where('nama_paket', 'like', '%Paket Khusus%')->first();
        if ($paketKhusus) {
            $this->assertTrue($paketKhusus->supportsHomeCare());
        }

        // 2. Pastikan ketika ada >= 4 ulasan, halaman utama hanya menampilkan maksimal 3 kartu & tombol Komentar Lainnya + modal mengambang
        for ($i = 1; $i <= 4; $i++) {
            Ulasan::create([
                'nama_orang_tua' => "Wali Komentar {$i}",
                'nama_anak' => "Anak {$i}",
                'rating' => 5,
                'komentar' => "Testimoni uji nomor {$i}",
                'is_tampil' => true,
            ]);
        }

        $home = $this->get('/');
        $home->assertStatus(200);
        $html = $home->getContent();
        $this->assertEquals(3, substr_count($html, 'ulasan-utama-card'));
        $home->assertSee('Komentar Lainnya');
        $home->assertSee('id="modal-semua-komentar"', false);
        $home->assertSee('Semua Komentar Orang Tua Pasien');

        Ulasan::where('nama_orang_tua', 'like', 'Wali Komentar %')->delete();
    }
}
