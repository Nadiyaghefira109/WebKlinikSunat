<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaketSunat;
use App\Models\Pendaftaran;
use App\Services\WhatsAppService;
use App\Services\XenditService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PendaftaranController extends Controller
{
    public function create(Request $request)
    {
        $pakets = PaketSunat::where('is_active', true)->orderByRaw('harga = 0, harga asc')->get();
        $dokters = Dokter::where('is_active', true)->get();
        $selectedPaketId = $request->query('paket_id');

        $kuotaPenuhDates = Pendaftaran::whereDate('tanggal_tindakan', '>=', Carbon::today())
            ->whereNotIn('status', ['dibatalkan', 'ditolak'])
            ->selectRaw('DATE(tanggal_tindakan) as tgl, COUNT(*) as total')
            ->groupBy('tgl')
            ->having('total', '>=', 7)
            ->pluck('tgl')
            ->toArray();

        $hariLiburMap = \App\Models\HariLibur::whereDate('tanggal', '>=', Carbon::today())
            ->get()
            ->mapWithKeys(fn($item) => [$item->tanggal->format('Y-m-d') => $item->keterangan ?? 'Klinik Libur / Dokter Berhalangan'])
            ->toArray();

        return view('pendaftaran.create', compact('pakets', 'dokters', 'selectedPaketId', 'kuotaPenuhDates', 'hariLiburMap'));
    }

    public function cekHomecare(Request $request)
    {
        $tanggal = $request->query('tanggal_tindakan');
        $sesi = $request->query('sesi_waktu');
        $lokasi = $request->query('lokasi_pelayanan', 'klinik');

        if ($lokasi !== 'rumah' || empty($tanggal) || empty($sesi)) {
            return response()->json(['available' => true, 'message' => null]);
        }

        $tgl = Carbon::parse($tanggal)->toDateString();
        $bentrok = Pendaftaran::where('lokasi_pelayanan', 'rumah')
            ->whereDate('tanggal_tindakan', $tgl)
            ->where('sesi_waktu', $sesi)
            ->whereNotIn('status', ['selesai', 'dibatalkan'])
            ->exists();

        if ($bentrok) {
            return response()->json([
                'available' => false,
                'message' => 'Mohon maaf, layanan Home Care pada jam/sesi tersebut tidak tersedia karena dokter sedang menangani pasien lain. Disarankan untuk memilih rentang waktu atau sesi lain.',
            ]);
        }

        return response()->json(['available' => true, 'message' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_anak' => 'required|string|max:150',
            'nik_anak' => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date|before:today',
            'usia_pasien' => ['required_without_all:tanggal_lahir,usia_tahun', 'nullable', 'regex:/^\d{1,2}-\d{1,2}$/'],
            'usia_tahun' => 'required_without_all:tanggal_lahir,usia_pasien|nullable|integer|min:0|max:100',
            'usia_bulan' => 'nullable|integer|min:0|max:11',
            'berat_badan' => 'nullable|numeric|min:1|max:300',
            'tinggi_badan' => 'nullable|numeric|min:10|max:250',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'nama_orang_tua' => 'required|string|max:150',
            'no_whatsapp' => 'required|string|min:9|max:20',
            'email' => 'nullable|email|max:100',
            'alamat' => 'required|string|max:500',
            'paket_sunat_id' => 'required|exists:paket_sunat,id',
            'dokter_id' => 'nullable|exists:dokter,id',
            'tanggal_tindakan' => 'required|date|after_or_equal:today',
            'sesi_waktu' => 'required|string',
            'catatan_kesehatan' => 'nullable|string|max:1000',
            'lokasi_pelayanan' => 'nullable|in:klinik,rumah',
            'patokan_lokasi' => 'nullable|string|max:500',
            'metode_pembayaran' => 'nullable|string',
        ], [
            'nama_anak.required' => 'Nama calon pasien wajib diisi.',
            'usia_pasien.required_without_all' => 'Usia pasien wajib dipilih.',
            'usia_pasien.regex' => 'Format pilihan usia pasien tidak valid.',
            'usia_tahun.required_without_all' => 'Usia pasien wajib diisi.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'nama_orang_tua.required' => 'Nama orang tua / wali wajib diisi.',
            'no_whatsapp.required' => 'Nomor WhatsApp aktif wajib diisi untuk konfirmasi antrean.',
            'alamat.required' => 'Alamat domisili lengkap wajib diisi.',
            'paket_sunat_id.required' => 'Silakan pilih paket sunat yang diinginkan.',
            'tanggal_tindakan.required' => 'Tanggal rencana tindakan wajib dipilih.',
            'tanggal_tindakan.after_or_equal' => 'Tanggal tindakan tidak boleh tanggal yang sudah lewat.',
        ]);

        $hariLibur = \App\Models\HariLibur::whereDate('tanggal', $validated['tanggal_tindakan'])->first();
        if ($hariLibur) {
            return back()
                ->withInput()
                ->withErrors([
                    'tanggal_tindakan' => 'Maaf, klinik sedang libur / dokter berhalangan pada tanggal tersebut (' . ($hariLibur->keterangan ?? 'Libur') . '). Silakan pilih tanggal lain.',
                ]);
        }

        $jumlahPasienHariItu = Pendaftaran::whereDate('tanggal_tindakan', $validated['tanggal_tindakan'])
            ->whereNotIn('status', ['dibatalkan', 'ditolak'])
            ->count();

        if ($jumlahPasienHariItu >= 7) {
            return back()
                ->withInput()
                ->withErrors([
                    'tanggal_tindakan' => 'Kuota pasien untuk tanggal tersebut sudah penuh (maksimal 7 pasien/hari). Silakan booking di hari esok atau pilih tanggal lain.',
                ]);
        }

        $paket = PaketSunat::findOrFail($validated['paket_sunat_id']);

        // Hitung / ambil Usia Pasien
        if (!empty($validated['usia_pasien'])) {
            [$usiaTahun, $usiaBulan] = array_map('intval', explode('-', $validated['usia_pasien']));
            if ($usiaTahun > 100 || $usiaBulan > 11 || ($usiaTahun === 0 && $usiaBulan === 0)) {
                return back()->withErrors([
                    'usia_pasien' => 'Pilihan usia pasien tidak valid.',
                ])->withInput();
            }
        } elseif (!empty($validated['tanggal_lahir'])) {
            $birthDate = Carbon::parse($validated['tanggal_lahir']);
            $diff = $birthDate->diff(Carbon::now());
            $usiaTahun = $diff->y;
            $usiaBulan = $diff->m;
        } else {
            $usiaTahun = (int) ($validated['usia_tahun'] ?? 0);
            $usiaBulan = (int) ($validated['usia_bulan'] ?? 0);
        }

        $tglTindakan = Carbon::parse($validated['tanggal_tindakan'])->toDateString();
        $lokasiPelayanan = $validated['lokasi_pelayanan'] ?? 'klinik';
        $isGratis = ($paket->harga <= 0);
        $token = Pendaftaran::generateToken();

        // Transaksi atomik ("siapa cepat dia dapat"): cegah bentrok Home Care & duplikat nomor antrean
        $pendaftaran = DB::transaction(function () use ($validated, $request, $paket, $usiaTahun, $usiaBulan, $tglTindakan, $lokasiPelayanan, $isGratis, $token) {
            if ($lokasiPelayanan === 'rumah') {
                $bentrokHomeCare = Pendaftaran::where('lokasi_pelayanan', 'rumah')
                    ->whereDate('tanggal_tindakan', $tglTindakan)
                    ->where('sesi_waktu', $validated['sesi_waktu'])
                    ->whereNotIn('status', ['selesai', 'dibatalkan'])
                    ->lockForUpdate()
                    ->exists();

                if ($bentrokHomeCare) {
                    return null;
                }
            }

            if ($lokasiPelayanan === 'rumah') {
                $noAntrean = null;
            } else {
                $existingAntreans = Pendaftaran::whereDate('tanggal_tindakan', $tglTindakan)
                    ->where('lokasi_pelayanan', '!=', 'rumah')
                    ->whereNotNull('no_antrean')
                    ->lockForUpdate()
                    ->pluck('no_antrean')
                    ->toArray();
                $antreanNum = 1;
                $noAntrean = 'A-' . str_pad($antreanNum, 2, '0', STR_PAD_LEFT);
                while (in_array($noAntrean, $existingAntreans)) {
                    $antreanNum++;
                    $noAntrean = 'A-' . str_pad($antreanNum, 2, '0', STR_PAD_LEFT);
                }
            }

            $noPendaftaran = Pendaftaran::generateNoPendaftaran();

            return Pendaftaran::create([
                'no_pendaftaran' => $noPendaftaran,
                'no_antrean' => $noAntrean,
                'user_id' => auth()->check() ? auth()->id() : null,
                'nama_anak' => strip_tags(trim($validated['nama_anak'])),
                'nik_anak' => !empty($validated['nik_anak']) ? strip_tags(trim($validated['nik_anak'])) : null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'usia_tahun' => $usiaTahun,
                'usia_bulan' => $usiaBulan,
                'berat_badan' => !empty($validated['berat_badan']) ? strip_tags(trim($validated['berat_badan'])) : null,
                'tinggi_badan' => !empty($validated['tinggi_badan']) ? strip_tags(trim($validated['tinggi_badan'])) : null,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? 'Laki-laki',
                'nama_orang_tua' => strip_tags(trim($validated['nama_orang_tua'])),
                'no_whatsapp' => preg_replace('/[^0-9]/', '', $validated['no_whatsapp']),
                'email' => !empty($validated['email']) ? filter_var(trim($validated['email']), FILTER_SANITIZE_EMAIL) : null,
                'alamat' => strip_tags(trim($validated['alamat'])),
                'patokan_lokasi' => !empty($validated['patokan_lokasi']) ? strip_tags(trim($validated['patokan_lokasi'])) : null,
                'lokasi_pelayanan' => $lokasiPelayanan,
                'paket_sunat_id' => $validated['paket_sunat_id'],
                'dokter_id' => $validated['dokter_id'] ?? null,
                'tanggal_tindakan' => $validated['tanggal_tindakan'],
                'sesi_waktu' => $validated['sesi_waktu'],
                'catatan_kesehatan' => !empty($validated['catatan_kesehatan']) ? strip_tags(trim($validated['catatan_kesehatan'])) : null,
                'status' => 'pending',
                'status_pembayaran' => $isGratis ? 'lunas' : 'belum_bayar',
                'metode_pembayaran' => $isGratis ? 'Program Sosial (Gratis - Verifikasi Klinik)' : ($validated['metode_pembayaran'] ?? 'SeaBank Transfer (No. 901814432242)'),
                'total_biaya' => $paket->harga,
                'token' => $token,
            ]);
        });

        if (!$pendaftaran) {
            return back()
                ->withInput()
                ->withErrors(['sesi_waktu' => 'Maaf, jadwal Home Care pada jam/sesi tersebut tidak tersedia karena dokter sedang menangani pasien lain. Disarankan untuk memilih rentang waktu atau sesi lain.'])
                ->with('error', 'Pendaftaran Home Care di jam tersebut tidak dapat dilakukan karena dokter sedang menangani pasien lain. Silakan pilih rentang waktu atau tanggal lain.');
        }

        // Buat Order & Transaksi Pembayaran Terintegrasi (Xendit Sandbox / COD)
        $rawMetode = $request->input('metode_pembayaran', 'Bayar di Kasir');
        $paymentMethod = $isGratis ? 'cod' : $request->input('payment_method');
        $channelCode = $isGratis ? 'COD' : $request->input('channel_code');

        if (!$paymentMethod) {
            if (stripos($rawMetode, 'kasir') !== false || stripos($rawMetode, 'cod') !== false) {
                $paymentMethod = 'cod';
                $channelCode = 'COD';
            } else {
                $paymentMethod = 'virtual_account';
                $channelCode = 'BCA';
            }
        }

        $order = Order::create([
            'pendaftaran_id' => $pendaftaran->id,
            'customer_name' => $pendaftaran->nama_orang_tua,
            'customer_email' => $pendaftaran->email,
            'customer_phone' => $pendaftaran->no_whatsapp,
            'shipping_address' => $pendaftaran->alamat,
            'total_amount' => $paket->harga,
            'order_status' => $paymentMethod === 'cod' ? 'menunggu_konfirmasi' : 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_name' => 'Layanan Khitan Modern - ' . $paket->nama_paket,
            'quantity' => 1,
            'price' => $paket->harga,
            'subtotal' => $paket->harga,
        ]);

        if (!$isGratis) {
            $xenditService = app(XenditService::class);
            $payment = $xenditService->createPayment($order, $paymentMethod, $channelCode);
        }

        // Perbarui keterangan metode pembayaran pada pendaftaran
        $isHome = ($pendaftaran->lokasi_pelayanan === 'rumah');
        $metodePembayaran = $isGratis
            ? 'Program Sosial (Gratis - Verifikasi Klinik)'
            : ($paymentMethod === 'cod'
                ? ($isHome ? 'Bayar Tunai ke Dokter di Rumah (COD)' : 'Bayar di Kasir Klinik (COD)')
                : ($request->input('metode_pembayaran') ?: (strtoupper($channelCode) . ' (' . ucfirst($paymentMethod) . ')')));

        $pendaftaran->update([
            'metode_pembayaran' => $metodePembayaran,
        ]);

        // Catat Notifikasi Masuk & Isi Chat dari Pasien Saat Mendaftar
        try {
            WhatsAppService::logIncomingRegistrationChat($pendaftaran);
        } catch (\Exception $e) {
            // Error log WA tidak membatalkan registrasi
        }

        // Langsung arahkan ke E-Tiket & Bukti Pendaftaran (dengan trigger buka WhatsApp otomatis)
        return redirect()->route('pendaftaran.tiket', $token)
            ->with('success', 'Pendaftaran berhasil dicatat! Silakan konfirmasi via WhatsApp ke Admin Klinik di bawah ini.')
            ->with('auto_open_wa', true);
    }

    public function tiket(string $token)
    {
        $pendaftaran = Pendaftaran::with(['paketSunat', 'dokter'])
            ->where('token', $token)
            ->firstOrFail();

        $chatText = WhatsAppService::buildPatientChatText($pendaftaran);
        $waAdminUrl = WhatsAppService::buildDirectUrl('085783323019', $chatText);

        return view('pendaftaran.tiket', compact('pendaftaran', 'waAdminUrl', 'chatText'));
    }

    public function lacak(Request $request)
    {
        $keyword = $request->query('q');
        $hasil = null;

        if ($keyword) {
            $hasil = Pendaftaran::with(['paketSunat', 'dokter'])
                ->where('no_pendaftaran', 'LIKE', "%{$keyword}%")
                ->orWhere('no_whatsapp', 'LIKE', "%{$keyword}%")
                ->orWhere('nama_anak', 'LIKE', "%{$keyword}%")
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('pendaftaran.lacak', compact('keyword', 'hasil'));
    }
}
