<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\PaketSunat;
use App\Models\Pendaftaran;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $stats = [
            'total_pendaftaran' => Pendaftaran::count(),
            'pendaftaran_hari_ini' => Pendaftaran::whereDate('created_at', $today)->count(),
            'tindakan_hari_ini' => Pendaftaran::whereDate('tanggal_tindakan', $today)->count(),
            'menunggu_verifikasi' => Pendaftaran::where('status', 'pending')->count(),
            'antrean_aktif' => Pendaftaran::whereDate('tanggal_tindakan', $today)
                ->whereIn('status', ['menunggu_antrean', 'sedang_tindakan'])
                ->count(),
            'selesai_bulan_ini' => Pendaftaran::where('status', 'selesai')
                ->whereMonth('tanggal_tindakan', $today->month)
                ->whereYear('tanggal_tindakan', $today->year)
                ->count(),
            'total_pendapatan' => Pendaftaran::where('status_pembayaran', 'lunas')->sum('total_biaya'),
        ];

        // Antrean hari ini
        $antreanHariIni = Pendaftaran::whereDate('tanggal_tindakan', $today)
            ->with(['paketSunat', 'dokter'])
            ->orderBy('no_antrean', 'asc')
            ->get();

        // Pendaftaran terbaru
        $pendaftaranTerbaru = Pendaftaran::with(['paketSunat', 'dokter'])
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        $pakets = PaketSunat::where('is_active', true)->withCount('pendaftarans')->get();
        $hariLiburs = \App\Models\HariLibur::whereDate('tanggal', '>=', $today)->orderBy('tanggal', 'asc')->get();

        return view('admin.dashboard', compact('stats', 'antreanHariIni', 'pendaftaranTerbaru', 'pakets', 'today', 'hariLiburs'));
    }

    public function notifikasiTerbaru()
    {
        $today = Carbon::today();
        $pendingCount = Pendaftaran::where('status', 'pending')->count();
        $hariIniCount = Pendaftaran::whereDate('created_at', $today)->count();

        $recent = Pendaftaran::with('paketSunat')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $items = $recent->map(function (Pendaftaran $item) {
            return [
                'id' => $item->id,
                'no_pendaftaran' => $item->no_pendaftaran,
                'nama_anak' => $item->nama_anak,
                'nama_orang_tua' => $item->nama_orang_tua,
                'paket' => $item->paketSunat->nama_paket ?? 'Paket Sunat',
                'status' => $item->status,
                'status_label' => $item->status_badge['label'] ?? ucfirst($item->status),
                'is_baru' => $item->status === 'pending',
                'waktu' => $item->created_at ? $item->created_at->format('d/m H:i') : '-',
                'created_human' => $item->created_at ? $item->created_at->diffForHumans() : '-',
                'url' => route('admin.pendaftaran.show', $item->id),
            ];
        })->values();

        return response()->json([
            'pending_count' => $pendingCount,
            'hari_ini_count' => $hariIniCount,
            'latest_id' => $recent->first()?->id ?? 0,
            'items' => $items,
        ]);
    }

    public function storeHariLibur(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date|after_or_equal:today',
            'keterangan' => 'nullable|string|max:100',
        ]);

        \App\Models\HariLibur::updateOrCreate(
            ['tanggal' => $validated['tanggal']],
            ['keterangan' => $validated['keterangan'] ?: 'Klinik Libur / Dokter Berhalangan']
        );

        return back();
    }

    public function destroyHariLibur($id)
    {
        \App\Models\HariLibur::findOrFail($id)->delete();
        return back();
    }
}
