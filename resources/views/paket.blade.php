@extends('layouts.app')

@section('title', 'Paket Layanan & Tarif Biaya - Rumah Sunat Elnara')

@section('content')
<div class="bg-gradient-to-b from-emerald-50/60 to-white py-12 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900">Pilihan Paket Khitan Modern</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($pakets as $paket)
            <div class="bg-white rounded-3xl p-8 border {{ $paket->badge ? 'border-2 border-emerald-500 shadow-xl' : 'border-slate-200 shadow-sm' }} flex flex-col justify-between hover:shadow-xl transition relative">
                @if($paket->badge)
                    <div class="absolute -top-3.5 left-8 bg-gradient-to-r from-emerald-600 to-teal-600 text-white text-xs font-extrabold px-4 py-1 rounded-full shadow-md">
                        {{ $paket->badge }}
                    </div>
                @endif

                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider bg-emerald-50 px-2.5 py-1 rounded-lg">{{ $paket->kategori_usia }}</span>
                    </div>

                    <h3 class="text-2xl font-bold text-slate-900 mt-3">{{ $paket->nama_paket }}</h3>
                    <p class="text-xs font-semibold text-slate-500 mt-1">{{ $paket->metode }}</p>

                    <div class="my-6 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-xs text-slate-400 block font-medium">Estimasi Tarif:</span>
                        <div class="text-3xl font-black text-slate-900 mt-0.5">
                            {{ $paket->formatted_harga }}
                        </div>
                        <span class="text-[11px] text-emerald-600 font-medium block mt-1">
                            <i class="fa-solid fa-check"></i> Sudah termasuk seluruh obat & kontrol
                        </span>
                    </div>

                    <p class="text-slate-600 text-sm leading-relaxed mb-6">
                        {{ $paket->deskripsi }}
                    </p>

                    <div class="space-y-3 mb-8">
                        <span class="text-xs font-bold text-slate-900 uppercase tracking-wider block">Fasilitas Termasuk:</span>
                        @foreach($paket->fasilitas_array as $fasil)
                            <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-700">
                                <div class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                    <i class="fa-solid fa-check text-[10px]"></i>
                                </div>
                                <span>{{ $fasil }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Program Sosial -->
    <div class="mt-10 bg-gradient-to-r from-sky-50 via-white to-amber-50/70 rounded-3xl p-6 sm:p-8 border border-sky-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
        <div>
            <span class="inline-block text-xs font-black uppercase tracking-widest text-sky-700 bg-sky-100 px-3 py-1 rounded-full mb-2">Program Sosial</span>
            <h3 class="text-xl sm:text-2xl font-black text-slate-900">Khusus Yatim Piatu & Tidak Mampu — <span class="text-emerald-600">GRATIS</span></h3>
            <p class="text-sm text-slate-600 mt-1">(Dengan Syarat & Verifikasi oleh Pihak Klinik)</p>
        </div>
        <a href="{{ route('pendaftaran.create', isset($paketSosial) && $paketSosial ? ['paket_id' => $paketSosial->id] : []) }}" class="inline-flex items-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-bold text-sm px-6 py-3 rounded-xl shadow-sm shrink-0 transition">
            <i class="fa-solid fa-hand-holding-heart"></i>
            <span>Daftar / Konfirmasi</span>
        </a>
    </div>
</div>
@endsection
