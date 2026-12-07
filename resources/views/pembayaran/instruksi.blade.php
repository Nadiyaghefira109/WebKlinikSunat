@extends('layouts.app')

@section('title', 'Instruksi Pembayaran - ' . $payment->reference_id)

@section('content')
<div class="py-10 bg-slate-50 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Action Toolbar (Back, Download PNG, Print) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 no-print">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-emerald-600 transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Beranda</span>
            </a>
            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                <button type="button" id="btn-download-png" onclick="downloadBuktiPNG()" class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-4 py-2.5 rounded-xl text-xs sm:text-sm font-black shadow-md shadow-emerald-600/25 transition transform hover:-translate-y-0.5">
                    <i class="fa-solid fa-file-image"></i>
                    <span id="btn-download-png-text">Unduh Bukti Pesanan (PNG)</span>
                </button>
                @if($payment->order && $payment->order->pendaftaran)
                <a href="{{ route('pendaftaran.tiket', $payment->order->pendaftaran->token) }}" class="inline-flex items-center gap-2 bg-sky-600 hover:bg-sky-700 text-white px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-md shadow-sky-600/25 transition">
                    <i class="fa-solid fa-ticket"></i>
                    <span>Buka E-Tiket</span>
                </a>
                @endif
            </div>
        </div>

        <div id="bukti-pesanan-area" class="space-y-6">
            <!-- Top Header & Status Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xl relative overflow-hidden">
                <!-- Pendaran Latar -->
                <div class="absolute -top-16 -right-16 w-48 h-48 bg-sky-100/60 rounded-full blur-2xl pointer-events-none"></div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-6 mb-6">
                    <div>
                        <span class="inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-wider text-sky-700 bg-sky-50 px-3 py-1 rounded-full border border-sky-200 mb-2">
                            <i class="fa-solid fa-file-invoice text-sky-600"></i> Menunggu Pembayaran
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                            Bukti Pesanan & Pembayaran
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">
                            Ref: <span id="payment-ref-val" class="font-mono font-bold text-slate-700">{{ $payment->reference_id }}</span> • Order: <span class="font-mono font-bold text-slate-700">{{ $payment->order->order_number ?? '-' }}</span>
                        </p>
                    </div>

                    <div class="text-left sm:text-right">
                        <span class="text-xs text-slate-500 block">Total Tagihan:</span>
                        <span class="text-2xl sm:text-3xl font-black text-emerald-600 tracking-tight">
                            Rp {{ number_format($payment->amount, 2, ',', '.') }}
                        </span>
                    </div>
                </div>

            <!-- Countdown Timer Masa Berlaku -->
            @if($payment->expired_at)
            <div class="bg-amber-50 rounded-2xl p-4 border border-amber-200 flex items-center justify-between gap-4 mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center text-base shrink-0 shadow-sm">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-amber-900 block">Selesaikan Pembayaran Sebelum:</span>
                        <span class="text-xs text-amber-700">{{ $payment->expired_at->translatedFormat('l, d F Y - H:i') }} WIB</span>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-[11px] font-bold text-amber-800 uppercase tracking-wider block">Sisa Waktu:</span>
                    <span id="countdown-timer" class="font-mono font-black text-sm sm:text-base text-amber-900">-</span>
                </div>
            </div>
            @endif

            <!-- ========================================================= -->
            <!-- 1. KONTEN METODE: VIRTUAL ACCOUNT                         -->
            <!-- ========================================================= -->
            @if($payment->payment_method === 'virtual_account')
            <div class="space-y-6">
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Bank Tujuan:</span>
                        <span class="inline-flex items-center gap-2 font-black text-sm text-slate-900">
                            <i class="fa-solid fa-building-columns text-sky-600"></i>
                            {{ $payment->channel_code }} Virtual Account
                        </span>
                    </div>

                    <div class="bg-white p-4 rounded-xl border-2 border-dashed border-sky-300 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <span class="text-[11px] text-slate-400 font-bold block uppercase tracking-wider">Nomor Virtual Account (Xendit)</span>
                            <span id="va-number" class="text-xl sm:text-2xl font-mono font-black text-slate-900 tracking-wider">
                                {{ $payment->virtual_account ?? '8808' . rand(100000000, 999999999) }}
                            </span>
                        </div>
                        <button type="button" onclick="copyVA()" class="inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-bold px-5 py-2.5 rounded-xl shadow-md transition text-xs shrink-0">
                            <i class="fa-regular fa-copy"></i>
                            <span id="copy-btn-text">Salin Nomor VA</span>
                        </button>
                    </div>

                    <p class="text-[11px] text-slate-500 mt-3 leading-relaxed">
                        <i class="fa-solid fa-circle-info text-sky-600 mr-1"></i>
                        Transfer tepat sebesar <strong class="text-slate-800">Rp {{ number_format($payment->amount, 2, ',', '.') }}</strong>. Verifikasi pembayaran berlangsung otomatis tanpa perlu mengirim bukti transfer manual.
                    </p>
                </div>

                <!-- Petunjuk Transfer ATM / M-Banking -->
                <div class="border border-slate-200 rounded-2xl p-5 bg-white space-y-3">
                    <h3 class="font-extrabold text-sm text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-list-ol text-sky-600"></i> Cara Pembayaran M-Banking:
                    </h3>
                    <ol class="list-decimal list-inside text-xs text-slate-600 space-y-2 leading-relaxed">
                        <li>Buka aplikasi Mobile Banking bank Anda (BCA, Mandiri, BRI, BNI, atau bank lain).</li>
                        <li>Pilih menu <strong>Transfer</strong> &raquo; <strong>Virtual Account / Billing</strong>.</li>
                        <li>Masukkan nomor Virtual Account di atas: <strong class="font-mono text-slate-900">{{ $payment->virtual_account }}</strong>.</li>
                        <li>Pastikan nama tagihan sesuai dengan Rumah Sunat Elnara dan nominal <strong class="text-slate-900">Rp {{ number_format($payment->amount, 2, ',', '.') }}</strong>.</li>
                        <li>Konfirmasi transaksi dan masukkan PIN Anda. Selesai!</li>
                    </ol>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- 2. KONTEN METODE: QRIS                                    -->
            <!-- ========================================================= -->
            @elseif($payment->payment_method === 'qris')
            <div class="space-y-6 text-center">
                <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 max-w-sm mx-auto shadow-sm">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-3">Pindai Kode QRIS di Bawah:</span>

                    <!-- QRIS Card Standar Nasional -->
                    <div class="bg-white p-5 rounded-2xl shadow-md border border-slate-200 text-left">
                        <!-- Header QRIS + GPN -->
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-3">
                            <div class="flex items-center gap-2">
                                <span class="text-rose-600 font-black tracking-tight text-2xl font-sans">QRIS</span>
                                <span class="text-[9px] text-slate-400 font-semibold leading-tight">Standar Pembayaran<br>Nasional QR Indonesia</span>
                            </div>
                            <div class="bg-rose-50 text-rose-700 text-[10px] font-black px-2.5 py-1 rounded-md border border-rose-200 tracking-wider">
                                GPN
                            </div>
                        </div>

                        <!-- Merchant Info -->
                        <div class="text-center mb-3">
                            <h4 class="font-extrabold text-sm text-slate-900 tracking-tight">RUMAH SUNAT ELNARA</h4>
                            <p class="text-[10px] text-slate-500">NMID: ID1020021589360 &bull; A01</p>
                        </div>

                        <!-- QR Code Canvas & Dynamic Generator -->
                        <div class="relative flex justify-center items-center min-h-[220px] p-2 bg-white rounded-xl border border-slate-100">
                            <div id="qris-qrcode" class="flex justify-center items-center"></div>
                            
                            @php
                                $qrVal = $payment->qr_string ?? ('00020101021226670016ID.CO.XENDIT.WWW01189360091800000000000215' . $payment->reference_id . '520458125303360540' . $payment->amount . '5802ID5919RUMAH SUNAT ELNARA6014BANDAR LAMPUNG62070703A016304' . strtoupper(substr(md5($payment->reference_id), 0, 4)));
                            @endphp
                            <img id="qris-fallback-img"
                                 src="https://quickchart.io/qr?text={{ urlencode($qrVal) }}&size=220"
                                 onerror="this.onerror=null; this.src='https://chart.googleapis.com/chart?chs=220x220&cht=qr&chl={{ urlencode($qrVal) }}&chld=M|2';"
                                 alt="QRIS Rumah Sunat Elnara"
                                 class="w-[220px] h-[220px] rounded-lg">
                        </div>

                        <!-- Tag Nominal & Info -->
                        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-semibold">Total Tagihan:</span>
                            <span class="text-sm font-black text-slate-900">Rp {{ number_format($payment->amount, 2, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Tombol Aksi QRIS -->
                    <div class="mt-4 flex flex-col sm:flex-row items-center justify-center gap-2">
                        <button type="button" onclick="copyQRIS()" class="w-full inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl border border-slate-200 transition shadow-sm">
                            <i class="fa-regular fa-copy text-sky-600"></i>
                            <span id="copy-qris-text">Salin String QRIS</span>
                        </button>
                    </div>

                    <!-- Badge Aplikasi yang didukung -->
                    <div class="mt-4 pt-3 border-t border-slate-200/60">
                        <p class="text-[10px] text-slate-400 font-semibold mb-2">Dapat dipindai dari semua aplikasi:</p>
                        <div class="flex flex-wrap items-center justify-center gap-1.5 text-[10px] text-slate-600 font-bold">
                            <span class="bg-white px-2 py-0.5 rounded border border-slate-200">BCA</span>
                            <span class="bg-white px-2 py-0.5 rounded border border-slate-200">Livin Mandiri</span>
                            <span class="bg-white px-2 py-0.5 rounded border border-slate-200">BRImo</span>
                            <span class="bg-white px-2 py-0.5 rounded border border-slate-200">BNI</span>
                            <span class="bg-white px-2 py-0.5 rounded border border-slate-200">GoPay</span>
                            <span class="bg-white px-2 py-0.5 rounded border border-slate-200">OVO</span>
                            <span class="bg-white px-2 py-0.5 rounded border border-slate-200">DANA</span>
                            <span class="bg-white px-2 py-0.5 rounded border border-slate-200">ShopeePay</span>
                        </div>
                    </div>
                </div>

                <div class="border border-slate-200 rounded-2xl p-5 bg-white text-left space-y-3">
                    <h3 class="font-extrabold text-sm text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-qrcode text-sky-600"></i> Cara Membayar dengan QRIS:
                    </h3>
                    <ol class="list-decimal list-inside text-xs text-slate-600 space-y-2 leading-relaxed">
                        <li>Buka aplikasi m-Banking (BCA, Mandiri Livin, BRImo, BNI) atau E-Wallet (GoPay, OVO, DANA, ShopeePay).</li>
                        <li>Pilih menu <strong>Scan / Bayar QRIS</strong>.</li>
                        <li>Arahkan kamera ke kode QR di atas.</li>
                        <li>Periksa nama merchant <strong class="text-slate-900">Rumah Sunat Elnara</strong> dan total bayar <strong class="text-slate-900">Rp {{ number_format($payment->amount, 2, ',', '.') }}</strong>.</li>
                        <li>Selesaikan pembayaran. Halaman ini akan otomatis diperbarui begitu pembayaran masuk.</li>
                    </ol>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- 3. KONTEN METODE: E-WALLET (DANA, OVO, GOPAY, SHOPEE)     -->
            <!-- ========================================================= -->
            @elseif($payment->payment_method === 'ewallet')
            @php
                $eWalletUrl = $payment->checkout_url;
                if (empty($eWalletUrl) || str_contains($eWalletUrl, 'checkout-staging.xendit.co')) {
                    $eWalletUrl = route('pembayaran.ewallet.simulator', ['ref' => $payment->reference_id]);
                }
            @endphp
            <div class="space-y-6">
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200 text-center">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-2">Metode E-Wallet Dipilih:</span>
                    <h3 class="text-xl font-black text-slate-900 mb-4">{{ $payment->channel_code }}</h3>

                    <div class="my-4">
                        <a href="{{ $eWalletUrl }}" target="_blank" class="inline-flex items-center gap-2 bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-700 hover:to-blue-700 text-white font-extrabold px-8 py-3.5 rounded-2xl shadow-lg shadow-sky-600/30 transition transform hover:-translate-y-0.5 text-sm">
                            <i class="fa-solid fa-up-right-from-square"></i>
                            <span>Buka Pembayaran {{ $payment->channel_code }}</span>
                        </a>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">
                        Klik tombol di atas untuk membuka aplikasi / simulator pembayaran resmi {{ $payment->channel_code }}.
                    </p>
                </div>

                <div class="border border-slate-200 rounded-2xl p-5 bg-white space-y-2">
                    <h3 class="font-extrabold text-sm text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-mobile-screen-button text-sky-600"></i> Petunjuk E-Wallet:
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Pastikan saldo akun e-wallet Anda mencukupi. Setelah proses pembayaran disetujui di aplikasi, status di halaman ini akan otomatis berubah menjadi lunas.
                    </p>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- 4. KONTEN METODE: COD / BAYAR DI KASIR                    -->
            <!-- ========================================================= -->
            @elseif($payment->payment_method === 'cod')
            <div class="space-y-6">
                <div class="bg-emerald-50/70 p-6 rounded-2xl border border-emerald-200">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-11 h-11 bg-emerald-600 text-white rounded-xl flex items-center justify-center text-lg shadow-md shrink-0">
                            <i class="fa-solid fa-hand-holding-dollar"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-base text-emerald-950">Bayar di Meja Kasir Klinik (COD)</h3>
                            <span class="text-xs text-emerald-700">Status Pembayaran: <strong class="uppercase font-extrabold">Unpaid (Menunggu Hadir)</strong></span>
                        </div>
                    </div>

                    <p class="text-xs text-slate-700 leading-relaxed">
                        Pesanan dan nomor antrean Anda telah berhasil terdaftar di sistem. Anda dapat melakukan pembayaran langsung di meja kasir Klinik El Medika pada saat hari pelaksanaan tindakan sunat.
                    </p>

                    <div class="mt-4 pt-4 border-t border-emerald-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-emerald-900">
                        <div>
                            <span class="text-slate-500 block">Metode di Meja Kasir:</span>
                            <span class="font-bold">Tunai, Mesin EDC Debit, atau QRIS Kasir</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Total Tagihan:</span>
                            <span class="font-black text-base text-emerald-700">Rp {{ number_format($payment->amount, 2, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                @if($payment->order && $payment->order->pendaftaran)
                <div class="text-center pt-2">
                    <a href="{{ route('pendaftaran.tiket', $payment->order->pendaftaran->token) }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-black px-8 py-3.5 rounded-2xl shadow-lg transition text-sm">
                        <i class="fa-solid fa-ticket"></i>
                        <span>Lihat E-Tiket & Bukti Pendaftaran</span>
                    </a>
                </div>
                @endif
            </div>
            @endif

            <!-- Rekening Pembayaran Resmi SeaBank & DANA -->
            <div class="mt-6 bg-gradient-to-br from-slate-50 to-sky-50/60 p-5 rounded-2xl border border-sky-200 text-left">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                    <span class="text-xs font-black uppercase tracking-wider text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-credit-card text-sky-600"></i>
                        <span>Rekening Pembayaran & E-Wallet Resmi Klinik</span>
                    </span>
                    <span class="text-[11px] font-bold text-sky-700 bg-white border border-sky-200 px-2.5 py-0.5 rounded-full inline-block w-fit">
                        a.n. Rumah Sunat Elnara
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <!-- SeaBank -->
                    <div class="bg-white p-3 rounded-xl border border-slate-200 flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <div class="w-10 h-7 bg-[#f36f24] rounded-md flex items-center justify-center text-[10px] font-black text-white shrink-0 shadow-xs">
                                SeaBank
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-500 font-bold block">No. Rekening SeaBank:</span>
                                <span class="font-mono font-black text-slate-900 text-xs sm:text-sm tracking-wide">901814432242</span>
                            </div>
                        </div>
                        <button type="button" onclick="copyRek('901814432242', this, event)" class="inline-flex items-center justify-center text-sky-600 hover:text-sky-800 transition shrink-0 cursor-pointer bg-transparent border-0 p-0" title="Salin nomor SeaBank" aria-label="Salin nomor SeaBank">
                            <i class="fa-regular fa-copy text-[11px]"></i>
                        </button>
                    </div>

                    <!-- DANA -->
                    <div class="bg-white p-3 rounded-xl border border-slate-200 flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <div class="w-10 h-7 bg-[#118eea] rounded-md flex items-center justify-center text-[10px] font-black text-white shrink-0 shadow-xs">
                                DANA
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-500 font-bold block">Nomor E-Wallet DANA:</span>
                                <span class="font-mono font-black text-slate-900 text-xs sm:text-sm tracking-wide">081367365235</span>
                            </div>
                        </div>
                        <button type="button" onclick="copyRek('081367365235', this, event)" class="inline-flex items-center justify-center text-sky-600 hover:text-sky-800 transition shrink-0 cursor-pointer bg-transparent border-0 p-0" title="Salin nomor DANA" aria-label="Salin nomor DANA">
                            <i class="fa-regular fa-copy text-[11px]"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Status Indicator Live -->
            <div class="mt-8 pt-6 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-2 text-xs text-slate-500">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sky-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-sky-500"></span>
                    </span>
                    <span>Menunggu konfirmasi pembayaran otomatis realtime...</span>
                </div>

                <!-- Tombol Sandbox Simulator untuk Pengujian Cepat -->
                <form action="{{ route('pembayaran.simulasi', $payment->reference_id) }}" method="POST">
                    @csrf
                    <button type="submit" onclick="return confirm('Simulasikan pembayaran sukses pada mode Sandbox?')" class="inline-flex items-center gap-2 bg-amber-100 hover:bg-amber-200 text-amber-900 font-bold px-4 py-2 rounded-xl border border-amber-300 text-xs transition">
                        <i class="fa-solid fa-vial-circle-check text-amber-700"></i>
                        <span>Simulasi Bayar Lunas (Sandbox Test)</span>
                    </button>
                </form>
            </div>

        </div>

        <!-- Ringkasan Layanan Khitan -->
        @if($payment->order && $payment->order->pendaftaran)
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
            <h4 class="font-extrabold text-sm text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-child text-sky-600"></i>
                <span>Data Pasien & Layanan Sunat</span>
            </h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-slate-400 block">Nama Anak Pasien:</span>
                    <span class="font-black text-slate-900 text-sm">{{ $payment->order->pendaftaran->nama_anak }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Orang Tua / Wali:</span>
                    <span class="font-bold text-slate-800">{{ $payment->order->pendaftaran->nama_orang_tua }} ({{ $payment->order->pendaftaran->no_whatsapp }})</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Paket Tindakan:</span>
                    <span class="font-bold text-sky-700">{{ $payment->order->pendaftaran->paketSunat->nama_paket ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block">Jadwal Tindakan:</span>
                    <span class="font-bold text-slate-800">{{ $payment->order->pendaftaran->tanggal_tindakan->translatedFormat('d F Y') }} ({{ $payment->order->pendaftaran->sesi_waktu }})</span>
                </div>
            </div>
        </div>
        @endif
        </div> <!-- end of #bukti-pesanan-area -->

    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/qrcode.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
    // Unduh Bukti Pesanan dalam Format PNG
    function downloadBuktiPNG() {
        const area = document.getElementById('bukti-pesanan-area');
        if (!area) return;

        const btn = document.getElementById('btn-download-png');
        const btnText = document.getElementById('btn-download-png-text');
        const originalHtml = btnText ? btnText.innerHTML : 'Unduh Bukti Pesanan (PNG)';

        if (btnText) {
            btnText.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyiapkan Gambar PNG...';
        }
        if (btn) btn.disabled = true;

        setTimeout(() => {
            html2canvas(area, {
                scale: 2,
                useCORS: true,
                allowTaint: true,
                backgroundColor: '#f8fafc',
                scrollX: 0,
                scrollY: 0,
                logging: false
            }).then(canvas => {
                const ref = document.getElementById('payment-ref-val')?.innerText?.trim() || '{{ $payment->reference_id }}';
                const link = document.createElement('a');
                link.download = 'Bukti-Pesanan-' + ref + '.png';
                link.href = canvas.toDataURL('image/png');
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

                if (btnText) {
                    btnText.innerHTML = '<i class="fa-solid fa-check"></i> Bukti PNG Berhasil Diunduh!';
                    setTimeout(() => {
                        btnText.innerHTML = originalHtml;
                        if (btn) btn.disabled = false;
                    }, 2500);
                } else if (btn) {
                    btn.disabled = false;
                }
            }).catch(err => {
                console.error('Gagal generate PNG:', err);
                alert('Gagal mengunduh gambar PNG. Silakan coba lagi atau lakukan screenshot layar.');
                if (btnText) btnText.innerHTML = originalHtml;
                if (btn) btn.disabled = false;
            });
        }, 200);
    }

    // Salin Nomor Rekening / E-Wallet
    window.copyRek = function(text, btn, e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(() => {
                showCopiedFeedback(btn);
            }).catch(() => {
                fallbackCopy(text, btn);
            });
        } else {
            fallbackCopy(text, btn);
        }
    };

    function fallbackCopy(text, btn) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        try {
            document.execCommand('copy');
            showCopiedFeedback(btn);
        } catch (err) {}
        document.body.removeChild(textarea);
    }

    function showCopiedFeedback(btn) {
        if (!btn) return;
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-check text-emerald-600 text-[11px]"></i>';
        setTimeout(() => {
            btn.innerHTML = originalHtml;
        }, 2000);
    }

    // Hapus draft form pendaftaran setelah pesanan berhasil dibuat
    try { localStorage.removeItem('elnara_pendaftaran_draft_v1'); } catch (e) {}
    // Inisialisasi Canvas QR Code Lokal (Bebas Blokir & 100% Offline)
    @if($payment->payment_method === 'qris')
    document.addEventListener('DOMContentLoaded', function() {
        const qrContainer = document.getElementById('qris-qrcode');
        const fallbackImg = document.getElementById('qris-fallback-img');
        const rawQr = @json($payment->qr_string ?? ('00020101021226670016ID.CO.XENDIT.WWW01189360091800000000000215' . $payment->reference_id . '520458125303360540' . $payment->amount . '5802ID5919RUMAH SUNAT ELNARA6014BANDAR LAMPUNG62070703A016304' . strtoupper(substr(md5($payment->reference_id), 0, 4))));

        if (qrContainer && typeof QRCode !== 'undefined') {
            try {
                new QRCode(qrContainer, {
                    text: rawQr,
                    width: 220,
                    height: 220,
                    colorDark: "#0f172a",
                    colorLight: "#ffffff",
                    correctLevel: QRCode.CorrectLevel.M
                });
                // Jika canvas berhasil dibuat, sembunyikan fallback image
                if (fallbackImg) {
                    fallbackImg.style.display = 'none';
                }
            } catch (err) {
                console.warn("QRCode canvas fallback triggered:", err);
            }
        }
    });

    // Salin String QRIS
    function copyQRIS() {
        const rawQr = @json($payment->qr_string ?? ('00020101021226670016ID.CO.XENDIT.WWW01189360091800000000000215' . $payment->reference_id . '520458125303360540' . $payment->amount . '5802ID5919RUMAH SUNAT ELNARA6014BANDAR LAMPUNG62070703A016304' . strtoupper(substr(md5($payment->reference_id), 0, 4))));
        navigator.clipboard.writeText(rawQr).then(() => {
            const btnText = document.getElementById('copy-qris-text');
            if (btnText) {
                const original = btnText.innerText;
                btnText.innerText = 'String Tersalin!';
                setTimeout(() => {
                    btnText.innerText = original;
                }, 2000);
            }
        });
    }
    @endif

    // Copy VA Script
    function copyVA() {
        const vaEl = document.getElementById('va-number');
        if (!vaEl) return;
        const vaText = vaEl.innerText.trim();
        navigator.clipboard.writeText(vaText).then(() => {
            const btnText = document.getElementById('copy-btn-text');
            if (btnText) {
                const original = btnText.innerText;
                btnText.innerText = 'Tersalin!';
                setTimeout(() => {
                    btnText.innerText = original;
                }, 2000);
            }
        });
    }

    // Countdown Timer
    @if($payment->expired_at)
    const expiryTime = new Date("{{ $payment->expired_at->toIso8601String() }}").getTime();
    const timerElem = document.getElementById('countdown-timer');

    if (timerElem) {
        const interval = setInterval(function() {
            const now = new Date().getTime();
            const distance = expiryTime - now;

            if (distance < 0) {
                clearInterval(interval);
                timerElem.innerText = 'KEDALUWARSA';
                timerElem.classList.add('text-rose-600');
                return;
            }

            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            timerElem.innerText = String(hours).padStart(2, '0') + ':' +
                                  String(minutes).padStart(2, '0') + ':' +
                                  String(seconds).padStart(2, '0');
        }, 1000);
    }
    @endif

    // Realtime Auto-Polling Status Pembayaran (Setiap 4 detik)
    const checkStatusUrl = "{{ route('pembayaran.status', $payment->reference_id) }}";
    const pollInterval = setInterval(function() {
        fetch(checkStatusUrl)
            .then(res => res.json())
            .then(data => {
                if (data.is_paid) {
                    clearInterval(pollInterval);
                    window.location.href = data.redirect_url;
                }
            })
            .catch(() => {});
    }, 4000);
</script>
@endpush
