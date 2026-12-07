@extends('layouts.admin')

@section('title', 'Kelola Poster Pembuka Website')
@section('page-title', 'Poster Pembuka Website')

@section('content')
<div class="max-w-5xl space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg sm:text-xl font-black text-slate-900">Pengaturan Poster Saat Membuka Website</h2>
            <p class="text-xs text-slate-500 mt-0.5">Unggah atau edit poster promosi/informasi yang pertama kali tampil ketika pengunjung membuka beranda website.</p>
        </div>
        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $poster['aktif'] ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
            <span class="w-2 h-2 rounded-full {{ $poster['aktif'] ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400' }}"></span>
            {{ $poster['aktif'] ? 'Poster Sedang Ditampilkan' : 'Poster Disembunyikan' }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Kiri: Pratinjau Poster Saat Ini -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm space-y-4">
            <div class="bg-black/65 rounded-2xl p-5 flex items-center justify-center min-h-[300px]">
                <div class="w-full max-w-[260px] bg-white rounded-xl border-[5px] border-slate-900 shadow-2xl overflow-hidden">
                    <div class="bg-white flex items-center justify-center">
                        @if($poster['image_url'])
                            <img id="poster-preview-img" src="{{ $poster['image_url'] }}" alt="Pratinjau Poster Website"
                                 class="w-full max-h-[320px] object-contain mx-auto block">
                        @else
                            <img id="poster-preview-img" src="" alt="Pratinjau Poster Website" class="hidden w-full max-h-[320px] object-contain mx-auto block">
                            <div id="poster-preview-empty" class="text-center text-slate-400 text-xs py-12 px-4">
                                <i class="fa-regular fa-image text-3xl block mb-2"></i>
                                Belum ada gambar poster.
                            </div>
                        @endif
                    </div>
                    <div class="bg-white px-2.5 py-1.5 flex items-center justify-end border-t border-slate-100">
                        <span class="w-5 h-5 rounded-full bg-slate-100 border border-slate-300 text-slate-600 flex items-center justify-center text-[10px]">
                            <i class="fa-solid fa-xmark"></i>
                        </span>
                    </div>
                </div>
            </div>

            <p class="text-[11px] text-slate-500 leading-relaxed">
                Pengunjung dapat melihat poster ini begitu membuka halaman utama website dan menutupnya dengan tombol silang (×) untuk melanjutkan ke beranda.
            </p>
        </div>

        <!-- Kanan: Form Edit / Upload Poster -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
            <form action="{{ route('admin.poster.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Toggle Aktif/Nonaktif -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-4">
                    <div>
                        <label for="poster_aktif" class="text-xs font-extrabold text-slate-900 block cursor-pointer">Tampilkan Poster Saat Membuka Website</label>
                        <span class="text-[11px] text-slate-500">Aktifkan agar popup poster muncul di beranda website.</span>
                    </div>
                    <input type="checkbox" name="poster_aktif" id="poster_aktif" value="1"
                           {{ old('poster_aktif', $poster['is_enabled']) ? 'checked' : '' }}
                           class="w-5 h-5 rounded text-emerald-600 focus:ring-emerald-500 cursor-pointer shrink-0">
                </div>

                <!-- Upload / Ganti Gambar Poster -->
                <div>
                    <label for="poster-image-input" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Upload / Ganti Gambar Poster
                    </label>
                    <input type="file" name="poster_image" id="poster-image-input" accept="image/jpeg,image/png,image/webp"
                           class="block w-full bg-slate-50 border border-slate-300 rounded-xl p-2 text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 cursor-pointer @error('poster_image') border-rose-500 @enderror">
                    <span class="text-[11px] text-slate-400 mt-1 block">Format JPG, JPEG, PNG, atau WEBP maksimal 4 MB. Kosongkan jika tidak ingin mengganti gambar saat ini.</span>
                    @error('poster_image')
                        <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Tombol CTA Opsional -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Teks Tombol (Opsional)
                        </label>
                        <input type="text" name="poster_tombol_teks" value="{{ old('poster_tombol_teks', $poster['tombol_teks']) }}"
                               placeholder="Kosongkan agar hanya tampil gambar poster"
                               class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-xs sm:text-sm font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Tujuan Link Tombol (Opsional)
                        </label>
                        <input type="text" name="poster_tombol_url" value="{{ old('poster_tombol_url', $poster['tombol_url']) }}"
                               placeholder="{{ route('pendaftaran.create') }}"
                               class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-xs sm:text-sm font-mono text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                @if($poster['is_custom'])
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-rose-600 cursor-pointer bg-rose-50 hover:bg-rose-100 px-3.5 py-2 rounded-xl border border-rose-200 transition">
                        <input type="checkbox" name="reset_default" value="1" class="rounded text-rose-600 focus:ring-rose-500">
                        <span>Kembalikan ke Poster Bawaan Klinik</span>
                    </label>
                @endif

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('home') }}" target="_blank" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition">
                        <i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> Lihat Beranda
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-2.5 rounded-xl text-xs sm:text-sm shadow-md shadow-emerald-600/20 transition">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Poster</span>
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>

<script>
    (function () {
        const input = document.getElementById('poster-image-input');
        const preview = document.getElementById('poster-preview-img');
        const empty = document.getElementById('poster-preview-empty');
        if (!input) return;

        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                if (preview) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                if (empty) {
                    empty.classList.add('hidden');
                }
            };
            reader.readAsDataURL(file);
        });
    })();
</script>
@endsection
