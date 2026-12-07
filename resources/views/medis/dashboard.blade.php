@extends('layouts.admin')

@section('title', 'Dashboard Ruang Bedah (Dokter)')
@section('page-title', 'Dashboard Ruang Bedah (Dokter)')

@section('content')
<div class="space-y-6">

    <!-- Spotlight Antrean Aktif Dokter (Realtime Terhubung Meja Admin) -->
    <div class="bg-gradient-to-r from-emerald-900 via-teal-900 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-300 text-2xl shrink-0">
                <i class="fa-solid fa-stethoscope"></i>
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 bg-emerald-400/20 text-emerald-300 border border-emerald-400/30 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold uppercase">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        <span>ANTREAN AKTIF DOKTER</span>
                    </span>
                </div>
                <h3 class="text-xl sm:text-2xl font-black mt-1" id="medis-nama-pasien">
                    {{ $sedangTindakan?->nama_anak ?? 'Menunggu Pasien Masuk' }}
                </h3>
                <p class="text-xs text-emerald-100/80 mt-0.5" id="medis-detail-pasien">
                    @if($sedangTindakan)
                        {{ $sedangTindakan->paketSunat->nama_paket ?? '-' }} • Usia {{ $sedangTindakan->formatted_usia_singkat }} • Wali: {{ $sedangTindakan->nama_orang_tua }}
                    @else
                        Nomor antrean otomatis berganti ketika admin memanggil atau mengubah nomor antrean
                    @endif
                </p>
            </div>
        </div>

        <!-- Spotlight Nomor Antrean Raksasa untuk Dokter -->
        <div class="flex items-center justify-between md:justify-end gap-5 bg-white/10 backdrop-blur p-4 rounded-2xl border border-white/15 shrink-0">
            <div class="text-left md:text-right">
                <span class="text-[10px] text-emerald-200 font-bold uppercase tracking-wider block">Nomor Antrean:</span>
                <span id="medis-nomor-antrean" class="text-4xl sm:text-5xl font-black font-mono tracking-tight text-white">
                    {{ $nomorAktif }}
                </span>
            </div>
            <div class="flex flex-col gap-2">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.antrean.index') }}" class="bg-white hover:bg-teal-50 text-teal-900 font-extrabold px-4 py-2 rounded-xl text-xs shadow-sm transition text-center whitespace-nowrap">
                        <i class="fa-solid fa-sliders text-teal-600 mr-1"></i> Kontrol Antrean
                    </a>
                @endif
                <a href="{{ route('antrean.display') }}" target="_blank" class="bg-teal-700/70 hover:bg-teal-700 border border-teal-500 text-white font-bold px-4 py-2 rounded-xl text-xs transition text-center whitespace-nowrap">
                    <i class="fa-solid fa-tv mr-1"></i> Monitor TV
                </a>
            </div>
        </div>
    </div>

    <!-- Medis Greeting Card -->
    <div class="bg-gradient-to-r from-white via-emerald-50/40 to-teal-50/40 rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100/80 text-emerald-800 text-[11px] font-bold uppercase tracking-wider">
                <i class="fa-regular fa-calendar-check"></i>
                <span>Pelayanan Medis Sirkumsisi • {{ $today->copy()->locale('id')->translatedFormat('l, d F Y') }}</span>
            </span>
            <h2 class="text-lg sm:text-xl font-black text-slate-900 mt-2">Selamat Bertugas, {{ auth()->user()->name }}!</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pantau antrean pasien siap tindakan hari ini di ruang bedah dengan tenang dan teratur.</p>
        </div>
    </div>

    <!-- Quick Stats Medis -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <span class="text-xs text-slate-400 font-bold uppercase">Pasien Hari Ini</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $stats['total_hari_ini'] }} Pasien</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <span class="text-xs text-amber-600 font-bold uppercase">Siap Tindakan</span>
            <div class="text-2xl font-black text-amber-600 mt-1">{{ $stats['siap_tindakan'] }} Pasien</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <span class="text-xs text-emerald-600 font-bold uppercase">Selesai Hari Ini</span>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $stats['selesai_hari_ini'] }} Pasien</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <span class="text-xs text-sky-600 font-bold uppercase">Booking Besok</span>
            <div class="text-2xl font-black text-sky-700 mt-1">{{ $stats['total_besok'] }} Pasien</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-indigo-200/80 shadow-sm col-span-2 sm:col-span-1">
            <span class="text-xs text-indigo-600 font-bold uppercase">Rekap Bulan Ini</span>
            <div class="text-2xl font-black text-indigo-700 mt-1">{{ $stats['selesai_bulan_ini'] }} Selesai</div>
            <span class="text-[11px] text-slate-400">Data jasa medis {{ $today->translatedFormat('F Y') }}</span>
        </div>
    </div>

    <!-- Antrean Pasien Khitan Hari Ini -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-extrabold text-slate-900 text-sm">Pasien Tindakan Hari Ini</h3>
            <span class="text-xs text-slate-400 font-medium">{{ $pasienHariIni->count() }} Terdaftar</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-6 whitespace-nowrap min-w-[7rem]">No. Antrean</th>
                        <th class="py-3 px-6">Nama Pasien & Profil</th>
                        <th class="py-3 px-6">Paket Sirkumsisi</th>
                        <th class="py-3 px-6">Catatan Riwayat / Alergi</th>
                        <th class="py-3 px-6">Status Pelayanan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($pasienHariIni as $item)
                        <tr class="hover:bg-slate-50 transition {{ $item->status == 'sedang_tindakan' ? 'bg-emerald-50/50' : '' }}">
                            <td class="py-4 px-6 whitespace-nowrap">
                                @if($item->isHomeCare())
                                    <span class="inline-flex items-center gap-1 text-xs font-bold text-blue-700 bg-blue-50 border border-blue-200 px-3 py-1 rounded-xl">
                                        <i class="fa-solid fa-house-chimney-medical"></i> Home Care
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center whitespace-nowrap font-mono font-black text-emerald-900 bg-emerald-100/80 border border-emerald-300 px-3.5 py-1.5 rounded-xl text-xs sm:text-sm tracking-wider">
                                        {{ $item->no_antrean ?? '-' }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <strong class="text-slate-900 block">{{ $item->nama_anak }}</strong>
                                <span class="text-xs text-slate-500">
                                    {{ $item->formatted_usia }}
                                    @if($item->berat_badan) • BB: {{ $item->berat_badan }} kg @endif
                                    @if($item->tinggi_badan) • TB: {{ $item->tinggi_badan }} cm @endif
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-slate-900 block">{{ $item->paketSunat->nama_paket ?? '-' }}</span>
                                <span class="text-xs text-emerald-600">{{ $item->paketSunat->metode ?? '' }}</span>
                            </td>
                            <td class="py-4 px-6">
                                @if($item->catatan_kesehatan)
                                    <span class="text-xs text-amber-800 bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-200 block max-w-xs">
                                        {{ $item->catatan_kesehatan }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">Tidak ada alergi / catatan khusus</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $item->status_badge['bg'] }}">
                                    <i class="fa-solid {{ $item->status_badge['icon'] }}"></i>
                                    <span>{{ $item->status_badge['label'] }}</span>
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Belum ada pasien yang dijadwalkan untuk hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Jadwal Booking Besok & Pemantauan Kontrol Pascasunat -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Jadwal Booking Besok -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900">Jadwal Booking Besok</h3>
                    <p class="text-xs text-slate-500">{{ $tomorrow->translatedFormat('l, d F Y') }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-700">
                    {{ $bookingBesok->count() }} Pasien
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="py-3 px-4">Antrean</th>
                            <th class="py-3 px-4">Pasien</th>
                            <th class="py-3 px-4">Paket</th>
                            <th class="py-3 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($bookingBesok as $b)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4 font-mono font-bold text-slate-700">{{ $b->no_antrean ?? '-' }}</td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-slate-900">{{ $b->nama_anak }}</div>
                                    <div class="text-xs text-slate-400">Wali: {{ $b->nama_orang_tua }}</div>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600">{{ $b->paketSunat->nama_paket ?? '-' }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                        {{ ucfirst(str_replace('_', ' ', $b->status)) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400 text-xs">Belum ada pasien yang booking untuk besok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pemantauan Kontrol Pascasunat -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900">Pemantauan Kontrol Pascasunat</h3>
                    <p class="text-xs text-slate-500">Daftar pasien selesai tindakan (estimasi kontrol H+3)</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                    {{ $pasienKontrol->count() }} Terbaru
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="py-3 px-4">Pasien</th>
                            <th class="py-3 px-4">Tgl Sunat</th>
                            <th class="py-3 px-4">Jadwal Kontrol</th>
                            <th class="py-3 px-4">Kontak Wali</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($pasienKontrol as $pk)
                            @php
                                $tglSunat = \Carbon\Carbon::parse($pk->tanggal_tindakan);
                                $tglKontrol = $tglSunat->copy()->addDays(3);
                                $lewatKontrol = $tglKontrol->isPast() && !$tglKontrol->isToday();
                            @endphp
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4">
                                    <div class="font-bold text-slate-900">{{ $pk->nama_anak }}</div>
                                    <div class="text-xs text-slate-400">{{ $pk->paketSunat->nama_paket ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600">{{ $tglSunat->format('d/m/Y') }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $lewatKontrol ? 'bg-amber-100 text-amber-800' : 'bg-emerald-50 text-emerald-700' }}">
                                        {{ $tglKontrol->format('d/m/Y') }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600">
                                    {{ $pk->no_wa ?? $pk->no_hp ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400 text-xs">Belum ada data pasien selesai tindakan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    (function () {
        const namaEl = document.getElementById('medis-nama-pasien');
        const detailEl = document.getElementById('medis-detail-pasien');
        const nomorEl = document.getElementById('medis-nomor-antrean');

        async function refreshMedisAntrean() {
            try {
                const res = await fetch('{{ route("api.antrean.realtime") }}', {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();
                if (!data) return;

                if (nomorEl && data.nomor_aktif) {
                    nomorEl.textContent = data.nomor_aktif;
                }
                if (namaEl && data.nama_anak) {
                    namaEl.textContent = data.nama_anak;
                }
                if (detailEl && data.paket) {
                    detailEl.textContent = data.paket + (data.status_teks ? ' • ' + data.status_teks : '');
                }
            } catch (e) {}
        }

        setInterval(refreshMedisAntrean, 5000);
    })();
</script>
@endpush
