<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->endOfMonth()->toDateString());
        $status = $request->input('status');

        $query = Pendaftaran::with(['paketSunat', 'dokter'])
            ->whereBetween('tanggal_tindakan', [$startDate, $endDate]);

        if (!empty($status)) {
            $query->where('status', $status);
        }

        $pendaftarans = $query->orderBy('tanggal_tindakan', 'asc')->get();

        $ringkasan = [
            'total_pasien' => $pendaftarans->count(),
            'total_selesai' => $pendaftarans->where('status', 'selesai')->count(),
            'total_batal' => $pendaftarans->where('status', 'dibatalkan')->count(),
            'total_pendapatan' => $pendaftarans->where('status_pembayaran', 'lunas')->sum('total_biaya'),
        ];

        return view('admin.laporan.index', compact('pendaftarans', 'startDate', 'endDate', 'status', 'ringkasan'));
    }

    public function cetak(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->endOfMonth()->toDateString());
        $status = $request->input('status');

        $query = Pendaftaran::with(['paketSunat', 'dokter'])
            ->whereBetween('tanggal_tindakan', [$startDate, $endDate]);

        if (!empty($status)) {
            $query->where('status', $status);
        }

        $pendaftarans = $query->orderBy('tanggal_tindakan', 'asc')->get();

        $ringkasan = [
            'total_pasien' => $pendaftarans->count(),
            'total_selesai' => $pendaftarans->where('status', 'selesai')->count(),
            'total_batal' => $pendaftarans->where('status', 'dibatalkan')->count(),
            'total_pendapatan' => $pendaftarans->where('status_pembayaran', 'lunas')->sum('total_biaya'),
        ];

        return view('admin.laporan.cetak', compact('pendaftarans', 'startDate', 'endDate', 'status', 'ringkasan'));
    }
}
