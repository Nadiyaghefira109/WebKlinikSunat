<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Dokter;
use App\Models\PaketSunat;
use App\Models\JadwalPelayanan;
use App\Models\Pendaftaran;
use App\Models\WhatsappLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna
        $admin = User::create([
            'name' => 'Staf Administrasi Elnara',
            'email' => 'admin@elnara.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081278901234',
        ]);

        $dokterUser1 = User::create([
            'name' => 'Dr. Andrianus Mooy',
            'email' => 'dokter.mooy@elnara.com',
            'password' => Hash::make('password'),
            'role' => 'dokter',
            'phone' => '085783323019',
        ]);

        $pasienUser = User::create([
            'name' => 'Bapak Hendra Wijaya',
            'email' => 'hendra@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'pasien',
            'phone' => '081299887766',
        ]);

        // 2. Data Dokter & Tenaga Medis (Dokter Tunggal Penanggung Jawab)
        $d1 = Dokter::create([
            'user_id' => $dokterUser1->id,
            'nama' => 'Dr. Andrianus Mooy',
            'gelar' => '',
            'spesialisasi' => 'Dokter Umum & Sirkumsisi Modern',
            'sip' => 'SIP.446/012/DINKES-BL/2023',
            'no_hp' => '085783323019',
            'hari_praktik' => 'Setiap Hari (Senin - Minggu)',
            'jam_praktik' => '08:00 - 12:00 & 15:00 - 21:00 WIB',
            'biografi' => 'Dokter penanggung jawab di Klinik El Medika Rajabasa Raya. Berpengalaman dalam layanan dokter umum, sirkumsisi/sunat modern ramah anak (minim rasa nyeri), suntik sendi, infus, bedah minor, dan homecare.',
            'is_active' => true,
        ]);

        // 3. Paket Layanan Sunat (Sesuai Poster Resmi Rumah Sunat Elnara)
        $p1 = PaketSunat::create([
            'nama_paket' => 'Paket Hemat',
            'metode' => 'Metode Kauter Estetik',
            'kategori_usia' => 'Hemat & Rapi',
            'deskripsi' => 'Paket sunat ekonomis dengan hasil rapi menggunakan metode kauter estetik serta pendampingan dokter ramah anak.',
            'fasilitas' => "- Metode Kauter Estetik\n- Bius Lokal Suntik\n- Obat-Obatan\n- Celana Sunat\n- Goody Bag",
            'harga' => 550000,
            'estimasi_durasi' => '15 - 20 Menit',
            'keunggulan' => 'Hemat & Rapi',
            'badge' => 'Hemat & Rapi',
            'is_active' => true,
        ]);

        $p2 = PaketSunat::create([
            'nama_paket' => 'Paket Premium',
            'metode' => 'Metode Pen Sealer',
            'kategori_usia' => 'Nyaman & Cepat',
            'deskripsi' => 'Paket sunat modern bebas jarum suntik menggunakan metode Pen Sealer, pemulihan cepat, estetik, dan nyaman untuk anak.',
            'fasilitas' => "- Metode Pen Sealer\n- Bius Tanpa Suntik\n- Salep Premium\n- Antiseptik Lukasol\n- Mobil Remote & Goody Bag\n- Kontrol Sampai Sembuh",
            'harga' => 1200000,
            'estimasi_durasi' => '15 - 20 Menit',
            'keunggulan' => 'Nyaman & Cepat',
            'badge' => 'Nyaman & Cepat',
            'is_active' => true,
        ]);

        $p3 = PaketSunat::create([
            'nama_paket' => 'Paket Khusus',
            'metode' => 'Metode Khusus (Kasus & Home Care)',
            'kategori_usia' => 'Bayi / Fimosis / Gemuk / Dewasa / Di Rumah',
            'deskripsi' => 'Layanan khitan dengan penanganan metode khusus sesuai kondisi pasien (Bayi, Fimosis, Gemuk, Dewasa, Perbaikan, maupun Panggilan ke Rumah).',
            'fasilitas' => "- Bayi: 1.200K (Rp 1.200.000)\n- Fimosis: 1.700K (Rp 1.700.000)\n- Gemuk: 1.700K (Rp 1.700.000)\n- Dewasa: 2.000K (Rp 2.000.000)\n- Perbaikan: 1.500K (Rp 1.500.000)\n- Di Rumah: 1.400K (Rp 1.400.000)",
            'harga' => 1200000,
            'estimasi_durasi' => '20 - 40 Menit',
            'keunggulan' => 'Metode Khusus',
            'badge' => 'Metode Khusus',
            'is_active' => true,
        ]);

        $p4 = PaketSunat::create([
            'nama_paket' => 'Program Sosial (Khusus Yatim Piatu & Tidak Mampu)',
            'metode' => 'Program Sosial Klinik',
            'kategori_usia' => 'Yatim Piatu & Tidak Mampu',
            'deskripsi' => 'Layanan khitan gratis khusus untuk anak yatim piatu dan keluarga tidak mampu (dengan syarat & verifikasi oleh pihak klinik).',
            'fasilitas' => "- Gratis biaya tindakan sunat\n- Obat-obatan & perawatan luka\n- Dengan syarat & verifikasi oleh pihak klinik",
            'harga' => 0,
            'estimasi_durasi' => '15 - 20 Menit',
            'keunggulan' => 'Gratis (Dengan Syarat & Verifikasi)',
            'badge' => 'Program Sosial',
            'is_active' => true,
        ]);

        // 4. Jadwal Pelayanan Dokter Tunggal (dr. Andrianus Mooy)
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        foreach ($hariList as $hari) {
            JadwalPelayanan::create([
                'dokter_id' => $d1->id,
                'hari' => $hari,
                'sesi' => 'Sesi Pagi (08:00 - 12:00)',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '12:00:00',
                'kuota_maksimal' => 10,
                'is_active' => true,
            ]);
            JadwalPelayanan::create([
                'dokter_id' => $d1->id,
                'hari' => $hari,
                'sesi' => 'Sesi Sore - Malam (15:00 - 21:00)',
                'jam_mulai' => '15:00:00',
                'jam_selesai' => '21:00:00',
                'kuota_maksimal' => 12,
                'is_active' => true,
            ]);
        }

        // 5. Data Pendaftaran Pasien Contoh
        $today = Carbon::today();

        // Pasien 1: Selesai hari ini
        $reg1 = Pendaftaran::create([
            'no_pendaftaran' => 'ELN-' . $today->format('y') . '-001',
            'no_antrean' => 'A-01',
            'user_id' => $pasienUser->id,
            'nama_anak' => 'Muhammad Rayhan Wijaya',
            'nik_anak' => '1871011505160002',
            'tanggal_lahir' => '2016-05-15',
            'usia_tahun' => 9,
            'usia_bulan' => 6,
            'jenis_kelamin' => 'Laki-laki',
            'nama_orang_tua' => 'Bapak Hendra Wijaya',
            'no_whatsapp' => '081299887766',
            'email' => 'hendra@gmail.com',
            'alamat' => 'Jl. Pagar Alam No. 45, Kedaton, Bandar Lampung',
            'paket_sunat_id' => $p1->id,
            'dokter_id' => $d1->id,
            'tanggal_tindakan' => $today->toDateString(),
            'sesi_waktu' => 'Sesi Pagi (08:00 - 12:00)',
            'catatan_kesehatan' => 'Tidak ada riwayat alergi, kondisi anak sehat dan siap disunat.',
            'status' => 'selesai',
            'status_pembayaran' => 'lunas',
            'metode_pembayaran' => 'QRIS Bank Mandiri',
            'total_biaya' => $p1->harga,
            'catatan_admin' => 'Tindakan berjalan lancar, anak sangat kooperatif.',
            'token' => 'token-rayhan-2026-demo-key-1',
        ]);

        // Pasien 2: Sedang tindakan saat ini
        $reg2 = Pendaftaran::create([
            'no_pendaftaran' => 'ELN-' . $today->format('y') . '-002',
            'no_antrean' => 'A-02',
            'nama_anak' => 'Alvino Pratama Syahputra',
            'tanggal_lahir' => '2017-08-20',
            'usia_tahun' => 8,
            'usia_bulan' => 3,
            'jenis_kelamin' => 'Laki-laki',
            'nama_orang_tua' => 'Ibu Rina Anggraini',
            'no_whatsapp' => '085712349988',
            'email' => 'rina.anggraini@yahoo.com',
            'alamat' => 'Perum Way Halim Permai Blok B No. 12, Sukarame, Bandar Lampung',
            'paket_sunat_id' => $p2->id,
            'dokter_id' => $d1->id,
            'tanggal_tindakan' => $today->toDateString(),
            'sesi_waktu' => 'Sesi Pagi (08:00 - 12:00)',
            'catatan_kesehatan' => 'Riwayat kulit sensitif, tidak ada riwayat asma atau alergi antibiotik.',
            'status' => 'sedang_tindakan',
            'status_pembayaran' => 'lunas',
            'metode_pembayaran' => 'Debit BCA',
            'total_biaya' => $p2->harga,
            'catatan_admin' => 'Pasien telah dipanggil ke ruang tindakan Bedah 1.',
            'token' => 'token-alvino-2026-demo-key-2',
        ]);

        // Pasien 3: Menunggu antrean di klinik
        $reg3 = Pendaftaran::create([
            'no_pendaftaran' => 'ELN-' . $today->format('y') . '-003',
            'no_antrean' => 'A-03',
            'nama_anak' => 'Fathan Al-Ghifari',
            'tanggal_lahir' => '2019-02-10',
            'usia_tahun' => 6,
            'usia_bulan' => 9,
            'jenis_kelamin' => 'Laki-laki',
            'nama_orang_tua' => 'Bapak Irwan Santoso',
            'no_whatsapp' => '082188776655',
            'email' => 'irwan.santoso@gmail.com',
            'alamat' => 'Jl. Teuku Umar No. 88, Tanjung Karang Pusat, Bandar Lampung',
            'paket_sunat_id' => $p3->id,
            'dokter_id' => $d1->id,
            'tanggal_tindakan' => $today->toDateString(),
            'sesi_waktu' => 'Sesi Pagi (08:00 - 12:00)',
            'catatan_kesehatan' => 'Anak agak grogi/takut, mohon dibantu pemutaran video animasi favorit saat tindakan.',
            'status' => 'menunggu_antrean',
            'status_pembayaran' => 'belum_bayar',
            'metode_pembayaran' => 'Bayar di Kasir Klinik',
            'total_biaya' => $p3->harga,
            'catatan_admin' => 'Pasien sudah hadir di ruang tunggu, siap dipanggil.',
            'token' => 'token-fathan-2026-demo-key-3',
        ]);

        // Pasien 4: Pendaftaran online baru (pending verifikasi admin)
        $reg4 = Pendaftaran::create([
            'no_pendaftaran' => 'ELN-' . $today->format('y') . '-004',
            'no_antrean' => 'B-01',
            'nama_anak' => 'Kenzo Danendra',
            'tanggal_lahir' => '2020-11-05',
            'usia_tahun' => 5,
            'usia_bulan' => 0,
            'jenis_kelamin' => 'Laki-laki',
            'nama_orang_tua' => 'Ibu Dian Permatasari',
            'no_whatsapp' => '089655443322',
            'email' => 'dian.permatasari@gmail.com',
            'alamat' => 'Jl. ZA. Pagar Alam No. 102, Rajabasa, Bandar Lampung',
            'paket_sunat_id' => $p1->id,
            'dokter_id' => $d1->id,
            'tanggal_tindakan' => $today->copy()->addDay()->toDateString(),
            'sesi_waktu' => 'Sesi Pagi (08:00 - 12:00)',
            'catatan_kesehatan' => 'Kondisi sehat ceria, permintaan suvenir mobil-mobilan jika ada.',
            'status' => 'pending',
            'status_pembayaran' => 'belum_bayar',
            'metode_pembayaran' => 'Bayar di Kasir Klinik',
            'total_biaya' => $p1->harga,
            'catatan_admin' => null,
            'token' => 'token-kenzo-2026-demo-key-4',
        ]);

        // 6. Log Notifikasi WhatsApp Terkirim
        WhatsappLog::create([
            'pendaftaran_id' => $reg1->id,
            'no_whatsapp' => $reg1->no_whatsapp,
            'nama_penerima' => $reg1->nama_orang_tua,
            'jenis_pesan' => 'Konfirmasi Pendaftaran & E-Tiket',
            'pesan' => "Halo Bapak/Ibu Hendra Wijaya,\n\nPendaftaran sunat ananda Muhammad Rayhan Wijaya di Rumah Sunat Elnara (Klinik El Medika) telah BERHASIL dan DIKONFIRMASI.\n\nNo Pendaftaran: {$reg1->no_pendaftaran}\nNo Antrean: {$reg1->no_antrean}\nPaket: {$p1->nama_paket}\nTanggal: {$reg1->tanggal_tindakan->format('d/m/Y')}\nSesi: {$reg1->sesi_waktu}\nDokter: {$d1->nama_lengkap}\n\nMohon hadir 15 menit sebelum sesi dimulai. Terima kasih!",
            'status' => 'terkirim',
            'sent_at' => Carbon::now()->subHours(4),
        ]);

        WhatsappLog::create([
            'pendaftaran_id' => $reg1->id,
            'no_whatsapp' => $reg1->no_whatsapp,
            'nama_penerima' => $reg1->nama_orang_tua,
            'jenis_pesan' => 'Pengingat Kontrol Pasca Tindakan',
            'pesan' => "Halo Bapak/Ibu Hendra Wijaya,\n\nKami mengingatkan jadwal kontrol/pelepasan klamp ananda Muhammad Rayhan Wijaya pada hari " . $today->copy()->addDays(5)->translatedFormat('l, d F Y') . " di Rumah Sunat Elnara.\n\nJika ada keluhan sebelum jadwal kontrol, segera hubungi layanan darurat WhatsApp kami di 0812-7890-1234.",
            'status' => 'terkirim',
            'sent_at' => Carbon::now()->subMinutes(30),
        ]);
    }
}
