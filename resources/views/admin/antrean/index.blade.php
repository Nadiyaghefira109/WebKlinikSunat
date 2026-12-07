@extends('layouts.admin')

@section('title', 'Papan Kendali Antrean Harian')
@section('page-title', 'Papan Kendali Antrean Sirkumsisi')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar (Tersusun Rapih & Sejajar) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <div class="space-y-0.5">
            <div class="flex items-center gap-2">
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Antrean Operasional</h3>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    {{ $today->translatedFormat('l, d F Y') }}
                </span>
            </div>
            <p class="text-xs text-slate-500">Panggil dan atur urutan pasien masuk ke ruang tindakan secara tertib</p>
        </div>

        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5 shrink-0">
            <!-- Toggle Status Buka / Tutup Antrean -->
            <form action="{{ route('admin.antrean.toggleStatus') }}" method="POST" class="inline-flex">
                @csrf
                @if($isAntreanAktif)
                    <button type="submit" class="inline-flex items-center gap-2 whitespace-nowrap bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 px-3.5 py-2.5 rounded-xl text-xs font-bold transition shadow-xs" title="Klik untuk menonaktifkan nomor antrean saat klinik tutup atau belum mulai">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                        <span>Antrean AKTIF</span>
                        <span class="bg-rose-600 text-white px-2 py-0.5 rounded-md text-[10px]">Tutup</span>
                    </button>
                @else
                    <button type="submit" class="inline-flex items-center gap-2 whitespace-nowrap bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-300 px-3.5 py-2.5 rounded-xl text-xs font-bold transition shadow-xs" title="Klik untuk mengaktifkan nomor antrean saat klinik sudah buka">
                        <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                        <span>Antrean NON-AKTIF</span>
                        <span class="bg-emerald-600 text-white px-2 py-0.5 rounded-md text-[10px]">Buka</span>
                    </button>
                @endif
            </form>

            <a href="{{ route('antrean.display') }}" target="_blank" class="inline-flex items-center gap-2 whitespace-nowrap bg-slate-900 hover:bg-slate-800 text-teal-300 px-3.5 py-2.5 rounded-xl text-xs font-bold transition shadow-xs">
                <i class="fa-solid fa-tv"></i>
                <span>Monitor TV</span>
            </a>

            <form action="{{ route('admin.antrean.lanjutBerikutnya') }}" method="POST" class="inline-flex">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 whitespace-nowrap bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-xs font-bold transition shadow-md shadow-emerald-600/20">
                    <i class="fa-solid fa-forward-step"></i>
                    <span>Lanjut Antrean Berikutnya</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Active Spotlight Queue Card -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
        
        <!-- Box 1: Pasien Sedang Ditangani di Ruang Bedah -->
        <div class="bg-gradient-to-br from-emerald-800 to-teal-900 text-white p-6 sm:p-7 rounded-3xl shadow-xl flex flex-col justify-between min-h-[260px]">
            <div>
                <div class="flex items-center justify-between gap-2 pb-4 border-b border-white/10">
                    <span class="inline-flex items-center gap-1.5 bg-emerald-500/20 text-emerald-200 border border-emerald-400/40 px-3 py-1 rounded-full text-xs font-bold uppercase">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        <span>SEDANG TINDAKAN</span>
                    </span>
                    <span class="text-xs text-emerald-200 font-semibold">Ruang Bedah Sirkumsisi</span>
                </div>

                <div class="my-6">
                    <span class="text-[11px] text-emerald-200 font-bold tracking-wider block uppercase">Nomor Antrean:</span>
                    <div class="text-5xl sm:text-6xl font-black text-white mt-1 tracking-tight">
                        {{ $sedangTindakan->no_antrean ?? '-' }}
                    </div>
                    <div class="text-xl font-bold text-emerald-50 mt-2">
                        {{ $sedangTindakan->nama_anak ?? 'Tidak ada pasien di ruang bedah' }}
                    </div>
                    @if($sedangTindakan)
                        <div class="text-xs text-emerald-200 mt-1">
                            {{ $sedangTindakan->paketSunat->nama_paket ?? '' }} • {{ $sedangTindakan->dokter->nama_lengkap ?? ($sedangTindakan->dokter->nama ?? 'Dokter Jaga') }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-4 border-t border-emerald-700/60 flex items-center justify-between gap-3 min-h-[52px]">
                @if($sedangTindakan)
                    <span class="text-xs text-emerald-200 truncate">Wali: <strong class="text-white">{{ $sedangTindakan->nama_orang_tua }}</strong></span>
                    <form action="{{ route('admin.antrean.selesai', $sedangTindakan->id) }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" class="bg-white hover:bg-emerald-50 text-emerald-900 font-extrabold px-4 py-2 rounded-xl text-xs transition shadow-md whitespace-nowrap">
                            <i class="fa-solid fa-check-double mr-1 text-emerald-600"></i> Tandai Selesai
                        </button>
                    </form>
                @else
                    <span class="text-xs text-emerald-200/80">Menunggu pasien masuk ke ruang tindakan</span>
                @endif
            </div>
        </div>

        <!-- Box 2: Pasien Antrean Berikutnya (Siap Panggil) -->
        <div class="bg-white p-6 sm:p-7 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col justify-between min-h-[260px]">
            <div>
                <div class="flex items-center justify-between gap-2 pb-4 border-b border-slate-100">
                    <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1 rounded-full text-xs font-bold uppercase">
                        <i class="fa-solid fa-user-clock"></i>
                        <span>ANTREAN BERIKUTNYA</span>
                    </span>
                    <span class="text-xs text-slate-400 font-semibold">Siap Dipanggil</span>
                </div>

                <div class="my-6">
                    <span class="text-[11px] text-slate-400 font-bold tracking-wider block uppercase">Nomor Antrean:</span>
                    <div class="text-5xl sm:text-6xl font-black text-slate-900 mt-1 tracking-tight">
                        {{ $antreanBerikutnya->no_antrean ?? '-' }}
                    </div>
                    <div class="text-xl font-bold text-slate-800 mt-2">
                        {{ $antreanBerikutnya->nama_anak ?? 'Belum ada antrean yang menunggu' }}
                    </div>
                    @if($antreanBerikutnya)
                        <div class="text-xs text-slate-500 mt-1">
                            {{ $antreanBerikutnya->paketSunat->nama_paket ?? '' }} • {{ $antreanBerikutnya->sesi_waktu }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3 min-h-[52px]">
                @if($antreanBerikutnya)
                    <span class="text-xs text-slate-500 font-mono truncate">{{ $antreanBerikutnya->no_whatsapp }}</span>
                    <div class="flex items-center gap-2 shrink-0">
                        <form action="{{ route('admin.antrean.panggil', $antreanBerikutnya->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold px-3.5 py-2 rounded-xl text-xs transition shadow-sm whitespace-nowrap" title="Kirim Notifikasi Panggilan WA">
                                <i class="fa-solid fa-bullhorn mr-1"></i> Panggil WA
                            </button>
                        </form>
                        <form action="{{ route('admin.antrean.mulai', $antreanBerikutnya->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2 rounded-xl text-xs transition shadow-md whitespace-nowrap">
                                <i class="fa-solid fa-door-open mr-1"></i> Masuk Ruang Bedah
                            </button>
                        </form>
                    </div>
                @else
                    <span class="text-xs text-slate-400">Semua antrean hari ini sudah selesai dipanggil</span>
                @endif
            </div>
        </div>

    </div>

</div>
@endsection
