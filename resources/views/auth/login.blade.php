@extends('layouts.app')

@section('title', 'Login Petugas Klinik - Rumah Sunat Elnara')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-slate-50/60">
    <div class="max-w-md w-full space-y-6 bg-white p-8 sm:p-10 rounded-3xl border border-slate-200 shadow-xl">
        
        <div class="text-center">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 flex items-center justify-center text-white text-2xl mx-auto shadow-md shadow-emerald-500/20">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h1 class="mt-4 text-2xl font-black text-slate-900 tracking-tight">Portal Masuk Petugas</h1>
            <p class="text-xs text-slate-500 mt-1">Akses khusus Staf Administrasi dan Tenaga Medis Klinik</p>
        </div>

        @if($errors->any())
            <div class="bg-rose-50 border-l-4 border-rose-500 p-3.5 rounded-r-xl">
                <p class="text-xs font-semibold text-rose-700 leading-relaxed">{{ $errors->first() }}</p>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email Terdaftar <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <i class="fa-solid fa-envelope text-xs"></i>
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@elnara.com" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required autofocus autocomplete="username">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi (Password) <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <i class="fa-solid fa-key text-xs"></i>
                    </span>
                    <input type="password" name="password" id="input-password" placeholder="Masukkan kata sandi akun" class="w-full pl-10 pr-10 py-3 bg-slate-50 border border-slate-300 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required autocomplete="current-password">
                    <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" title="Lihat/Sembunyikan Kata Sandi">
                        <i class="fa-solid fa-eye text-xs" id="toggle-eye-icon"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                    <input type="checkbox" name="remember" class="rounded text-emerald-600 focus:ring-emerald-500">
                    <span>Ingat sesi masuk</span>
                </label>
                <a href="https://wa.me/6285783323019?text=Halo%20Admin,%20saya%20petugas%20klinik%20lupa%20kata%20sandi" target="_blank" class="text-emerald-700 hover:underline font-semibold">
                    Bantuan Akun?
                </a>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold py-3.5 rounded-xl shadow-lg shadow-emerald-600/25 transition transform hover:-translate-y-0.5 text-xs sm:text-sm">
                Masuk ke Sistem Pelayanan
            </button>
        </form>

        <div class="pt-4 border-t border-slate-100 flex items-center justify-center gap-2 text-[11px] text-slate-400">
            <i class="fa-solid fa-shield-halved text-emerald-500"></i>
            <span>Sistem diamankan dengan enkripsi SSL & proteksi pembatasan akses.</span>
        </div>

    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const input = document.getElementById('input-password');
        const icon = document.getElementById('toggle-eye-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection
