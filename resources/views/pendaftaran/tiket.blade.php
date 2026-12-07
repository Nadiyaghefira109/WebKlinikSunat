@extends('layouts.app')

@section('title', 'E-Tiket & Bukti Pendaftaran - ' . $pendaftaran->no_pendaftaran)

@push('styles')
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #print-area, #print-area * {
            visibility: visible;
        }
        #print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0;
            padding: 20px;
            box-shadow: none !important;
            border: none !important;
        }
        .no-print {
            display: none !important;
        }
    }
</style>
@endpush

@php
    $isSelesai = ($pendaftaran->status === 'selesai');
@endphp

@section('content')
<div class="bg-slate-100 py-10 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
        
        <!-- Action Toolbar (Back, Download PNG) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 no-print">
            <a href="{{ route('home') }}" id="btn-back-home" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-slate-900 transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Beranda</span>
            </a>
            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                <button type="button" id="btn-download-png" onclick="downloadBuktiPNG()" class="inline-flex items-center gap-2 {{ $isSelesai ? 'bg-slate-900 hover:bg-black shadow-slate-900/20' : 'bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 shadow-emerald-600/25' }} text-white px-4 py-2.5 rounded-xl text-xs sm:text-sm font-black shadow-md transition transform hover:-translate-y-0.5">
                    <i class="fa-solid fa-file-image"></i>
                    <span id="btn-download-png-text">Unduh Bukti Pesanan</span>
                </button>
            </div>
        </div>

        @if($isSelesai)
        <!-- Banner Status Selesai (Monokrom Hitam Putih) -->
        <div class="bg-slate-900 rounded-2xl p-4 sm:p-5 text-white shadow-lg mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print border border-slate-700">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center text-2xl shrink-0">
                    <i class="fa-solid fa-circle-check text-white"></i>
                </div>
                <div>
                    <span class="text-[11px] uppercase tracking-wider text-slate-300 font-extrabold block">Status Antrean:</span>
                    <h3 class="font-black text-sm sm:text-base leading-snug">Tindakan Sirkumsisi Telah Selesai</h3>
                    <p class="text-xs text-slate-300 mt-0.5">Tiket ini telah selesai dilayani dan disimpan sebagai arsip hitam-putih.</p>
                </div>
            </div>
            <span class="inline-flex items-center justify-center gap-1.5 bg-white text-slate-900 font-black px-4 py-2.5 rounded-xl text-xs shrink-0">
                <i class="fa-solid fa-check-double"></i>
                <span>SELESAI</span>
            </span>
        </div>
        @else
        <!-- Banner Direct Konfirmasi WhatsApp Admin -->
        <div class="bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 rounded-2xl p-4 sm:p-5 text-white shadow-xl mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print border border-emerald-400/40">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-xs rounded-xl flex items-center justify-center text-2xl shrink-0 shadow-inner">
                    <i class="fa-brands fa-whatsapp text-white"></i>
                </div>
                <div>
                    <span class="text-[11px] uppercase tracking-wider text-emerald-100 font-extrabold block">Langkah Terakhir:</span>
                    <h3 class="font-black text-sm sm:text-base leading-snug">Konfirmasi Pendaftaran ke WhatsApp Admin Klinik</h3>
                    <p class="text-xs text-emerald-100 mt-0.5">Rincian pesanan sudah siap. Klik tombol untuk langsung kirim rincian ke admin.</p>
                </div>
            </div>
            <a href="{{ $waAdminUrl }}" target="_blank" id="btn-wa-direct" class="inline-flex items-center justify-center gap-2 bg-white hover:bg-emerald-50 text-emerald-800 font-black px-6 py-3.5 rounded-xl text-xs sm:text-sm shadow-lg transition shrink-0 transform hover:-translate-y-0.5">
                <i class="fa-brands fa-whatsapp text-xl text-emerald-600"></i>
                <span>Kirim Konfirmasi ke WA</span>
            </a>
        </div>
        @endif

        <!-- Ticket Card Box (Otomatis Hitam-Putih jika status selesai) -->
        <div id="print-area" class="bg-white rounded-3xl border {{ $isSelesai ? 'border-slate-400 grayscale' : 'border-slate-200' }} shadow-xl overflow-hidden">
            
            <!-- Ticket Header -->
            <div class="{{ $isSelesai ? 'bg-gradient-to-r from-slate-800 via-slate-900 to-black' : 'bg-gradient-to-r from-emerald-700 via-teal-700 to-emerald-800' }} text-white p-6 sm:p-8 relative">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('images/logo-elnara.png') }}" 
                             alt="Logo Rumah Sunat Elnara" 
                             class="w-13 h-13 sm:w-14 sm:h-14 object-contain drop-shadow-md {{ $isSelesai ? 'grayscale contrast-125' : '' }}">
                        <div>
                            <span class="text-xs {{ $isSelesai ? 'text-slate-300' : 'text-emerald-200' }} font-bold tracking-widest uppercase">E-TIKET SIRKUMSISI DIGITAL</span>
                            <h1 class="text-xl sm:text-2xl font-black tracking-tight">RUMAH SUNAT ELNARA</h1>
                            <p class="text-xs {{ $isSelesai ? 'text-slate-300' : 'text-emerald-100' }}">Klinik El Medika • Rajabasa Raya</p>
                        </div>
                    </div>

                    <div class="text-left sm:text-right bg-white/10 sm:bg-transparent p-3 sm:p-0 rounded-xl">
                        <span class="text-[11px] {{ $isSelesai ? 'text-slate-300' : 'text-emerald-200' }} block uppercase font-medium">Nomor Registrasi:</span>
                        <div class="inline-flex items-center gap-1.5 mt-0.5">
                            <span id="no-pendaftaran-val" class="text-base sm:text-lg font-mono font-bold">{{ $pendaftaran->no_pendaftaran }}</span>
                            <button type="button" id="btn-copy-no-reg" data-copy="{{ $pendaftaran->no_pendaftaran }}" onclick="copyRek(this.getAttribute('data-copy'), this, event)" data-html2canvas-ignore="true" class="no-print inline-flex items-center justify-center {{ $isSelesai ? 'text-slate-300 hover:text-white' : 'text-emerald-200 hover:text-white' }} transition cursor-pointer bg-transparent border-0 p-1 rounded" title="Salin Nomor Registrasi" aria-label="Salin Nomor Registrasi">
                                <i class="fa-regular fa-copy text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Queue Number / Home Care Highlight Ribbon -->
            <div class="{{ $isSelesai ? 'bg-slate-100 border-slate-300' : 'bg-emerald-50 border-emerald-100' }} border-b p-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                <div>
                    @if($pendaftaran->isHomeCare())
                        <span class="text-xs font-bold {{ $isSelesai ? 'text-slate-600' : 'text-blue-700' }} uppercase tracking-wider block">
                            Jadwal Kunjungan Dokter ke Rumah (Home Care)
                        </span>
                        <div class="text-3xl sm:text-4xl font-black {{ $isSelesai ? 'text-slate-900' : 'text-blue-900' }} mt-1">
                            HOME CARE
                        </div>
                        <span class="text-xs text-slate-500 mt-1 block">
                            @if($isSelesai)
                                <i class="fa-solid fa-check-double text-slate-700 mr-1"></i> Pesanan telah selesai diproses
                            @else
                                <i class="fa-solid fa-house-chimney-medical text-blue-600 mr-1"></i> Tim dokter & medis datang langsung ke kediaman Anda
                            @endif
                        </span>
                    @else
                        <span class="text-xs font-bold {{ $isSelesai ? 'text-slate-600' : 'text-emerald-700' }} uppercase tracking-wider block">
                            Nomor Antrean Tindakan
                        </span>
                        <div class="text-4xl sm:text-5xl font-black {{ $isSelesai ? 'text-slate-900' : 'text-emerald-800' }} mt-1">
                            {{ $pendaftaran->no_antrean ?? 'A-01' }}
                        </div>
                        <span class="text-xs text-slate-500 mt-1 block">
                            @if($isSelesai)
                                <i class="fa-solid fa-check-double text-slate-700 mr-1"></i> Pesanan telah selesai diproses
                            @else
                                <i class="fa-solid fa-hospital text-emerald-600 mr-1"></i> Tunjukkan nomor ini saat tiba di meja resepsionis klinik
                            @endif
                        </span>
                    @endif
                </div>

                <div class="flex flex-col items-center sm:items-end gap-1">
                    @if($isSelesai)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-slate-900 text-white mb-1">
                            <i class="fa-solid fa-check"></i> PESANAN SELESAI
                        </span>
                    @endif
                    <span class="text-xs font-bold text-slate-600">Tgl Tindakan:</span>
                    <span class="text-sm font-extrabold text-slate-800">{{ $pendaftaran->tanggal_tindakan->translatedFormat('d F Y') }}</span>
                </div>
            </div>

            <!-- Ticket Body Details -->
            <div class="p-6 sm:p-8 space-y-6">
                <!-- Grid Data Pasien -->
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Informasi Calon Pasien & Wali</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm bg-slate-50 p-5 rounded-2xl border border-slate-100">
                        <div>
                            <span class="text-xs text-slate-500 block">Nama Pasien:</span>
                            <span class="font-extrabold text-slate-900 text-base">{{ $pendaftaran->nama_anak }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-500 block mb-1.5">Profil Fisik Pasien:</span>
                            <div class="grid grid-cols-3 gap-2 text-center">
                                <div class="bg-white border border-slate-200 rounded-xl px-2.5 py-1.5">
                                    <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold block">Usia</span>
                                    <span class="text-xs font-extrabold text-slate-900">{{ $pendaftaran->formatted_usia_singkat }}</span>
                                </div>
                                <div class="bg-white border border-slate-200 rounded-xl px-2.5 py-1.5">
                                    <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold block">Berat</span>
                                    <span class="text-xs font-extrabold text-slate-900">{{ $pendaftaran->berat_badan ? rtrim(rtrim(number_format($pendaftaran->berat_badan, 1, '.', ''), '0'), '.') . ' kg' : '-' }}</span>
                                </div>
                                <div class="bg-white border border-slate-200 rounded-xl px-2.5 py-1.5">
                                    <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold block">Tinggi</span>
                                    <span class="text-xs font-extrabold text-slate-900">{{ $pendaftaran->tinggi_badan ? rtrim(rtrim(number_format($pendaftaran->tinggi_badan, 1, '.', ''), '0'), '.') . ' cm' : '-' }}</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="text-xs text-slate-500 block">Nama Orang Tua / Wali:</span>
                            <span class="font-bold text-slate-800">{{ $pendaftaran->nama_orang_tua }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-500 block">No. WhatsApp:</span>
                            <span class="font-bold text-slate-800">{{ $pendaftaran->no_whatsapp }}</span>
                        </div>
                        <div class="sm:col-span-2">
                            <span class="text-xs text-slate-500 block">Alamat:</span>
                            <span class="text-xs text-slate-700 font-medium">{{ $pendaftaran->alamat }}</span>
                        </div>
                    </div>
                </div>

                <!-- Grid Data Layanan -->
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Layanan & Jadwal Tindakan</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm bg-slate-50 p-5 rounded-2xl border border-slate-100">
                        <div>
                            <span class="text-xs text-slate-500 block">Paket Sunat:</span>
                            <span class="font-extrabold text-emerald-700">{{ $pendaftaran->paketSunat->nama_paket ?? '-' }}</span>
                            <span class="text-xs text-slate-500 block mt-0.5">{{ $pendaftaran->paketSunat->metode ?? '' }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-500 block">Estimasi Tarif:</span>
                            <span class="font-black text-slate-900 text-lg">{{ $pendaftaran->formatted_biaya }}</span>
                            @if($pendaftaran->status_pembayaran === 'lunas')
                                <div class="mt-1 flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1 text-[11px] font-black text-emerald-800 bg-emerald-100 px-2.5 py-0.5 rounded-full border border-emerald-300">
                                        <i class="fa-solid fa-circle-check text-emerald-600"></i> LUNAS
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div>
                            <span class="text-xs text-slate-500 block">Tanggal Tindakan:</span>
                            <span class="font-bold text-slate-800">{{ $pendaftaran->tanggal_tindakan->translatedFormat('l, d F Y') }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-500 block">Sesi Waktu:</span>
                            <span class="font-bold text-slate-800">{{ $pendaftaran->sesi_waktu }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-500 block">Lokasi Pelayanan:</span>
                            @if($pendaftaran->isHomeCare())
                                <span class="inline-flex items-center gap-1 text-xs font-black text-blue-700 bg-blue-50 border border-blue-200 px-2.5 py-0.5 rounded-full mt-0.5">
                                    <i class="fa-solid fa-house-chimney-medical"></i> Panggilan ke Rumah (Home Care)
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-xs font-black text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full mt-0.5">
                                    <i class="fa-solid fa-hospital"></i> Di Klinik Elnara
                                </span>
                            @endif
                        </div>
                        <div>
                            <span class="text-xs text-slate-500 block">Metode Pembayaran:</span>
                            <span class="font-semibold text-slate-800 text-xs">{{ $pendaftaran->metode_pembayaran ?? 'Tunai / COD' }}</span>
                        </div>
                        <div class="sm:col-span-2">
                            <span class="text-xs text-slate-500 block">Dokter Praktisi:</span>
                            <span class="font-bold text-slate-800">{{ $pendaftaran->dokter ? $pendaftaran->dokter->nama_lengkap : 'Dokter Praktisi Rumah Sunat Elnara' }}</span>
                        </div>
                        @if($pendaftaran->isHomeCare() && $pendaftaran->patokan_lokasi)
                            <div class="sm:col-span-2">
                                <span class="text-xs text-slate-500 block font-semibold text-blue-700">Patokan Lokasi Rumah:</span>
                                <div class="text-xs text-blue-900 bg-blue-50 p-3 rounded-xl border border-blue-200 mt-1 flex items-start gap-2">
                                    <i class="fa-solid fa-location-dot text-blue-600 mt-0.5"></i>
                                    <span>{{ $pendaftaran->patokan_lokasi }}</span>
                                </div>
                            </div>
                        @endif
                        @if($pendaftaran->catatan_kesehatan)
                            <div class="sm:col-span-2">
                                <span class="text-xs text-slate-500 block">Catatan Kesehatan / Alergi:</span>
                                <span class="text-xs text-amber-800 bg-amber-50 p-2 rounded-lg block border border-amber-200 mt-1">{{ $pendaftaran->catatan_kesehatan }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Petunjuk Pelaksanaan -->
                <div class="p-5 rounded-2xl border border-dashed border-slate-300 {{ $pendaftaran->isHomeCare() ? 'bg-blue-50/40' : 'bg-emerald-50/30' }}">
                    @if($pendaftaran->isHomeCare())
                        <div class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                            <h4 class="font-extrabold text-blue-900 text-sm flex items-center gap-1.5">
                                <i class="fa-solid fa-house-chimney-medical text-blue-600"></i>
                                <span>Petunjuk Layanan Sunat di Rumah (Home Care):</span>
                            </h4>
                            <p>1. Tim dokter dan paramedis akan berkunjung langsung ke alamat rumah Anda sesuai tanggal & sesi waktu terpilih.</p>
                            <p>2. Pastikan ananda sudah sarapan ringan dan ruangan tindakan di rumah dalam kondisi bersih, sejuk, serta cukup penerangan.</p>
                            <p>3. Tim medis kami akan menghubungi Anda via WhatsApp sebelum berangkat untuk konfirmasi dan <i>share live location</i>.</p>
                            @if($pendaftaran->status_pembayaran !== 'lunas')
                                <p class="font-bold text-emerald-800 bg-emerald-100/80 p-2 rounded-lg border border-emerald-300">
                                    <i class="fa-solid fa-hand-holding-dollar text-emerald-700 mr-1"></i> Pembayaran Tunai (COD) diserahkan langsung ke Dokter di tempat setelah tindakan selesai (tidak perlu ke kasir klinik).
                                </p>
                            @else
                                <p class="font-bold text-emerald-800">✅ Pembayaran telah lunas secara online.</p>
                            @endif
                            <p class="font-semibold text-slate-700">📍 <strong>Alamat Tujuan:</strong> {{ $pendaftaran->alamat }} @if($pendaftaran->patokan_lokasi) <br><span class="text-blue-700">📌 Patokan: {{ $pendaftaran->patokan_lokasi }}</span> @endif</p>
                        </div>
                    @else
                        <div class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                            <h4 class="font-extrabold text-slate-900 text-sm flex items-center gap-1.5">
                                <i class="fa-solid fa-circle-info text-emerald-600"></i>
                                <span>Petunjuk Saat Datang ke Klinik:</span>
                            </h4>
                            <p>1. Hadir 15 menit sebelum sesi untuk pemeriksaan tanda vital dan tensi.</p>
                            <p>2. Pastikan ananda sudah sarapan ringan dan dalam kondisi sehat (tidak demam tinggi).</p>
                            <p>3. Tunjukkan tiket ini lewat HP ke petugas di meja administrasi.</p>
                            <p>4. Pembayaran boleh dilakukan langsung saat datang ke klinik setelah verifikasi di lokasi agar aman &amp; terpercaya.</p>
                            <p class="font-semibold text-emerald-700">📍 Lokasi: Jl. Pagar Alam No. 45, Kedaton, Bandar Lampung (Klinik El Medika).</p>
                        </div>
                    @endif
                </div>

            </div>

            <!-- Ticket Bottom Spacing -->
            <div class="bg-slate-50 h-4 border-t border-slate-100"></div>

        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
    // Unduh Bukti Pesanan / E-Tiket dalam Format PNG Berkualitas Tinggi (Scale 2x)
    function downloadBuktiPNG() {
        const printArea = document.getElementById('print-area');
        if (!printArea) return;

        const btn = document.getElementById('btn-download-png');
        const btnText = document.getElementById('btn-download-png-text');
        const originalHtml = btnText ? btnText.innerHTML : 'Unduh Bukti Pesanan';

        if (btnText) {
            btnText.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyiapkan Gambar PNG...';
        }
        if (btn) btn.disabled = true;

        setTimeout(() => {
            html2canvas(printArea, {
                scale: 2,
                useCORS: true,
                allowTaint: true,
                backgroundColor: '#ffffff',
                scrollX: 0,
                scrollY: 0,
                logging: false
            }).then(canvas => {
                if (typeof isTiketSelesai !== 'undefined' && isTiketSelesai) {
                    const ctx = canvas.getContext('2d');
                    const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                    const d = imgData.data;
                    for (let i = 0; i < d.length; i += 4) {
                        const gray = 0.299 * d[i] + 0.587 * d[i + 1] + 0.114 * d[i + 2];
                        d[i] = d[i + 1] = d[i + 2] = gray;
                    }
                    ctx.putImageData(imgData, 0, 0);
                }

                const noReg = document.getElementById('no-pendaftaran-val')?.innerText?.trim() || '{{ $pendaftaran->no_pendaftaran }}';
                const link = document.createElement('a');
                link.download = 'Bukti-Pesanan-' + noReg + '.png';
                link.href = canvas.toDataURL('image/png');
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

                if (typeof markTiketActionDone === 'function') {
                    markTiketActionDone('png_done');
                }

                if (btnText) {
                    btnText.innerHTML = '<i class="fa-solid fa-check"></i> Gambar PNG Berhasil Diunduh!';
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
        textarea.setAttribute('readonly', '');
        textarea.style.position = 'fixed';
        textarea.style.top = '0';
        textarea.style.left = '0';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.focus();
        textarea.select();
        textarea.setSelectionRange(0, textarea.value.length);
        try {
            if (document.execCommand('copy')) {
                showCopiedFeedback(btn);
            }
        } catch (err) {}
        document.body.removeChild(textarea);
    }

    function showCopiedFeedback(btn) {
        if (!btn) return;
        if (!btn.dataset.originalHtml) {
            btn.dataset.originalHtml = btn.innerHTML;
        }
        btn.innerHTML = '<i class="fa-solid fa-check text-emerald-400 text-xs"></i>';
        clearTimeout(btn._copyTimer);
        btn._copyTimer = setTimeout(() => {
            btn.innerHTML = btn.dataset.originalHtml;
        }, 2000);
    }

    try { localStorage.removeItem('elnara_pendaftaran_draft_v1'); } catch (e) {}

    // =========================================================
    // SIMPAN RIWAYAT E-TIKET & PERINGATAN KELUAR SEBELUM KONFIRMASI/UNDUH
    // =========================================================
    const TIKET_STORAGE_KEY = 'elnara_last_tiket';
    const currentNoPendaftaran = @json($pendaftaran->no_pendaftaran);
    const currentNamaPasien = @json($pendaftaran->nama_anak);
    const currentTiketUrl = @json(route('pendaftaran.tiket', $pendaftaran->token));
    const isTiketSelesai = @json($isSelesai);

    function getTiketState() {
        try {
            const raw = localStorage.getItem(TIKET_STORAGE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (parsed && parsed.no_pendaftaran === currentNoPendaftaran) {
                    return parsed;
                }
            }
        } catch (e) {}
        return {
            no_pendaftaran: currentNoPendaftaran,
            nama_pasien: currentNamaPasien,
            url: currentTiketUrl,
            wa_done: false,
            png_done: false,
            saved_at: Date.now()
        };
    }

    function saveTiketState(state) {
        try {
            localStorage.setItem(TIKET_STORAGE_KEY, JSON.stringify(state));
        } catch (e) {}
    }

    window.markTiketActionDone = function(key) {
        const state = getTiketState();
        state[key] = true;
        saveTiketState(state);
    };

    function hasCompletedConfirmationOrDownload() {
        if (isTiketSelesai) return true;
        const state = getTiketState();
        return Boolean(state.wa_done || state.png_done);
    }

    // Jika pesanan sudah selesai, bersihkan pengingat dari Beranda; jika belum, simpan di browser
    if (isTiketSelesai) {
        try { localStorage.removeItem(TIKET_STORAGE_KEY); } catch (e) {}
    } else {
        saveTiketState(getTiketState());
    }

    document.addEventListener('DOMContentLoaded', function() {
        const btnWaDirect = document.getElementById('btn-wa-direct');
        if (btnWaDirect) {
            btnWaDirect.addEventListener('click', function() {
                markTiketActionDone('wa_done');
            });
        }
    });

    @if(session('auto_open_wa'))
    // Buka chat WhatsApp secara otomatis di tab baru begitu halaman e-tiket terbuka
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            window.open(@json($waAdminUrl), '_blank');
        }, 600);
    });
    @endif
</script>
@endpush
