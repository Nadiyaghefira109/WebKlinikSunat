<?php

namespace App\Http\Controllers\Medis;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();
        $user = Auth::user();
        $dokter = $user->dokterProfile;

        // Pasien tindakan hari ini
        $pasienHariIni = Pendaftaran::whereDate('tanggal_tindakan', $today)
            ->with(['paketSunat', 'dokter'])
            ->orderByRaw("CASE 
                WHEN status = 'sedang_tindakan' THEN 1
                WHEN status = 'menunggu_antrean' THEN 2
                WHEN status = 'dikonfirmasi' THEN 3
                WHEN status = 'selesai' THEN 4
                ELSE 5 END")
            ->orderBy('no_antrean', 'asc')
            ->get();

        // Jadwal & beban kerja besok
        $bookingBesok = Pendaftaran::whereDate('tanggal_tindakan', $tomorrow)
            ->whereIn('status', ['dikonfirmasi', 'menunggu_antrean', 'pending'])
            ->with(['paketSunat', 'dokter'])
            ->orderBy('no_antrean', 'asc')
            ->get();

        // Pemantauan kontrol pascasunat (pasien yang sudah selesai disunat)
        $pasienKontrol = Pendaftaran::where('status', 'selesai')
            ->with(['paketSunat', 'dokter'])
            ->orderBy('tanggal_tindakan', 'desc')
            ->take(15)
            ->get();

        // Rekap kinerja bulan ini (untuk pencocokan jasa medis)
        $rekapKinerjaQuery = Pendaftaran::where('status', 'selesai')
            ->whereMonth('tanggal_tindakan', $today->month)
            ->whereYear('tanggal_tindakan', $today->year);

        if ($dokter) {
            $rekapKinerjaQuery->where('dokter_id', $dokter->id);
        }

        $selesaiBulanIni = $rekapKinerjaQuery->count();

        $sedangTindakan = $pasienHariIni->where('status', 'sedang_tindakan')->first();
        $antreanBerikutnya = $pasienHariIni->where('status', 'menunggu_antrean')->first()
            ?? $pasienHariIni->where('status', 'dikonfirmasi')->first();
        $nomorAktif = $sedangTindakan?->no_antrean
            ?? $antreanBerikutnya?->no_antrean
            ?? '-';

        $stats = [
            'total_hari_ini' => $pasienHariIni->count(),
            'siap_tindakan' => $pasienHariIni->whereIn('status', ['menunggu_antrean', 'sedang_tindakan', 'dikonfirmasi'])->count(),
            'selesai_hari_ini' => $pasienHariIni->where('status', 'selesai')->count(),
            'total_besok' => $bookingBesok->count(),
            'selesai_bulan_ini' => $selesaiBulanIni,
        ];

        return view('medis.dashboard', compact(
            'pasienHariIni',
            'bookingBesok',
            'pasienKontrol',
            'sedangTindakan',
            'antreanBerikutnya',
            'nomorAktif',
            'stats',
            'today',
            'tomorrow',
            'dokter'
        ));
    }
}
