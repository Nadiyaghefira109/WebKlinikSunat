# Sistem Informasi Pelayanan Sirkumsisi Berbasis Website
## Rumah Sunat Elnara (Klinik El Medika) - Bandar Lampung

Aplikasi web ini dibangun dan dikembangkan berdasarkan naskah proposal proyek mandiri:
**"RANCANG BANGUN SISTEM INFORMASI PELAYANAN PADA RUMAH SUNAT ELNARA (KLINIK EL MEDIKA) BERBASIS WEBSITE"**
Oleh:
1. Abdur Rouf Hanafi (24781001)
2. Nadiya Ghefira El Firsi (24781018)
3. Nayla Putri Syafira A (24781019)
4. Sofi Ramadhani (24781027)

Program Studi Manajemen Informatika, Jurusan Teknologi Informasi, **Politeknik Negeri Lampung (2026)**.

---

### 🚀 Cara Menjalankan Website Secara Lokal

1. Buka terminal (PowerShell / Command Prompt) di folder `d:\web_pm`.
2. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```
3. Buka browser dan akses alamat:
   **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

### 🔑 Akun Login Demo (Tersedia Tombol 1-Klik di Halaman Login)

Halaman login dapat diakses di: **[http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)**

| Role / Peran | Email | Password | Hak Akses |
|---|---|---|---|
| **Staf Administrasi (Admin)** | `admin@elnara.com` | `password` | Manajemen Pendaftaran, Papan Kendali Antrean, Paket Sunat, Dokter, Rekap Laporan & Cetak, Log WhatsApp Gateway |
| **Dokter Praktisi Khitan** | `dokter.ahmad@elnara.com` | `password` | Dashboard Ruang Bedah, Input & Arsip Rekam Medis Digital, Cetak Resume Medis |
| **Dokter Mitra** | `dokter.yusuf@elnara.com` | `password` | Pelayanan Medis & Rekam Medis |
| **Perawat Mahir** | `perawat.siti@elnara.com` | `password` | Pendampingan Medis & Rekam Medis |

---

### 📋 Fitur Utama Sistem (Sesuai Bab IV Proposal)

#### 1. Modul Publik & Pasien Mandiri
* **Beranda (Landing Page):** Profil Klinik El Medika, Keunggulan Khitan Modern Ramah Anak, Bius Tanpa Jarum (Free-Needle), Pilihan Paket & Biaya Transparan, Jadwal Praktik Dokter, Widget Antrean Hari Ini.
* **Katalog Paket Sunat & Biaya:** Rincian fasilitas inklusif (bius bebas jarum, celana sunat, paket obat paten, hadiah mainan & piagam keberanian, gratis kontrol) serta FAQ.
* **Formulir Pendaftaran Online Mandiri (`/daftar-sunat`):**
  * Input data anak (nama, tanggal lahir, usia otomatis).
  * Input orang tua (nama, no. WhatsApp aktif, alamat).
  * Pemilihan metode khitan & dokter praktisi.
  * Pemilihan tanggal tindakan & sesi waktu (Pagi/Siang/Sore).
  * Skrining kesehatan / catatan alergi awal.
* **E-Tiket & Bukti Pendaftaran Digital (`/tiket/{token}`):**
  * Nomor Pendaftaran unik & Nomor Antrean harian (`A-01`, dll).
  * Barcode / QR Token verifikasi.
  * Tombol **Cetak Tiket**.
  * Tombol **Konfirmasi WhatsApp** (membuka link direct chat ke CS klinik).
* **Lacak Status Pendaftaran (`/lacak-pendaftaran`):**
  * Pasien dapat mengecek status terkini menggunakan No. Registrasi (`ELN-...`), No. WhatsApp, atau Nama Pasien.
* **Monitor Antrean TV Ruang Tunggu (`/display-antrean`):**
  * Tampilan layar lebar untuk TV ruang tunggu klinik.
  * Menampilkan nomor yang sedang dipanggil di Ruang Bedah, antrean berikutnya, dan daftar antrean hari ini.
  * **Auto-refresh real-time** setiap 5 detik tanpa perlu me-reload halaman browser!

#### 2. Modul Staf Administrasi (`/admin`)
* **Dashboard Statistik:** Ringkasan total pendaftar, tindakan hari ini, antrean aktif, pasien selesai, dan estimasi pendapatan.
* **Manajemen Pendaftaran:**
  * Pencarian, filter status, filter pembayaran, dan filter tanggal.
  * Verifikasi status pendaftaran (`pending` $\rightarrow$ `dikonfirmasi` $\rightarrow$ `menunggu_antrean` $\rightarrow$ `sedang_tindakan` $\rightarrow$ `selesai`).
  * Cetak Lembar Registrasi Resmi & Kwitansi Kasir.
  * Pengiriman ulang notifikasi WhatsApp otomatis.
* **Papan Kendali Antrean Harian (`/admin/antrean`):**
  * Pemanggilan nomor antrean berikutnya (mengirim notifikasi WA panggilan).
  * Memasukkan pasien ke ruang tindakan bedah.
  * Menyelesaikan tindakan.
* **Manajemen Paket Sunat & Biaya (`/admin/paket`):** CRUD paket khitan, metode, estimasi durasi, dan fasilitas.
* **Manajemen Tenaga Medis (`/admin/dokter`):** CRUD data dokter, nomor SIP, spesialisasi, hari dan jam praktik.
* **Rekap Laporan & Cetak (`/admin/laporan`):**
  * Laporan kunjungan dan pendapatan berdasarkan rentang tanggal.
  * Print-preview laporan resmi lengkap dengan kolom tanda tangan pimpinan klinik.
* **Log WhatsApp Gateway (`/admin/whatsapp`):**
  * Riwayat pengiriman pesan konfirmasi, panggilan antrean, dan pengingat kontrol.
  * Formulir simulasi uji kirim pesan WhatsApp gateway.

#### 3. Modul Tenaga Medis (Dokter & Perawat - `/medis`)
* **Dashboard Ruang Bedah:** Antrean pasien yang siap tindakan hari ini.
* **Rekam Medis Digital Khitan (`/medis/rekam-medis`):**
  * Pemeriksaan fisik anatomis penis (Fimosis, Parafimosis, Adhesi prepusium, Balanitis, Buried penis, dll).
  * Catatan tindakan sirkumsisi, ukuran alat/klamp, dan jenis anestesi (Free-Needle).
  * Resep obat paten & sirup antibiotik.
  * Instruksi edukasi perawatan luka pasca sunat bagi orang tua.
  * Jadwal kontrol kembali (otomatis mengirim pengingat kontrol ke WhatsApp orang tua).
  * Cetak Lembar Resume Medis Pasien.

---

### 🧪 Pengujian Sistem (Black Box Testing - 15 Skenario Uji)

Sesuai dengan **Tabel 8 Proposal (Rencana Skenario Pengujian Sistem)**, seluruh 15 butir skenario pengujian telah diuji dan lulus 100%:

```bash
php vendor/bin/phpunit tests/Feature/PelayananKlinikTest.php
```

Hasil Uji:
`OK (15 tests, 36 assertions)` 100% Passed.

---

### 🗄️ Konfigurasi Basis Data

Aplikasi secara default menggunakan **SQLite** (`database/database.sqlite`) yang sudah terpasang dan terisi data demo (*seed*), sehingga dapat langsung dijalankan tanpa perlu pengaturan tambahan.

Jika ingin menghubungkan ke **MySQL (XAMPP)** sesuai Bab II.12 & II.13:
1. Buka XAMPP Control Panel dan jalankan service **Apache** & **MySQL**.
2. Buat database baru di phpMyAdmin: `db_elnara_medika`.
3. Buka file `.env` di folder proyek ini dan sesuaikan:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_elnara_medika
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate:fresh --seed
   ```
