@extends('layouts.app')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-16">
    <div class="max-w-md w-full bg-white p-8 sm:p-10 rounded-3xl border border-slate-200 shadow-xl text-center">
        <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-500 flex items-center justify-center text-3xl mx-auto mb-4">
            <i class="fa-solid fa-compass"></i>
        </div>
        <h1 class="text-2xl font-black text-slate-900">Halaman Tidak Ditemukan</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
            Halaman atau tautan yang Anda cari tidak tersedia atau telah dipindahkan.
        </p>
        <div class="mt-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition shadow-md">
                <i class="fa-solid fa-house"></i>
                <span>Kembali ke Beranda Utama</span>
            </a>
        </div>
    </div>
</div>
@endsection
