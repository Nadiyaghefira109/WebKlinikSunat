@extends('layouts.admin')

@section('title', 'Profil Pengguna & Keamanan Akun')
@section('page-title', 'Profil & Keamanan Akun')

@section('content')
<div class="space-y-8 max-w-6xl">

    <!-- Header Breadcrumb & Status -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-black text-slate-900">Pengaturan Profil & Keamanan Akun</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Kelola identitas, alamat email masuk, dan perbarui kata sandi akun Anda secara aman.</p>
        </div>
        <div>
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Sesi Terautentikasi Aktif
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Kolom Kiri: Kartu Ringkasan Akun -->
        <div class="space-y-6">
            <!-- Kartu Identitas Pengguna -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-sm text-center">
                <div class="relative w-24 h-24 mx-auto">
                    @if($user->avatar_url)
                        <img id="profile-card-avatar-img" src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                             class="w-24 h-24 rounded-full object-cover object-top shadow-lg shadow-emerald-600/20 ring-4 ring-emerald-50">
                        <div id="profile-card-avatar-initial" class="hidden w-24 h-24 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-500 text-white font-black text-3xl flex items-center justify-center shadow-lg shadow-emerald-600/30 ring-4 ring-emerald-50">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @else
                        <img id="profile-card-avatar-img" src="" alt="{{ $user->name }}"
                             class="hidden w-24 h-24 rounded-full object-cover object-top shadow-lg shadow-emerald-600/20 ring-4 ring-emerald-50">
                        <div id="profile-card-avatar-initial" class="w-24 h-24 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-500 text-white font-black text-3xl flex items-center justify-center shadow-lg shadow-emerald-600/30 ring-4 ring-emerald-50">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <label for="avatar-input" class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white flex items-center justify-center shadow-md ring-2 ring-white cursor-pointer transition" title="Pilih / Ganti Foto Profil">
                        <i class="fa-solid fa-camera text-xs"></i>
                    </label>
                </div>

                <h3 class="text-lg font-black text-slate-900 mt-4">{{ $user->name }}</h3>

                <div class="mt-6 pt-6 border-t border-slate-100 text-left space-y-3.5 text-xs">
                    <div>
                        <span class="text-slate-400 font-bold uppercase tracking-wider block text-[10px]">Alamat Email Masuk:</span>
                        <div class="font-bold text-slate-800 flex items-center gap-2 mt-0.5">
                            <i class="fa-solid fa-envelope text-emerald-600"></i>
                            <span class="font-mono text-sm">{{ $user->email }}</span>
                        </div>
                    </div>

                    <div>
                        <span class="text-slate-400 font-bold uppercase tracking-wider block text-[10px]">Nomor Telepon / WhatsApp:</span>
                        <div class="font-semibold text-slate-800 flex items-center gap-2 mt-0.5">
                            <i class="fa-brands fa-whatsapp text-emerald-600"></i>
                            <span>{{ $user->phone ?? 'Belum ditambahkan' }}</span>
                        </div>
                    </div>

                    @if($user->isDokter() && $user->dokterProfile)
                        <div>
                            <span class="text-slate-400 font-bold uppercase tracking-wider block text-[10px]">Nomor SIP Dokter:</span>
                            <div class="font-mono font-semibold text-slate-700 mt-0.5">
                                {{ $user->dokterProfile->sip ?? '-' }}
                            </div>
                        </div>
                    @endif

                    <div>
                        <span class="text-slate-400 font-bold uppercase tracking-wider block text-[10px]">Akun Dibuat Pada:</span>
                        <div class="text-slate-600 mt-0.5">
                            {{ $user->created_at ? $user->created_at->translatedFormat('d F Y, H:i') : '-' }} WIB
                        </div>
                    </div>
                </div>
            </div>

            <!-- Petunjuk Keamanan Akun -->
            <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl p-6 text-white shadow-md space-y-3">
                <div class="flex items-center gap-2 text-emerald-400 font-bold text-xs uppercase tracking-wider">
                    <i class="fa-solid fa-lock"></i>
                    <span>Ketentuan Keamanan Sandi</span>
                </div>
                <ul class="text-xs text-slate-300 space-y-2 leading-relaxed">
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-400 mt-0.5 shrink-0 text-[11px]"></i>
                        <span>Panjang minimal kata sandi adalah <strong>8 karakter</strong>.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-400 mt-0.5 shrink-0 text-[11px]"></i>
                        <span>Gunakan kombinasi huruf besar, kecil, angka, dan simbol.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-400 mt-0.5 shrink-0 text-[11px]"></i>
                        <span>Kata sandi baru harus berbeda dari kata sandi lama Anda.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-400 mt-0.5 shrink-0 text-[11px]"></i>
                        <span>Jangan pernah membagikan kata sandi masuk kepada pihak lain.</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Kolom Kanan: Form Data Profil & Form Ubah Sandi -->
        <div class="lg:col-span-2 space-y-8">

            <!-- Formulir 1: Perbarui Data Diri & Email Masuk -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
                <div class="flex items-center justify-between pb-5 border-b border-slate-100 mb-6">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-user-pen text-emerald-600"></i>
                            <span>Informasi Profil & Email</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Perbarui nama pengguna dan alamat email yang digunakan untuk login.</p>
                    </div>
                </div>

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <!-- Upload / Edit Foto Profil -->
                    <div class="bg-slate-50 border border-slate-200/90 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="shrink-0">
                                @if($user->avatar_url)
                                    <img id="avatar-preview-img" src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                                         class="w-16 h-16 rounded-2xl object-cover object-top border-2 border-emerald-200 shadow-sm">
                                    <div id="avatar-preview-initial" class="hidden w-16 h-16 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white font-black text-xl flex items-center justify-center shadow-sm">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @else
                                    <img id="avatar-preview-img" src="" alt="{{ $user->name }}"
                                         class="hidden w-16 h-16 rounded-2xl object-cover object-top border-2 border-emerald-200 shadow-sm">
                                    <div id="avatar-preview-initial" class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white font-black text-xl flex items-center justify-center shadow-sm">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <label for="avatar-input" class="block text-xs font-bold text-slate-800 uppercase tracking-wider">Foto Profil Akun</label>
                                <p class="text-[11px] text-slate-500 mt-0.5">(maks. 2mb)</p>
                                <input type="file" name="avatar" id="avatar-input" accept="image/jpeg,image/png,image/webp"
                                       class="mt-2 block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 cursor-pointer">
                                @error('avatar')
                                    <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        @if($user->avatar_url)
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-rose-600 cursor-pointer shrink-0 bg-rose-50 hover:bg-rose-100 px-3 py-2 rounded-xl border border-rose-200 transition">
                                <input type="checkbox" name="hapus_avatar" value="1" class="rounded text-rose-600 focus:ring-rose-500">
                                <span>Hapus Foto</span>
                            </label>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-3 text-sm font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition @error('name') border-rose-500 @enderror">
                            @error('name')
                                <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Alamat Email Masuk (Login) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                       class="w-full bg-slate-50 border border-slate-300 rounded-xl pl-10 pr-4 py-3 text-sm font-mono font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition @error('email') border-rose-500 @enderror">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                            </div>
                            <span class="text-[11px] text-slate-400 mt-1 block">Email ini digunakan untuk autentikasi saat masuk ke portal.</span>
                            @error('email')
                                <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Nomor Telepon / WhatsApp
                            </label>
                            <div class="relative">
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890"
                                       class="w-full bg-slate-50 border border-slate-300 rounded-xl pl-10 pr-4 py-3 text-sm font-mono font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition @error('phone') border-rose-500 @enderror">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-brands fa-whatsapp text-sm"></i>
                                </div>
                            </div>
                            @error('phone')
                                <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3 rounded-xl text-xs sm:text-sm shadow-md shadow-emerald-600/20 transition transform hover:-translate-y-0.5">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Simpan Perubahan Profil</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Formulir 2: Ubah Kata Sandi (Password Security) -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
                <div class="flex items-center justify-between pb-5 border-b border-slate-100 mb-6">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-key text-teal-600"></i>
                            <span>Ubah Kata Sandi Akun</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Ganti kata sandi secara berkala dengan perlindungan enkripsi bcrypt standar industri.</p>
                    </div>
                </div>

                <form action="{{ route('profile.password') }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <!-- Input 1: Kata Sandi Saat Ini -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Kata Sandi Saat Ini <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="current_password" id="current_password" required
                                   placeholder="Masukkan kata sandi lama Anda"
                                   class="w-full bg-slate-50 border border-slate-300 rounded-xl pl-10 pr-12 py-3 text-sm font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:bg-white transition @error('current_password') border-rose-500 @enderror">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-lock text-sm"></i>
                            </div>
                            <button type="button" onclick="togglePasswordVisibility('current_password', 'eye-curr')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" title="Lihat/Sembunyikan Sandi">
                                <i id="eye-curr" class="fa-solid fa-eye text-sm"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-1">
                        <!-- Input 2: Kata Sandi Baru -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Kata Sandi Baru <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" name="password" id="password" required minlength="8"
                                       placeholder="Minimal 8 karakter"
                                       class="w-full bg-slate-50 border border-slate-300 rounded-xl pl-10 pr-12 py-3 text-sm font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:bg-white transition @error('password') border-rose-500 @enderror">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-shield-halved text-sm"></i>
                                </div>
                                <button type="button" onclick="togglePasswordVisibility('password', 'eye-new')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" title="Lihat/Sembunyikan Sandi">
                                    <i id="eye-new" class="fa-solid fa-eye text-sm"></i>
                                </button>
                            </div>
                            <span class="text-[11px] text-slate-400 mt-1 block">Minimal 8 karakter & berbeda dari sandi saat ini.</span>
                            @error('password')
                                <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Input 3: Konfirmasi Kata Sandi Baru -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8"
                                       placeholder="Ulangi kata sandi baru"
                                       class="w-full bg-slate-50 border border-slate-300 rounded-xl pl-10 pr-12 py-3 text-sm font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:bg-white transition">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-check-double text-sm"></i>
                                </div>
                                <button type="button" onclick="togglePasswordVisibility('password_confirmation', 'eye-conf')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" title="Lihat/Sembunyikan Sandi">
                                    <i id="eye-conf" class="fa-solid fa-eye text-sm"></i>
                                </button>
                            </div>
                            <span class="text-[11px] text-slate-400 mt-1 block">Ketik ulang persis kata sandi baru Anda.</span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs text-slate-400 italic">
                            <i class="fa-solid fa-shield-virus text-emerald-600 mr-1"></i> Dilindungi Rate Limiter & Enkripsi Bcrypt
                        </span>
                        <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-700 to-emerald-700 hover:from-teal-800 hover:to-emerald-800 text-white font-bold px-6 py-3 rounded-xl text-xs sm:text-sm shadow-md shadow-teal-700/20 transition transform hover:-translate-y-0.5">
                            <i class="fa-solid fa-lock"></i>
                            <span>Perbarui Kata Sandi</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>

</div>

<script>
    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (!input || !icon) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
            icon.classList.add('text-emerald-600');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.remove('text-emerald-600');
            icon.classList.add('fa-eye');
        }
    }

    (function () {
        const input = document.getElementById('avatar-input');
        const previewImg = document.getElementById('avatar-preview-img');
        const previewInitial = document.getElementById('avatar-preview-initial');
        const cardImg = document.getElementById('profile-card-avatar-img');
        const cardInitial = document.getElementById('profile-card-avatar-initial');

        if (!input) return;

        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                [previewImg, cardImg].forEach(function (img) {
                    if (!img) return;
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                });
                [previewInitial, cardInitial].forEach(function (init) {
                    if (!init) return;
                    init.classList.add('hidden');
                });
            };
            reader.readAsDataURL(file);
        });
    })();
</script>
@endsection
