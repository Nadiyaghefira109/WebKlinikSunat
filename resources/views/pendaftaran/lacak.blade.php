@extends('layouts.app')

@section('title', 'Lacak Status Pendaftaran - Rumah Sunat Elnara')

@section('content')
<div class="bg-gradient-to-b from-emerald-50/70 via-white to-slate-50 py-12 border-b border-slate-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900">Cek Status & E-Tiket Pendaftaran</h1>
        <p class="text-slate-600 text-sm sm:text-base mt-2 max-w-xl mx-auto">
            Masukkan Nomor Pendaftaran (ELN-...) atau Nomor WhatsApp yang Anda daftarkan untuk melihat status jadwal dan antrean.
        </p>

        <!-- Search Form -->
        <div class="max-w-xl mx-auto mt-8">
            <form action="{{ route('pendaftaran.lacak') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-2 bg-white p-2 rounded-2xl border-2 border-emerald-500 shadow-xl shadow-emerald-500/10">
                <div class="relative flex-1 w-full">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-emerald-500"></i>
                    </span>
                    <input type="text" name="q" value="{{ $keyword }}" placeholder="No. Pendaftaran / No. WhatsApp / Nama Pasien" class="w-full pl-11 pr-4 py-3 text-sm focus:outline-none bg-transparent" required>
                </div>
                <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold px-6 py-3 rounded-xl text-sm transition shadow-md">
                    Cari Data
                </button>
            </form>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($keyword)
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-800">
                Hasil Pencarian untuk: <span class="text-emerald-600 font-mono">"{{ $keyword }}"</span>
            </h2>
            <span class="text-xs text-slate-500">{{ $hasil->count() }} data ditemukan</span>
        </div>

        @if($hasil->count() > 0)
            <div class="space-y-4">
                @foreach($hasil as $item)
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-xs font-bold text-slate-400 bg-slate-100 px-2.5 py-0.5 rounded-lg">{{ $item->no_pendaftaran }}</span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-bold border {{ $item->status_badge['bg'] }}">
                                    <i class="fa-solid {{ $item->status_badge['icon'] }}"></i>
                                    <span>{{ $item->status_badge['label'] }}</span>
                                </span>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900">{{ $item->nama_anak }}</h3>
                            <div class="text-xs text-slate-500 flex flex-wrap items-center gap-x-4 gap-y-1">
                                <span><i class="fa-solid fa-user-shield text-slate-400 mr-1"></i> Wali: {{ $item->nama_orang_tua }}</span>
                                <span><i class="fa-solid fa-tags text-slate-400 mr-1"></i> {{ $item->paketSunat->nama_paket ?? '-' }}</span>
                                <span><i class="fa-regular fa-calendar text-slate-400 mr-1"></i> {{ $item->tanggal_tindakan->translatedFormat('d M Y') }} ({{ $item->sesi_waktu }})</span>
                            </div>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                            <div class="text-left sm:text-right">
                                <span class="text-[11px] text-slate-400 uppercase font-semibold block">No. Antrean:</span>
                                <span class="text-2xl font-black text-emerald-700">{{ $item->no_antrean ?? '-' }}</span>
                            </div>
                            <a href="{{ route('pendaftaran.tiket', $item->token) }}" class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                                <span>Lihat E-Tiket</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200">
                <div class="w-16 h-16 mx-auto rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid fa-file-circle-xmark"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-800">Data Pendaftaran Tidak Ditemukan</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto mt-1 leading-relaxed">
                    Pastikan nomor pendaftaran atau nomor WhatsApp yang Anda masukkan sesuai saat melakukan registrasi.
                </p>
                <div class="mt-6">
                    <a href="{{ route('pendaftaran.create') }}" class="inline-flex items-center gap-2 bg-emerald-600 text-white px-5 py-2.5 rounded-xl text-xs font-bold shadow-md hover:bg-emerald-700 transition">
                        Daftar Pasien Baru Sekarang
                    </a>
                </div>
            </div>
        @endif
    @else
        <!-- Bantuan Cara Lacak -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl mb-3">
                    <i class="fa-solid fa-hashtag"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-sm">Gunakan Nomor Registrasi</h3>
                <p class="text-xs text-slate-500 mt-1">Cari menggunakan format <strong>ELN-26-...</strong> yang tertera pada bukti pendaftaran Anda.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-teal-100 text-teal-600 flex items-center justify-center text-xl mb-3">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-sm">Gunakan No. WhatsApp</h3>
                <p class="text-xs text-slate-500 mt-1">Cari menggunakan nomor WhatsApp orang tua/wali yang aktif saat pendaftaran.</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-xl mb-3">
                    <i class="fa-solid fa-user"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-sm">Gunakan Nama Pasien</h3>
                <p class="text-xs text-slate-500 mt-1">Bisa juga mencari dengan mengetik nama lengkap calon pasien.</p>
            </div>
        </div>
    @endif
</div>
@endsection
