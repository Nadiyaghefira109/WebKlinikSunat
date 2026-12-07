@extends('layouts.admin')

@section('title', 'Detail Pendaftaran - ' . $pendaftaran->no_pendaftaran)
@section('page-title', 'Detail Pendaftaran Pasien')

@section('content')
<div class="space-y-6">

    <!-- Top Navigation Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <a href="{{ route('admin.pendaftaran.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-emerald-600 transition">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Pasien</span>
        </a>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.pendaftaran.cetak', $pendaftaran->id) }}" target="_blank" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-800 border border-slate-300 px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                <i class="fa-solid fa-print text-emerald-600"></i>
                <span>Invoice</span>
            </a>
            <a href="{{ route('pendaftaran.tiket', $pendaftaran->token) }}" target="_blank" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                <i class="fa-solid fa-ticket"></i>
                <span>Lihat E-Tiket Publik</span>
            </a>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Left: Patient Details -->
        <div class="lg:col-span-7 space-y-6">
            
            <!-- Card 1: Data Identitas -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <span class="text-xs font-mono font-bold text-slate-400 uppercase">NO. PENDAFTARAN</span>
                        <h3 class="text-xl font-black text-slate-900 mt-0.5">{{ $pendaftaran->no_pendaftaran }}</h3>
                    </div>
                    <div class="text-right">
                        <span class="text-xs font-bold text-slate-400 uppercase block">NO. ANTREAN</span>
                        <span class="text-2xl font-black text-emerald-700">{{ $pendaftaran->no_antrean ?? '-' }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs sm:text-sm">
                    <div class="bg-slate-50/80 border border-slate-100 rounded-2xl p-3.5">
                        <span class="text-[11px] text-slate-400 block font-semibold uppercase tracking-wide">Nama Calon Pasien</span>
                        <span class="font-extrabold text-slate-900 text-base block mt-0.5">{{ $pendaftaran->nama_anak }}</span>
                    </div>
                    <div class="bg-slate-50/80 border border-slate-100 rounded-2xl p-3.5">
                        <span class="text-[11px] text-slate-400 block font-semibold uppercase tracking-wide">Usia / Berat / Tinggi Badan</span>
                        <span class="font-bold text-slate-800 block mt-1">
                            {{ $pendaftaran->formatted_usia }}
                            @if($pendaftaran->berat_badan) • BB: {{ $pendaftaran->berat_badan }} kg @endif
                            @if($pendaftaran->tinggi_badan) • TB: {{ $pendaftaran->tinggi_badan }} cm @endif
                        </span>
                    </div>
                    <div class="bg-slate-50/80 border border-slate-100 rounded-2xl p-3.5">
                        <span class="text-[11px] text-slate-400 block font-semibold uppercase tracking-wide">NIK Pasien</span>
                        <span class="font-mono font-semibold text-slate-800 block mt-0.5">{{ $pendaftaran->nik_anak ?? '-' }}</span>
                    </div>
                    <div class="bg-slate-50/80 border border-slate-100 rounded-2xl p-3.5">
                        <span class="text-[11px] text-slate-400 block font-semibold uppercase tracking-wide">Lokasi Pelayanan</span>
                        <div class="mt-1">
                            @if($pendaftaran->isHomeCare())
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-blue-100 text-blue-800 border border-blue-200">
                                    <i class="fa-solid fa-house-chimney-medical text-blue-600"></i> Panggilan ke Rumah (Home Care)
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    <i class="fa-solid fa-hospital text-emerald-600"></i> Di Klinik Elnara
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="bg-slate-50/80 border border-slate-100 rounded-2xl p-3.5">
                        <span class="text-[11px] text-slate-400 block font-semibold uppercase tracking-wide">Nama Orang Tua / Wali</span>
                        <span class="font-bold text-slate-900 block mt-0.5">{{ $pendaftaran->nama_orang_tua }}</span>
                    </div>
                    <div class="bg-slate-50/80 border border-slate-100 rounded-2xl p-3.5">
                        <span class="text-[11px] text-slate-400 block font-semibold uppercase tracking-wide">No. WhatsApp</span>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pendaftaran->no_whatsapp) }}" target="_blank" class="font-bold text-emerald-600 hover:underline font-mono inline-flex items-center gap-1.5 mt-0.5">
                            <i class="fa-brands fa-whatsapp"></i> {{ $pendaftaran->no_whatsapp }}
                        </a>
                    </div>
                    @if($pendaftaran->email)
                        <div class="sm:col-span-2 bg-slate-50/80 border border-slate-100 rounded-2xl p-3.5">
                            <span class="text-[11px] text-slate-400 block font-semibold uppercase tracking-wide">Email</span>
                            <span class="text-slate-700 font-medium block mt-0.5">{{ $pendaftaran->email }}</span>
                        </div>
                    @endif
                    <div class="sm:col-span-2 bg-slate-50/80 border border-slate-100 rounded-2xl p-3.5">
                        <span class="text-[11px] text-slate-400 block font-semibold uppercase tracking-wide">Alamat Tempat Tinggal</span>
                        <span class="text-slate-800 leading-relaxed font-semibold block mt-0.5">{{ $pendaftaran->alamat }}</span>
                    </div>
                    @if($pendaftaran->isHomeCare() && $pendaftaran->patokan_lokasi)
                        <div class="sm:col-span-2">
                            <span class="text-xs text-blue-700 block font-bold">Patokan / Panduan Arah Rumah Pasien:</span>
                            <div class="p-3 bg-blue-50 border border-blue-200 rounded-xl text-blue-900 text-xs mt-1 flex items-start gap-2">
                                <i class="fa-solid fa-location-dot text-blue-600 mt-0.5"></i>
                                <span>{{ $pendaftaran->patokan_lokasi }}</span>
                            </div>
                        </div>
                    @endif
                    @if($pendaftaran->catatan_kesehatan)
                        <div class="sm:col-span-2">
                            <span class="text-xs text-slate-400 block font-medium">Catatan Alergi / Kesehatan Khusus:</span>
                            <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-amber-900 text-xs mt-1">
                                {{ $pendaftaran->catatan_kesehatan }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Riwayat Notifikasi WhatsApp -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h3 class="font-bold text-slate-900 text-sm flex items-center gap-2">
                        <i class="fa-brands fa-whatsapp text-emerald-500 text-base"></i>
                        <span>Riwayat Notifikasi WhatsApp Gateway</span>
                    </h3>
                    <form action="{{ route('admin.pendaftaran.kirimWa', $pendaftaran->id) }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="jenis" value="konfirmasi">
                        <button type="submit" class="inline-flex items-center gap-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1.5 rounded-lg border border-emerald-200 transition">
                            <i class="fa-solid fa-paper-plane text-[10px]"></i>
                            <span>Kirim Ulang WA</span>
                        </button>
                    </form>
                </div>

                <div class="pt-4 space-y-3">
                    @forelse($pendaftaran->whatsappLogs as $log)
                        <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-2xl text-xs space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-slate-800">{{ $log->jenis_pesan }}</span>
                                <span class="text-[11px] text-slate-400">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="text-slate-600 whitespace-pre-line text-[11px] bg-white p-2.5 rounded-xl border border-slate-100">{{ $log->pesan }}</div>
                            <div class="text-[10px] text-emerald-600 font-semibold flex items-center gap-1">
                                <i class="fa-solid fa-check-double"></i> Terkirim ke {{ $log->no_whatsapp }}
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-xs text-slate-400">
                            Belum ada riwayat notifikasi WhatsApp untuk pasien ini.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Right: Actions & Status Management -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Update Status Pelayanan -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="font-bold text-slate-900 text-sm pb-3 border-b border-slate-100 flex items-center justify-between">
                    <span>Kelola Status Pelayanan</span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $pendaftaran->status_badge['bg'] }}">
                        <i class="fa-solid {{ $pendaftaran->status_badge['icon'] }}"></i>
                        <span>{{ $pendaftaran->status_badge['label'] }}</span>
                    </span>
                </h3>

                <form action="{{ route('admin.pendaftaran.updateStatus', $pendaftaran->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Perbarui Status:</label>
                        <select name="status" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-emerald-500">
                            <option value="pending" {{ $pendaftaran->status == 'pending' ? 'selected' : '' }}>Pending (Menunggu Verifikasi)</option>
                            <option value="dikonfirmasi" {{ $pendaftaran->status == 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                            <option value="menunggu_antrean" {{ $pendaftaran->status == 'menunggu_antrean' ? 'selected' : '' }}>Menunggu Antrean (Hadir di Klinik)</option>
                            <option value="sedang_tindakan" {{ $pendaftaran->status == 'sedang_tindakan' ? 'selected' : '' }}>Sedang Tindakan (Ruang Bedah)</option>
                            <option value="selesai" {{ $pendaftaran->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ $pendaftaran->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="kirim_wa" id="kirim_wa" value="1" class="rounded text-emerald-600 focus:ring-emerald-500">
                        <label for="kirim_wa" class="text-xs text-slate-700 font-semibold cursor-pointer">Kirim pembaruan notifikasi ke WhatsApp pasien</label>
                    </div>

                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs shadow-md shadow-emerald-600/20 transition">
                        Simpan Perubahan Status
                    </button>
                </form>
            </div>

            <!-- Update Status Pembayaran -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="font-bold text-slate-900 text-sm pb-3 border-b border-slate-100 flex items-center justify-between">
                    <span>Kasir & Pembayaran</span>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $pendaftaran->status_pembayaran == 'lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                        {{ $pendaftaran->status_pembayaran }}
                    </span>
                </h3>

                <form action="{{ route('admin.pendaftaran.updatePembayaran', $pendaftaran->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <span class="text-xs text-slate-400 block font-medium">Total Tarif:</span>
                        <div class="text-2xl font-black text-slate-900 mt-0.5">
                            {{ $pendaftaran->formatted_biaya }}
                        </div>
                        <span class="text-[11px] text-slate-500 block">{{ $pendaftaran->paketSunat->nama_paket ?? '-' }}</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Status Pembayaran:</label>
                        <select name="status_pembayaran" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs font-semibold focus:ring-2 focus:ring-emerald-500">
                            <option value="belum_bayar" {{ $pendaftaran->status_pembayaran == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                            <option value="lunas" {{ $pendaftaran->status_pembayaran == 'lunas' ? 'selected' : '' }}>Lunas</option>
                        </select>
                    </div>

                    @if($pendaftaran->isHomeCare())
                        <div class="p-3 bg-blue-50 border border-blue-200 rounded-xl text-blue-800 text-xs">
                            <i class="fa-solid fa-info-circle mr-1 text-blue-600"></i> <strong>Layanan Home Care:</strong> Pasien tidak membayar di kasir klinik. Pembayaran tunai/COD diserahkan langsung ke tim dokter saat tiba di lokasi rumah.
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Metode Pembayaran:</label>
                        <select name="metode_pembayaran" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-emerald-500">
                            @if($pendaftaran->isHomeCare())
                                <option value="Bayar Tunai ke Dokter di Rumah (COD)" {{ str_contains($pendaftaran->metode_pembayaran, 'Dokter') || str_contains($pendaftaran->metode_pembayaran, 'Rumah') ? 'selected' : '' }}>Bayar Tunai ke Dokter di Rumah (COD)</option>
                            @else
                                <option value="Bayar di Kasir Klinik (COD)" {{ str_contains($pendaftaran->metode_pembayaran, 'Kasir') || str_contains($pendaftaran->metode_pembayaran, 'Klinik') ? 'selected' : '' }}>Bayar di Kasir Klinik (COD)</option>
                            @endif
                            <option value="QRIS (Semua Bank / E-Wallet)" {{ str_contains($pendaftaran->metode_pembayaran, 'QRIS') ? 'selected' : '' }}>QRIS (Semua E-Wallet / Bank)</option>
                            <option value="Virtual Account BCA / Mandiri / BRI" {{ str_contains($pendaftaran->metode_pembayaran, 'Virtual Account') ? 'selected' : '' }}>Virtual Account</option>
                            <option value="Transfer Bank" {{ $pendaftaran->metode_pembayaran == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank Manual</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition">
                        Perbarui Kasir & Kwitansi
                    </button>
                </form>
            </div>

        </div>

    </div>
</div>
@endsection
