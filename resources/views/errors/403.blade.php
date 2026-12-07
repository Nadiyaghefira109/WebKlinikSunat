@extends('layouts.app')

@section('title', '403 - Akses Dibatasi')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-16">
    <div class="max-w-md w-full bg-white p-8 sm:p-10 rounded-3xl border border-slate-200 shadow-xl text-center">
        <div class="w-16 h-16 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-3xl mx-auto mb-4">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <h1 class="text-2xl font-black text-slate-900">Area Khusus Otoritas Klinik</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
            Halaman ini hanya dapat diakses oleh pengguna dengan hak akses resmi (Staf Administrasi atau Tenaga Medis).
        </p>
        <div class="mt-6 flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('home') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition">
                Kembali ke Beranda
            </a>
            <a href="{{ route('login') }}" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition shadow-md">
                Login Sebagai Staf
            </a>
        </div>
    </div>
</div>
@endsection
