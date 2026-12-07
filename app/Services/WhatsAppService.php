<?php

namespace App\Services;

use App\Models\Pendaftaran;
use App\Models\WhatsappLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Samarkan sebagian digit nomor WhatsApp untuk menjaga privasi pada tampilan log admin
     */
    public static function maskPhoneNumber(?string $phone): string
    {
        if (empty($phone)) {
            return '-';
        }

        $clean = preg_replace('/[^0-9]/', '', $phone);
        $len = strlen($clean);

        if ($len <= 4) {
            return str_repeat('•', $len);
        }

        if ($len <= 7) {
            return substr($clean, 0, 2) . str_repeat('•', $len - 4) . substr($clean, -2);
        }

        return substr($clean, 0, 4) . '-••••-' . substr($clean, -4);
    }

    /**
     * Buat Template Isi Chat yang Dikirim Pasien saat Konfirmasi Pendaftaran ke WA Klinik
     */
    public static function buildPatientChatText(Pendaftaran $pendaftaran): string
    {
        $namaPaket = $pendaftaran->paketSunat->nama_paket ?? 'Layanan Sunat';
        $tglFormat = $pendaftaran->tanggal_tindakan ? Carbon::parse($pendaftaran->tanggal_tindakan)->translatedFormat('l, d F Y') : '-';
        $profilFisik = $pendaftaran->formatted_usia
            . ($pendaftaran->berat_badan ? " / BB: {$pendaftaran->berat_badan} kg" : '')
            . ($pendaftaran->tinggi_badan ? " / TB: {$pendaftaran->tinggi_badan} cm" : '');
        $isHomeCare = $pendaftaran->isHomeCare();
        $lokasiText = $isHomeCare
            ? "Home Care (Panggilan ke Rumah)\n• Alamat : {$pendaftaran->alamat}"
                . ($pendaftaran->patokan_lokasi ? " ({$pendaftaran->patokan_lokasi})" : '')
                . "\n• Titik Lokasi (Shareloc) : Akan dikirimkan langsung melalui chat WhatsApp ini"
            : 'Di Klinik Elnara';

        $headerKonfirmasi = $isHomeCare
            ? 'Konfirmasi Pendaftaran *Layanan Home Care (Kunjungan ke Rumah)*'
            : "Konfirmasi Pendaftaran dengan *Nomor Antrean: {$pendaftaran->no_antrean}*";

        if ($pendaftaran->total_biaya <= 0) {
            return "Halo Admin Rumah Sunat Elnara,\n\n"
                . "{$headerKonfirmasi}\n"
                . "*Program Sosial (Khusus Yatim Piatu & Tidak Mampu - GRATIS)*\n"
                . "• No. Pendaftaran : {$pendaftaran->no_pendaftaran}\n"
                . "• Nama Pasien : {$pendaftaran->nama_anak} ({$profilFisik})\n"
                . "• Nama Orang Tua / Wali : {$pendaftaran->nama_orang_tua}\n"
                . "• Program : {$namaPaket} (GRATIS)\n"
                . "• Lokasi : {$lokasiText}\n"
                . "• Jadwal : {$tglFormat} ({$pendaftaran->sesi_waktu})\n\n"
                . 'Mohon dibantu verifikasi syarat Program Sosial serta konfirmasi jadwal kedatangannya ya Admin. Terima kasih!';
        }

        return "Halo Admin Rumah Sunat Elnara,\n\n"
            . "{$headerKonfirmasi}\n"
            . "• No. Pendaftaran : {$pendaftaran->no_pendaftaran}\n"
            . "• Nama Pasien : {$pendaftaran->nama_anak} ({$profilFisik})\n"
            . "• Paket : {$namaPaket} ({$pendaftaran->formatted_biaya})\n"
            . "• Lokasi : {$lokasiText}\n"
            . "• Jadwal : {$tglFormat} ({$pendaftaran->sesi_waktu})\n"
            . "• Pembayaran : {$pendaftaran->metode_pembayaran}\n\n"
            . ($isHomeCare
                ? 'Mohon konfirmasi jadwal kunjungan dokternya ya Admin. Terima kasih!'
                : 'Mohon konfirmasi antrean dan jadwalnya ya Admin. Terima kasih!');
    }

    /**
     * Catat Notifikasi Masuk & Isi Chat dari Pasien Saat Mendaftar
     */
    public static function logIncomingRegistrationChat(Pendaftaran $pendaftaran): WhatsappLog
    {
        $nomor = self::formatPhoneNumber($pendaftaran->no_whatsapp);
        $pesanPasien = self::buildPatientChatText($pendaftaran);

        return self::logAndSend(
            $pendaftaran,
            $nomor,
            $pendaftaran->nama_orang_tua,
            'Notifikasi Pendaftar Masuk',
            $pesanPasien
        );
    }

    /**
     * Format nomor HP Indonesia ke format internasional (e.g. 628...)
     */
    public static function formatPhoneNumber(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '8')) {
            $phone = '62' . $phone;
        }
        return $phone;
    }

    /**
     * Kirim Notifikasi Konfirmasi Pendaftaran
     */
    public static function sendKonfirmasiPendaftaran(Pendaftaran $pendaftaran): WhatsappLog
    {
        $nomor = self::formatPhoneNumber($pendaftaran->no_whatsapp);
        $namaDokter = $pendaftaran->dokter ? $pendaftaran->dokter->nama_lengkap : 'Dokter Jaga Rumah Sunat';
        $namaPaket = $pendaftaran->paketSunat ? $pendaftaran->paketSunat->nama_paket : '-';
        $tglTindakan = Carbon::parse($pendaftaran->tanggal_tindakan)->translatedFormat('l, d F Y');
        $biaya = $pendaftaran->formatted_biaya;
        $linkTiket = route('pendaftaran.tiket', $pendaftaran->token);
        $isHomeCare = $pendaftaran->isHomeCare();
        $lokasiLabel = $isHomeCare ? 'Panggilan ke Rumah (Home Care)' : 'Di Klinik Elnara (Klinik El Medika)';

        $panduan = "";
        if ($isHomeCare) {
            $panduan = "⚠️ *PANDUAN HOME CARE (LAYANAN DI RUMAH):*\n"
                . "1. Tim dokter dan perawat akan berkunjung langsung ke alamat rumah Anda sesuai jadwal.\n"
                . "2. Harap pastikan ananda sudah sarapan ringan serta ruangan tindakan bersih & cukup penerangan.\n"
                . "3. Petugas medis akan menghubungi via WhatsApp sebelum berangkat untuk konfirmasi & share live location.\n";
            if ($pendaftaran->status_pembayaran !== 'lunas') {
                $panduan .= "4. *Pembayaran Tunai (COD)* diserahkan langsung ke Dokter di tempat setelah tindakan selesai (tidak perlu ke kasir klinik).\n";
            }
            $panduan .= "📍 *Alamat Tujuan:* {$pendaftaran->alamat}\n";
            if ($pendaftaran->patokan_lokasi) {
                $panduan .= "📌 *Patokan Lokasi:* {$pendaftaran->patokan_lokasi}\n";
            }
        } else {
            $panduan = "⚠️ *PANDUAN HARI TINDAKAN DI KLINIK:*\n"
                . "1. Harap hadir 15 menit sebelum sesi dimulai.\n"
                . "2. Pastikan ananda sudah sarapan ringan sebelum ke klinik.\n"
                . "3. Kenakan pakaian longgar.\n"
                . "📍 *Lokasi:* Klinik El Medika, Jl. Pagar Alam / Kedaton, Bandar Lampung\n";
        }

        $barisAntrean = (!$isHomeCare && $pendaftaran->no_antrean)
            ? "• No Antrean     : *{$pendaftaran->no_antrean}*\n"
            : "";

        $pesan = "🏥 *RUMAH SUNAT ELNARA (KLINIK EL MEDIKA)*\n"
            . "Jl. Pagar Alam / Kedaton, Bandar Lampung\n"
            . "────────────────────────────\n"
            . "Halo Bapak/Ibu *{$pendaftaran->nama_orang_tua}*,\n\n"
            . "Pendaftaran sirkumsisi ananda *{$pendaftaran->nama_anak}* berhasil dicatat.\n\n"
            . "📋 *DETAIL PENDAFTARAN:*\n"
            . "• No Pendaftaran : *{$pendaftaran->no_pendaftaran}*\n"
            . $barisAntrean
            . "• Lokasi Layanan : *{$lokasiLabel}*\n"
            . "• Paket Sunat    : {$namaPaket}\n"
            . "• Jadwal Tindakan: {$tglTindakan}\n"
            . "• Sesi Waktu     : {$pendaftaran->sesi_waktu}\n"
            . "• Dokter Praktisi: {$namaDokter}\n"
            . "• Estimasi Biaya : {$biaya}\n"
            . "• Metode Bayar   : " . ($pendaftaran->metode_pembayaran ?? 'COD') . "\n"
            . "• Status         : *" . strtoupper($pendaftaran->status) . "*\n\n"
            . "🎫 *E-TIKET & PETUNJUK:*\n"
            . "Silakan simpan tiket pendaftaran Anda pada tautan berikut:\n"
            . "{$linkTiket}\n\n"
            . "💳 *REKENING & E-WALLET RESMI (JIKA TRANSFER):*\n"
            . "• SeaBank : *901814432242* (a.n. Rumah Sunat Elnara)\n"
            . "• DANA    : *081367365235* (a.n. Rumah Sunat Elnara)\n\n"
            . $panduan . "\n"
            . "Informasi & Layanan: 0857-8332-3019\n"
            . "Semoga ananda lekas sembuh dan menjadi anak yang sholeh!";

        return self::logAndSend($pendaftaran, $nomor, $pendaftaran->nama_orang_tua, 'Konfirmasi Pendaftaran', $pesan);
    }

    /**
     * Kirim Notifikasi Pemanggilan Antrean
     */
    public static function sendPanggilanAntrean(Pendaftaran $pendaftaran): WhatsappLog
    {
        $nomor = self::formatPhoneNumber($pendaftaran->no_whatsapp);

        if ($pendaftaran->isHomeCare()) {
            $pesan = "🚗 *NOTIFIKASI KEBERANGKATAN DOKTER (HOME CARE) - RUMAH SUNAT ELNARA*\n"
                . "────────────────────────────\n"
                . "Kepada Bapak/Ibu Wali ananda *{$pendaftaran->nama_anak}*,\n\n"
                . "Tim dokter dan perawat medis kami sedang bersiap dan segera meluncur menuju ke kediaman Anda.\n\n"
                . "📍 *Alamat:* {$pendaftaran->alamat}\n"
                . ($pendaftaran->patokan_lokasi ? "📌 *Patokan:* {$pendaftaran->patokan_lokasi}\n" : "")
                . "\nMohon pastikan ananda telah bersiap di rumah. Tim kami akan menghubungi saat tiba di lokasi.\n"
                . "Terima kasih.";
        } else {
            $pesan = "🔔 *PANGGILAN ANTREAN - RUMAH SUNAT ELNARA*\n"
                . "────────────────────────────\n"
                . "Kepada Orang Tua ananda *{$pendaftaran->nama_anak}*,\n\n"
                . "Nomor Antrean Anda: *{$pendaftaran->no_antrean}*\n"
                . "Status: *DIPANGGIL KE RUANG TINDAKAN SIRKUMSISI*\n\n"
                . "Silakan bersiap dan memasuki Ruang Tindakan Klinik El Medika.\n"
                . "Terima kasih.";
        }

        return self::logAndSend($pendaftaran, $nomor, $pendaftaran->nama_orang_tua, 'Panggilan Antrean', $pesan);
    }

    /**
     * Kirim Pengingat Kontrol Pasca Sunat
     */
    public static function sendPengingatKontrol(Pendaftaran $pendaftaran, string $tanggalKontrol): WhatsappLog
    {
        $nomor = self::formatPhoneNumber($pendaftaran->no_whatsapp);
        $pesan = "🩺 *PENGINGAT JADWAL KONTROL - RUMAH SUNAT ELNARA*\n"
            . "────────────────────────────\n"
            . "Halo Bapak/Ibu *{$pendaftaran->nama_orang_tua}*,\n\n"
            . "Mengingatkan kembali jadwal kontrol / pelepasan klamp pasca sirkumsisi ananda *{$pendaftaran->nama_anak}* pada:\n\n"
            . "🗓️ *Hari/Tanggal:* {$tanggalKontrol}\n"
            . "📍 *Lokasi:* Rumah Sunat Elnara (Klinik El Medika), Bandar Lampung\n\n"
            . "Mohon membawa celana sunat cadangan dan buku riwayat kontrol.\n"
            . "Jika ada keluhan atau rasa tidak nyaman sebelum tanggal tersebut, silakan hubungi tim medis kami.";

        return self::logAndSend($pendaftaran, $nomor, $pendaftaran->nama_orang_tua, 'Pengingat Kontrol Pasca Sunat', $pesan);
    }

    /**
     * Simpan Log dan Simulasikan Pengiriman Gateway
     */
    public static function logAndSend(?Pendaftaran $pendaftaran, string $nomor, string $penerima, string $jenis, string $pesan): WhatsappLog
    {
        $log = WhatsappLog::create([
            'pendaftaran_id' => $pendaftaran ? $pendaftaran->id : null,
            'no_whatsapp' => $nomor,
            'nama_penerima' => $penerima,
            'jenis_pesan' => $jenis,
            'pesan' => $pesan,
            'status' => 'terkirim',
            'sent_at' => Carbon::now(),
        ]);

        Log::info("WhatsApp Gateway Message to {$nomor} [{$jenis}]: \n{$pesan}");

        return $log;
    }

    /**
     * Catat Aktivitas Chat Masuk dari Pasien/Pengunjung ke WhatsApp Resmi Klinik
     */
    public static function logChatActivity(?Pendaftaran $pendaftaran, string $pengirim = 'Pengunjung Website', ?string $nomor = null, string $jenis = 'Chat Masuk Pasien', ?string $isiChat = null): WhatsappLog
    {
        $formattedNo = $nomor ? self::formatPhoneNumber($nomor) : '6285783323019';
        $pesanChat = trim((string) $isiChat);
        if ($pesanChat === '') {
            $pesanChat = $pendaftaran
                ? self::buildPatientChatText($pendaftaran)
                : 'Pengunjung membuka chat konsultasi menuju WhatsApp Resmi Klinik Elnara.';
        }

        $log = WhatsappLog::create([
            'pendaftaran_id' => $pendaftaran ? $pendaftaran->id : null,
            'no_whatsapp' => $formattedNo,
            'nama_penerima' => strip_tags(trim($pengirim)) ?: 'Pengunjung Website',
            'jenis_pesan' => strip_tags(trim($jenis)) ?: 'Chat Masuk Pasien',
            'pesan' => strip_tags($pesanChat),
            'status' => 'terkirim',
            'sent_at' => Carbon::now(),
        ]);

        Log::info("WhatsApp Chat Activity [{$jenis}] from {$pengirim}");

        return $log;
    }

    /**
     * Buat URL Direct WhatsApp Web / Mobile
     */
    public static function buildDirectUrl(string $phone, string $text): string
    {
        $formattedPhone = self::formatPhoneNumber($phone);
        return "https://api.whatsapp.com/send?phone={$formattedPhone}&text=" . urlencode($text);
    }
}
