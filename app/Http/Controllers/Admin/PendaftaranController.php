<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\PaketSunat;
use App\Models\Pendaftaran;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftaran::with(['paketSunat', 'dokter']);

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter Pembayaran
        if ($request->filled('status_pembayaran')) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }

        // Filter Tanggal Tindakan
        if ($request->filled('tanggal_tindakan')) {
            $query->whereDate('tanggal_tindakan', $request->tanggal_tindakan);
        }

        // Filter Lokasi Pelayanan (Klinik / Rumah)
        if ($request->filled('lokasi_pelayanan')) {
            $query->where('lokasi_pelayanan', $request->lokasi_pelayanan);
        }

        // Pencarian Nama / No Reg / WA
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_pendaftaran', 'LIKE', "%{$search}%")
                  ->orWhere('no_antrean', 'LIKE', "%{$search}%")
                  ->orWhere('nama_anak', 'LIKE', "%{$search}%")
                  ->orWhere('nama_orang_tua', 'LIKE', "%{$search}%")
                  ->orWhere('no_whatsapp', 'LIKE', "%{$search}%");
            });
        }

        $pendaftarans = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        $today = \Carbon\Carbon::today();
        $sedangTindakan = Pendaftaran::whereDate('tanggal_tindakan', $today)
            ->where('status', 'sedang_tindakan')
            ->first();
        $antreanBerikutnya = Pendaftaran::whereDate('tanggal_tindakan', $today)
            ->whereIn('status', ['menunggu_antrean', 'dikonfirmasi'])
            ->orderByRaw("CASE WHEN status = 'menunggu_antrean' THEN 1 ELSE 2 END")
            ->orderBy('no_antrean', 'asc')
            ->first();

        return view('admin.pendaftaran.index', compact('pendaftarans', 'sedangTindakan', 'antreanBerikutnya'));
    }

    public function riwayat(Request $request)
    {
        $query = Pendaftaran::with(['paketSunat', 'dokter'])
            ->where('status', 'selesai');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_pendaftaran', 'LIKE', "%{$search}%")
                  ->orWhere('no_antrean', 'LIKE', "%{$search}%")
                  ->orWhere('nama_anak', 'LIKE', "%{$search}%")
                  ->orWhere('nama_orang_tua', 'LIKE', "%{$search}%")
                  ->orWhere('no_whatsapp', 'LIKE', "%{$search}%");
            });
        }

        $pendaftarans = $query->orderBy('updated_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.pendaftaran.riwayat', compact('pendaftarans'));
    }

    public function show(int $id)
    {
        $pendaftaran = Pendaftaran::with(['paketSunat', 'dokter', 'whatsappLogs' => function($q) {
            $q->orderBy('created_at', 'desc');
        }])->findOrFail($id);

        $dokters = Dokter::where('is_active', true)->get();
        $pakets = PaketSunat::where('is_active', true)->get();

        return view('admin.pendaftaran.show', compact('pendaftaran', 'dokters', 'pakets'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,dikonfirmasi,menunggu_antrean,sedang_tindakan,selesai,dibatalkan',
            'dokter_id' => 'nullable|exists:dokter,id',
            'catatan_admin' => 'nullable|string|max:500',
            'kirim_wa' => 'nullable|boolean',
        ]);

        $statusLama = $pendaftaran->status;
        $pendaftaran->status = $validated['status'];
        if (isset($validated['dokter_id'])) {
            $pendaftaran->dokter_id = $validated['dokter_id'];
        }
        if (isset($validated['catatan_admin'])) {
            $pendaftaran->catatan_admin = $validated['catatan_admin'];
        }
        $pendaftaran->save();

        // Jika dicentang atau status berubah ke dikonfirmasi, kirim notifikasi WA
        if ($request->boolean('kirim_wa') || ($statusLama === 'pending' && $validated['status'] === 'dikonfirmasi')) {
            try {
                WhatsAppService::sendKonfirmasiPendaftaran($pendaftaran);
            } catch (\Exception $e) {}
        }

        return back()->with('success', "Status pendaftaran {$pendaftaran->no_pendaftaran} berhasil diperbarui menjadi: " . strtoupper($pendaftaran->status));
    }

    public function updatePembayaran(Request $request, int $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        $validated = $request->validate([
            'status_pembayaran' => 'required|in:belum_bayar,lunas',
            'metode_pembayaran' => 'required|string',
        ]);

        $pendaftaran->status_pembayaran = $validated['status_pembayaran'];
        $pendaftaran->metode_pembayaran = $validated['metode_pembayaran'];
        $pendaftaran->save();

        return back()->with('success', 'Status pembayaran berhasil diperbarui menjadi ' . strtoupper($pendaftaran->status_pembayaran));
    }

    public function cetak(int $id)
    {
        $pendaftaran = Pendaftaran::with(['paketSunat', 'dokter'])->findOrFail($id);
        return view('admin.pendaftaran.cetak', compact('pendaftaran'));
    }

    public function kirimWa(Request $request, int $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $jenis = $request->input('jenis', 'konfirmasi');

        if ($jenis === 'konfirmasi') {
            WhatsAppService::sendKonfirmasiPendaftaran($pendaftaran);
        } elseif ($jenis === 'panggilan') {
            WhatsAppService::sendPanggilanAntrean($pendaftaran);
        }

        return back()->with('success', 'Notifikasi WhatsApp berhasil dikirim/disimpan ke log.');
    }

    public function destroy(int $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $noReg = $pendaftaran->no_pendaftaran;
        $pendaftaran->delete();

        return redirect()->route('admin.pendaftaran.index')->with('success', "Data pendaftaran {$noReg} berhasil dihapus.");
    }
}
