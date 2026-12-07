@extends('layouts.admin')

@section('title', 'Edit Data Dokter - ' . $dokter->nama_lengkap)
@section('page-title', 'Edit Data Tenaga Medis')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-4">
        <a href="{{ route('admin.dokter.index') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-600">
            &larr; Kembali ke Daftar Dokter
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.dokter.update', $dokter->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Foto Profil Dokter -->
            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    @if($dokter->custom_foto_url)
                        <img id="dokter-foto-preview" src="{{ $dokter->custom_foto_url }}" alt="{{ $dokter->nama_lengkap }}" class="w-16 h-16 rounded-2xl object-cover object-top border-2 border-emerald-200 shadow-sm shrink-0">
                        <div id="dokter-foto-placeholder" class="hidden w-16 h-16 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center text-2xl shrink-0">
                            <i class="fa-solid fa-user-doctor"></i>
                        </div>
                    @else
                        <img id="dokter-foto-preview" src="" alt="{{ $dokter->nama_lengkap }}" class="hidden w-16 h-16 rounded-2xl object-cover object-top border-2 border-emerald-200 shadow-sm shrink-0">
                        <div id="dokter-foto-placeholder" class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center text-2xl shrink-0">
                            <i class="fa-solid fa-user-doctor"></i>
                        </div>
                    @endif
                    <div class="min-w-0">
                        <label class="block text-xs font-bold text-slate-800">Foto Profil Dokter / Tenaga Medis</label>
                        <p class="text-[11px] text-slate-500">Unggah atau ubah foto (JPG, PNG, WEBP maks. 2 MB).</p>
                        <input type="file" name="foto" id="dokter-foto-input" accept="image/jpeg,image/png,image/webp"
                               class="mt-2 block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 cursor-pointer">
                        @error('foto')
                            <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                @if($dokter->custom_foto_url)
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-rose-600 cursor-pointer shrink-0 bg-rose-50 hover:bg-rose-100 px-3 py-2 rounded-xl border border-rose-200 transition">
                        <input type="checkbox" name="hapus_foto" value="1" class="rounded text-rose-600 focus:ring-rose-500">
                        <span>Hapus Foto</span>
                    </label>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Dokter <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama', $dokter->nama) }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Gelar Akademik</label>
                    <input type="text" name="gelar" value="{{ old('gelar', $dokter->gelar) }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Profesi / Spesialisasi <span class="text-rose-500">*</span></label>
                    <input type="text" name="spesialisasi" value="{{ old('spesialisasi', $dokter->spesialisasi) }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor SIP (Surat Izin Praktik)</label>
                    <input type="text" name="sip" value="{{ old('sip', $dokter->sip) }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">No. Handphone / WA</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $dokter->no_hp) }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Hari Praktik <span class="text-rose-500">*</span></label>
                    <input type="text" name="hari_praktik" value="{{ old('hari_praktik', $dokter->hari_praktik) }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jam Praktik <span class="text-rose-500">*</span></label>
                    <input type="text" name="jam_praktik" value="{{ old('jam_praktik', $dokter->jam_praktik) }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500" required>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Biografi Singkat & Pengalaman</label>
                <textarea name="biografi" rows="3" class="w-full bg-slate-50 border border-slate-300 rounded-xl p-3 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500">{{ old('biografi', $dokter->biografi) }}</textarea>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $dokter->is_active) ? 'checked' : '' }} class="rounded text-emerald-600 focus:ring-emerald-500">
                <label for="is_active" class="text-xs font-bold text-slate-700 cursor-pointer">Status Aktif Bertugas di Klinik</label>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.dokter.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-md transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<script>
    (function () {
        const input = document.getElementById('dokter-foto-input');
        const preview = document.getElementById('dokter-foto-preview');
        const placeholder = document.getElementById('dokter-foto-placeholder');
        if (!input) return;
        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                if (preview) { preview.src = e.target.result; preview.classList.remove('hidden'); }
                if (placeholder) { placeholder.classList.add('hidden'); }
            };
            reader.readAsDataURL(file);
        });
    })();
</script>
@endsection
