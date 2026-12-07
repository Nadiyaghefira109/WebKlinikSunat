@extends('layouts.admin')

@section('title', 'Dashboard Administrator')
@section('page-title', 'Dashboard Staf Administrasi')

@section('content')
<div class="space-y-8">

    <!-- Kartu Ringkas: Tandai Tanggal Libur Klinik / Dokter -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-center gap-2.5 shrink-0">
                <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-calendar-xmark"></i>
                </div>
                <div>
                    <h3 class="text-xs font-extrabold text-slate-900">Tandai Tanggal Libur Klinik / Dokter</h3>
                    <p class="text-[11px] text-slate-500">Tanggal yang ditandai tidak dapat di-booking pasien</p>
                </div>
            </div>

            <form action="{{ route('admin.hari-libur.store') }}" method="POST" class="flex flex-wrap items-center gap-2">
                @csrf
                <input type="date" name="tanggal" min="{{ date('Y-m-d') }}" required class="bg-slate-50 border border-slate-300 rounded-xl px-3 py-1.5 text-xs focus:ring-2 focus:ring-rose-500">
                <input type="text" name="keterangan" placeholder="Keterangan (opsional)" class="bg-slate-50 border border-slate-300 rounded-xl px-3 py-1.5 text-xs w-44 focus:ring-2 focus:ring-rose-500">
                <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl transition">
                    <i class="fa-solid fa-plus mr-1"></i> Tandai Libur
                </button>
            </form>
        </div>

        @if(isset($hariLiburs) && $hariLiburs->count() > 0)
            <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap gap-2">
                @foreach($hariLiburs as $libur)
                    <form action="{{ route('admin.hari-libur.destroy', $libur->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200 text-rose-800 text-[11px] font-bold">
                            <span>{{ $libur->tanggal->format('d M Y') }}</span>
                            @if($libur->keterangan)
                                <span class="font-normal text-rose-600">({{ $libur->keterangan }})</span>
                            @endif
                            <button type="submit" class="text-rose-500 hover:text-rose-800 ml-0.5" title="Hapus tanggal libur">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </span>
                    </form>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Banner Real-Time Pendaftar Baru (Muncul otomatis saat ada pendaftaran baru masuk via polling) -->
    <div id="dashboard-live-notif-banner" class="hidden bg-gradient-to-r from-amber-500 to-orange-500 text-white p-4 sm:p-5 rounded-3xl shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-white/20 flex items-center justify-center text-xl shrink-0 animate-pulse">
                <i class="fa-solid fa-bell"></i>
            </div>
            <div>
                <h4 class="font-black text-sm sm:text-base">Ada Pendaftaran Pasien Baru Masuk!</h4>
                <p id="dashboard-live-notif-text" class="text-xs text-amber-50 mt-0.5">Seorang customer baru saja mengisi formulir pendaftaran sunat.</p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a id="dashboard-live-notif-link" href="{{ route('admin.pendaftaran.index') }}" class="bg-white text-amber-700 hover:bg-amber-50 font-extrabold px-4 py-2 rounded-xl text-xs shadow transition">
                Lihat Detail Pendaftar
            </a>
            <button type="button" onclick="window.location.reload()" class="bg-slate-900/80 hover:bg-slate-900 text-white font-bold px-3.5 py-2 rounded-xl text-xs transition">
                <i class="fa-solid fa-rotate-right mr-1"></i> Muat Ulang
            </button>
        </div>
    </div>

    <!-- Top Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Stat 1 -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Pendaftaran</span>
                <span class="text-3xl font-black text-slate-900 mt-1 block">{{ $stats['total_pendaftaran'] }}</span>
                <span class="text-[11px] text-emerald-600 font-semibold mt-0.5 block">+{{ $stats['pendaftaran_hari_ini'] }} pendaftar hari ini</span>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <!-- Stat 2 -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Tindakan Hari Ini</span>
                <span class="text-3xl font-black text-slate-900 mt-1 block">{{ $stats['tindakan_hari_ini'] }}</span>
                <span class="text-[11px] text-teal-600 font-semibold mt-0.5 block">{{ $stats['antrean_aktif'] }} aktif di antrean/ruang</span>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-2xl">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
        </div>

        <!-- Stat 3 -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Menunggu Verifikasi</span>
                <span class="text-3xl font-black text-amber-600 mt-1 block">{{ $stats['menunggu_verifikasi'] }}</span>
                <span class="text-[11px] text-slate-500 font-medium mt-0.5 block">Pendaftaran baru pending</span>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
        </div>

        <!-- Stat 4 -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Estimasi Pendapatan</span>
                <span class="text-xl font-black text-slate-900 mt-1 block">Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</span>
                <span class="text-[11px] text-emerald-600 font-semibold mt-0.5 block">{{ $stats['selesai_bulan_ini'] }} pasien lunas bulan ini</span>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-2xl">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>
    </div>

    <!-- Tabel Pendaftaran Terbaru -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Pendaftaran Pasien Terbaru</h3>
                <p class="text-xs text-slate-500 mt-0.5">8 data registrasi pasien terbaru yang masuk melalui website</p>
            </div>
            <a href="{{ route('admin.pendaftaran.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                <span>Lihat Semua Data</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-5 whitespace-nowrap">No. Reg / Antrean</th>
                        <th class="py-3.5 px-5 whitespace-nowrap">Nama Anak (Usia)</th>
                        <th class="py-3.5 px-5 whitespace-nowrap">Orang Tua / No. WA</th>
                        <th class="py-3.5 px-5 whitespace-nowrap">Paket Sunat</th>
                        <th class="py-3.5 px-5 whitespace-nowrap">Jadwal Tindakan</th>
                        <th class="py-3.5 px-5 whitespace-nowrap">Status Pelayanan</th>
                        <th class="py-3.5 px-5 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($pendaftaranTerbaru as $reg)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-4 px-5 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <span class="font-mono font-bold text-slate-900">{{ $reg->no_pendaftaran }}</span>
                                    @if($reg->status === 'pending')
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-amber-100 text-amber-800 border border-amber-200">Baru</span>
                                    @endif
                                </div>
                                <span class="inline-flex items-center justify-center whitespace-nowrap mt-1 font-mono font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded text-[11px] tracking-wider">{{ $reg->no_antrean ?? '-' }}</span>
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="font-bold text-slate-900 block">{{ $reg->nama_anak }}</span>
                                <span class="text-xs text-slate-500">{{ $reg->formatted_usia_singkat }}</span>
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="font-semibold text-slate-800 block">{{ $reg->nama_orang_tua }}</span>
                                <span class="text-xs text-slate-500 font-mono">{{ $reg->no_whatsapp }}</span>
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="font-bold text-emerald-700 block">{{ $reg->paketSunat->nama_paket ?? '-' }}</span>
                                <span class="text-xs text-slate-500">{{ $reg->formatted_biaya }}</span>
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="font-bold text-slate-800 block">{{ $reg->tanggal_tindakan->format('d/m/Y') }}</span>
                                <span class="text-xs text-slate-500">{{ $reg->sesi_waktu }}</span>
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold border whitespace-nowrap {{ $reg->status_badge['bg'] }}">
                                    <i class="fa-solid {{ $reg->status_badge['icon'] }}"></i>
                                    <span>{{ $reg->status_badge['label'] }}</span>
                                </span>
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                <a href="{{ route('admin.pendaftaran.show', $reg->id) }}" class="inline-flex items-center gap-1 bg-slate-100 hover:bg-emerald-600 hover:text-white text-slate-700 px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Belum ada data pendaftaran yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('scripts')
<script>
    window.addEventListener('elnara:pendaftar-baru', function (e) {
        const data = e.detail || {};
        const banner = document.getElementById('dashboard-live-notif-banner');
        const textEl = document.getElementById('dashboard-live-notif-text');
        const linkEl = document.getElementById('dashboard-live-notif-link');
        if (!banner || !data.items || !data.items.length) return;

        const newest = data.items[0];
        if (textEl) {
            textEl.textContent = newest.nama_anak + ' (Wali: ' + newest.nama_orang_tua + ') mendaftar paket ' + newest.paket + ' • ' + newest.no_pendaftaran;
        }
        if (linkEl) {
            linkEl.href = newest.url;
        }
        banner.classList.remove('hidden');
    });
</script>
@endpush
@endsection
