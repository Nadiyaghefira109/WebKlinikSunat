<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AntreanPublikController extends Controller
{
    public function display()
    {
        $today = Carbon::today();
        
        $sedangTindakan = Pendaftaran::whereDate('tanggal_tindakan', $today)
            ->where('status', 'sedang_tindakan')
            ->with(['paketSunat', 'dokter'])
            ->first();

        $antreanBerikutnya = Pendaftaran::whereDate('tanggal_tindakan', $today)
            ->where('status', 'menunggu_antrean')
            ->orderBy('no_antrean', 'asc')
            ->with(['paketSunat', 'dokter'])
            ->first();

        $daftarAntrean = Pendaftaran::whereDate('tanggal_tindakan', $today)
            ->whereIn('status', ['menunggu_antrean', 'sedang_tindakan', 'dikonfirmasi', 'selesai'])
            ->orderBy('no_antrean', 'asc')
            ->with(['paketSunat', 'dokter'])
            ->get();

        $totalHariIni = Pendaftaran::whereDate('tanggal_tindakan', $today)->count();
        $selesaiHariIni = Pendaftaran::whereDate('tanggal_tindakan', $today)->where('status', 'selesai')->count();

        return view('antrean.display', compact('sedangTindakan', 'antreanBerikutnya', 'daftarAntrean', 'totalHariIni', 'selesaiHariIni', 'today'));
    }

    public function realtime()
    {
        $today = Carbon::today();
        $isAntreanAktif = Setting::isAntreanAktif();

        $sedangTindakan = Pendaftaran::whereDate('tanggal_tindakan', $today)
            ->where('status', 'sedang_tindakan')
            ->with(['paketSunat', 'dokter'])
            ->latest('updated_at')
            ->first();

        $antreanBerikutnya = Pendaftaran::whereDate('tanggal_tindakan', $today)
            ->where('status', 'menunggu_antrean')
            ->orderBy('no_antrean', 'asc')
            ->with(['paketSunat', 'dokter'])
            ->first();

        if (!$isAntreanAktif) {
            $nomorAktif = '-';
            $namaAktif = 'Rumah Sunat Tutup / Belum Mulai';
            $statusTeks = 'Rumah Sunat Tutup / Belum Mulai';
            $paketAktif = '-';
            $dokterAktif = 'Dr. Andrianus Mooy';
        } elseif ($sedangTindakan) {
            $nomorAktif = $sedangTindakan->no_antrean;
            $namaAktif = $sedangTindakan->nama_anak;
            $statusTeks = 'Sedang Ditangani';
            $paketAktif = $sedangTindakan->paketSunat->nama_paket ?? 'Khitan Modern';
            $dokterAktif = $sedangTindakan->dokter->nama_lengkap ?? 'Dr. Andrianus Mooy';
        } else {
            $pertama = Pendaftaran::whereDate('tanggal_tindakan', $today)
                ->whereIn('status', ['menunggu_antrean', 'dikonfirmasi', 'pending'])
                ->orderBy('no_antrean', 'asc')
                ->first();

            $nomorAktif = $pertama ? $pertama->no_antrean : 'A-01';
            $namaAktif = $pertama ? $pertama->nama_anak : 'Siap Menunggu Pasien';
            $statusTeks = 'Antrean Dimulai';
            $paketAktif = $pertama && $pertama->paketSunat ? $pertama->paketSunat->nama_paket : 'Khitan Modern';
            $dokterAktif = 'Dr. Andrianus Mooy';
        }

        $daftarAntrean = Pendaftaran::whereDate('tanggal_tindakan', $today)
            ->whereIn('status', ['menunggu_antrean', 'sedang_tindakan', 'dikonfirmasi', 'selesai'])
            ->orderBy('no_antrean', 'asc')
            ->get();

        return response()->json([
            'antrean_aktif' => $isAntreanAktif,
            'nomor_aktif' => $nomorAktif,
            'nama_anak' => $namaAktif,
            'status_teks' => $statusTeks,
            'paket' => $paketAktif,
            'dokter' => $dokterAktif,
            'sedang_tindakan' => $sedangTindakan,
            'antrean_berikutnya' => $antreanBerikutnya,
            'daftar_antrean' => $daftarAntrean,
            'jam_server' => Carbon::now()->format('H:i:s'),
        ]);
    }
}
