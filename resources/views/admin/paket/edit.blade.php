@extends('layouts.admin')

@section('title', 'Edit Paket - ' . $paket->nama_paket)
@section('page-title', 'Edit Paket Sunat')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-4">
        <a href="{{ route('admin.paket.index') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-600">
            &larr; Kembali ke Daftar Paket
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.paket.update', $paket->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Paket <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_paket" value="{{ old('nama_paket', $paket->nama_paket) }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500" required>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Metode Khitan <span class="text-rose-500">*</span></label>
                    <input type="text" name="metode" value="{{ old('metode', $paket->metode) }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Usia Target <span class="text-rose-500">*</span></label>
                    <input type="text" name="kategori_usia" value="{{ old('kategori_usia', $paket->kategori_usia) }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500" required>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tarif Biaya (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="harga" value="{{ old('harga', $paket->harga) }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Estimasi Durasi Tindakan <span class="text-rose-500">*</span></label>
                    <input type="text" name="estimasi_durasi" value="{{ old('estimasi_durasi', $paket->estimasi_durasi) }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500" required>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Badge Promosi (Opsional)</label>
                    <input type="text" name="badge" value="{{ old('badge', $paket->badge) }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keunggulan Singkat</label>
                    <input type="text" name="keunggulan" value="{{ old('keunggulan', $paket->keunggulan) }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Lengkap Paket <span class="text-rose-500">*</span></label>
                <textarea name="deskripsi" rows="3" class="w-full bg-slate-50 border border-slate-300 rounded-xl p-3 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500" required>{{ old('deskripsi', $paket->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Rincian Fasilitas (Satu baris per item) <span class="text-rose-500">*</span></label>
                <textarea name="fasilitas" rows="5" class="w-full bg-slate-50 border border-slate-300 rounded-xl p-3 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500 font-mono" required>{{ old('fasilitas', $paket->fasilitas) }}</textarea>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $paket->is_active) ? 'checked' : '' }} class="rounded text-emerald-600 focus:ring-emerald-500">
                <label for="is_active" class="text-xs font-bold text-slate-700 cursor-pointer">Aktifkan dan tampilkan paket di halaman publik</label>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.paket.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-md transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
