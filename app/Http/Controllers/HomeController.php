<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\JadwalPelayanan;
use App\Models\PaketSunat;
use App\Models\Pendaftaran;
use App\Models\Setting;
use App\Models\Ulasan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $pakets = PaketSunat::where('is_active', true)->where('harga', '>', 0)->orderBy('harga', 'asc')->get();
        $paketSosial = PaketSunat::where('is_active', true)->where('harga', 0)->first();
        $dokters = Dokter::where('is_active', true)->with('jadwals')->get();
        
        $totalPasien = Pendaftaran::where('status', 'selesai')->count() + 150; // angka baseline kepuasan
        $totalDokter = Dokter::where('is_active', true)->count();
        $paketCount = PaketSunat::where('is_active', true)->count();

        // Data ulasan & kepuasan bintang
        $allUlasans = Ulasan::where('is_tampil', true)->latest()->get();
        $ulasans = $allUlasans->take(3);
        $avgRatingVal = $allUlasans->avg('rating');
        $avgRating = $avgRatingVal ? number_format($avgRatingVal, 1) : '4.9';
        $totalUlasan = $allUlasans->count();

        // Antrean hari ini yang aktif
        $antreanHariIni = Pendaftaran::whereDate('tanggal_tindakan', Carbon::today())
            ->whereIn('status', ['menunggu_antrean', 'sedang_tindakan'])
            ->orderBy('no_antrean', 'asc')
            ->get();

        $sedangTindakan = Pendaftaran::whereDate('tanggal_tindakan', Carbon::today())
            ->where('status', 'sedang_tindakan')
            ->with(['paketSunat', 'dokter'])
            ->latest('updated_at')
            ->first();

        $antreanAktifHariIni = Pendaftaran::whereDate('tanggal_tindakan', Carbon::today())
            ->whereIn('status', ['menunggu_antrean', 'dikonfirmasi', 'pending'])
            ->orderBy('no_antrean', 'asc')
            ->first();

        $isAntreanAktif = Setting::isAntreanAktif();
        $poster = Setting::getPosterData();
        $nomorAntreanAktif = $isAntreanAktif
            ? ($sedangTindakan ? $sedangTindakan->no_antrean : ($antreanAktifHariIni ? $antreanAktifHariIni->no_antrean : 'A-01'))
            : '-';

        return view('home', compact('pakets', 'paketSosial', 'dokters', 'totalPasien', 'totalDokter', 'paketCount', 'antreanHariIni', 'sedangTindakan', 'nomorAntreanAktif', 'isAntreanAktif', 'poster', 'ulasans', 'allUlasans', 'avgRating', 'totalUlasan'));
    }

    public function storeUlasan(Request $request)
    {
        $validated = $request->validate([
            'nama_orang_tua' => 'required|string|max:100',
            'nama_anak' => 'nullable|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:1000',
        ], [
            'nama_orang_tua.required' => 'Mohon isi nama orang tua / wali.',
            'rating.required' => 'Mohon pilih jumlah bintang kepuasan Anda.',
            'komentar.required' => 'Mohon tuliskan pesan atau ulasan kepuasan Anda.',
        ]);

        Ulasan::create([
            'nama_orang_tua' => strip_tags($validated['nama_orang_tua']),
            'nama_anak' => $validated['nama_anak'] ? strip_tags($validated['nama_anak']) : null,
            'rating' => (int) $validated['rating'],
            'komentar' => strip_tags($validated['komentar']),
            'is_tampil' => true,
        ]);

        return redirect()->to(url()->previous() . '#form-ulasan')->with('ulasan_success', 'Terima kasih banyak! Ulasan dan penilaian bintang Anda berhasil dikirim.');
    }

    public function paket()
    {
        $pakets = PaketSunat::where('is_active', true)->where('harga', '>', 0)->orderBy('harga', 'asc')->get();
        $paketSosial = PaketSunat::where('is_active', true)->where('harga', 0)->first();
        return view('paket', compact('pakets', 'paketSosial'));
    }

    public function jadwal()
    {
        $dokters = Dokter::where('is_active', true)->with(['jadwals' => function($q) {
            $q->where('is_active', true);
        }])->get();
        
        return view('jadwal', compact('dokters'));
    }

    public function tentang()
    {
        $dokters = Dokter::where('is_active', true)->get();
        return view('tentang', compact('dokters'));
    }
}
