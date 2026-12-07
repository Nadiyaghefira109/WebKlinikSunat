<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Setting;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AntreanController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $isAntreanAktif = Setting::isAntreanAktif();

        $antreanList = Pendaftaran::whereDate('tanggal_tindakan', $today)
            ->where('lokasi_pelayanan', '!=', 'rumah')
            ->with(['paketSunat', 'dokter'])
            ->orderByRaw("CASE 
                WHEN status = 'sedang_tindakan' THEN 1
                WHEN status = 'menunggu_antrean' THEN 2
                WHEN status = 'dikonfirmasi' THEN 3
                WHEN status = 'pending' THEN 4
                ELSE 5 END")
            ->orderBy('no_antrean', 'asc')
            ->get();

        $sedangTindakan = $antreanList->firstWhere('status', 'sedang_tindakan');
        $antreanBerikutnya = $antreanList->where('status', 'menunggu_antrean')->first() 
            ?? $antreanList->where('status', 'dikonfirmasi')->first();

        return view('admin.antrean.index', compact('antreanList', 'sedangTindakan', 'antreanBerikutnya', 'today', 'isAntreanAktif'));
    }

    public function toggleStatus()
    {
        $current = Setting::isAntreanAktif();
        $newStatus = $current ? '0' : '1';
        Setting::setValue('antrean_aktif', $newStatus);

        $msg = $newStatus === '1'
            ? 'Status antrean sekarang AKTIF (Klinik Buka). Nomor antrean ditampilkan di halaman utama.'
            : 'Status antrean sekarang NON-AKTIF (Klinik Tutup / Belum Mulai). Nomor antrean dinonaktifkan di halaman utama.';

        return back()->with('success', $msg);
    }

    public function panggil(int $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->status = 'menunggu_antrean';
        $pendaftaran->save();

        try {
            WhatsAppService::sendPanggilanAntrean($pendaftaran);
        } catch (\Exception $e) {}

        return back()->with('success', "Nomor antrean {$pendaftaran->no_antrean} ({$pendaftaran->nama_anak}) berhasil dipanggil ke ruang tunggu!");
    }

    public function mulaiTindakan(int $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        // Pasien lain yang sebelumnya sedang tindakan otomatis diselesaikan
        Pendaftaran::whereDate('tanggal_tindakan', $pendaftaran->tanggal_tindakan)
            ->where('status', 'sedang_tindakan')
            ->where('id', '!=', $pendaftaran->id)
            ->update(['status' => 'selesai']);

        $pendaftaran->status = 'sedang_tindakan';
        $pendaftaran->save();

        return back()->with('success', "Nomor antrean {$pendaftaran->no_antrean} ({$pendaftaran->nama_anak}) sekarang aktif di ruang tindakan bedah.");
    }

    public function lanjutAntreanBerikutnya()
    {
        $today = Carbon::today();

        $next = Pendaftaran::whereDate('tanggal_tindakan', $today)
            ->where('lokasi_pelayanan', '!=', 'rumah')
            ->whereIn('status', ['menunggu_antrean', 'dikonfirmasi', 'pending'])
            ->orderBy('no_antrean', 'asc')
            ->first();

        if (!$next) {
            return back()->with('warning', 'Tidak ada antrean berikutnya yang menunggu untuk diproses.');
        }

        // Tandai yang sebelumnya sedang tindakan menjadi selesai
        Pendaftaran::whereDate('tanggal_tindakan', $today)
            ->where('status', 'sedang_tindakan')
            ->update(['status' => 'selesai']);

        $next->status = 'sedang_tindakan';
        $next->save();

        return back()->with('success', "Nomor antrean berhasil diganti ke {$next->no_antrean} ({$next->nama_anak})!");
    }

    public function selesaiTindakan(int $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->status = 'selesai';
        $pendaftaran->save();

        return back()->with('success', "Tindakan untuk {$pendaftaran->nama_anak} ({$pendaftaran->no_antrean}) dinyatakan selesai.");
    }
}
