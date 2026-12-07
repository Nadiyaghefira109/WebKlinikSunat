@extends('layouts.app')

@section('title', 'Beranda - Rumah Sunat Elnara (Klinik El Medika)')

@section('content')

@if(!empty($poster['aktif']) && !empty($poster['image_url']))
<!-- Modal Poster Pembuka Website (Dikelola oleh Admin) -->
<div id="welcome-poster-modal"
     role="dialog"
     aria-modal="true"
     aria-label="Poster Informasi Rumah Sunat Elnara"
     class="hidden fixed inset-0 z-50 bg-black/65 backdrop-blur-[1px] flex items-center justify-center p-4">
    <div id="welcome-poster-card" class="relative w-full max-w-[400px] sm:max-w-[440px] bg-white rounded-xl border-[6px] border-slate-900 shadow-2xl overflow-hidden">
        <div class="bg-white flex items-center justify-center">
            @if(!empty($poster['tombol_url']))
                <a href="{{ $poster['tombol_url'] }}" id="welcome-poster-cta" class="block w-full">
                    <img src="{{ $poster['image_url'] }}"
                         alt="{{ $poster['judul'] ?: 'Poster Informasi Rumah Sunat Elnara' }}"
                         class="w-full max-h-[80vh] object-contain mx-auto block">
                </a>
            @else
                <img src="{{ $poster['image_url'] }}"
                     alt="{{ $poster['judul'] ?: 'Poster Informasi Rumah Sunat Elnara' }}"
                     class="w-full max-h-[80vh] object-contain mx-auto block">
            @endif
        </div>

        <div class="bg-white px-3 py-1.5 flex items-center justify-between gap-2 border-t border-slate-100">
            <div class="min-w-0 flex items-center gap-2">
                @if(!empty($poster['judul']))
                    <span class="text-[11px] font-bold text-slate-700 truncate">{{ $poster['judul'] }}</span>
                @endif
                @if(!empty($poster['tombol_teks']) && !empty($poster['tombol_url']))
                    <a href="{{ $poster['tombol_url'] }}" id="welcome-poster-cta-text"
                       class="text-[11px] font-extrabold text-emerald-700 hover:underline shrink-0">
                        {{ $poster['tombol_teks'] }} →
                    </a>
                @endif
            </div>
            <button type="button"
                    id="welcome-poster-close-x"
                    aria-label="Tutup Poster"
                    class="w-6 h-6 rounded-full bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-700 flex items-center justify-center text-xs font-bold transition cursor-pointer shrink-0 ml-auto">
                <i class="fa-solid fa-xmark text-[11px]"></i>
            </button>
        </div>
    </div>
</div>
@endif

<!-- Banner Pengingat E-Tiket Terakhir (Muncul jika user kembali dari halaman tiket tanpa konfirmasi/unduh) -->
<div id="banner-last-tiket" class="hidden bg-slate-50/90 pt-4 px-4 sm:px-6 lg:px-8 relative z-30">
    <div class="max-w-5xl mx-auto">
        <div class="bg-white border border-emerald-200/90 rounded-2xl shadow-lg shadow-emerald-900/5 p-3.5 sm:px-5 sm:py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 relative overflow-hidden">
            <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b from-emerald-500 to-teal-600"></div>
            <div class="flex items-center gap-3.5 pl-2">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                    <i class="fa-solid fa-ticket text-base"></i>
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-200">
                            E-Tiket Tersimpan
                        </span>
                        <span class="font-bold text-slate-900 text-xs sm:text-sm">Pendaftaran Anda Belum Dikonfirmasi</span>
                    </div>
                    <p id="banner-tiket-info" class="text-xs text-slate-600 mt-0.5 truncate sm:whitespace-normal">
                        Lanjutkan konfirmasi WhatsApp atau unduh bukti pesanan agar antrean Anda tercatat.
                    </p>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 shrink-0 pl-2 sm:pl-0">
                <a id="banner-tiket-link" href="#" class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-md shadow-emerald-600/20 transition transform hover:-translate-y-0.5">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span>Buka Kembali E-Tiket</span>
                </a>
                <button type="button" id="banner-tiket-close" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 flex items-center justify-center transition" title="Tutup pengingat">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- 1. HERO SECTION: ELEGAN, MODERN DENGAN BACKGROUND & BENTUK TERBARU        -->
<!-- ========================================================================= -->
<section class="relative overflow-hidden bg-gradient-to-b from-slate-50 via-white to-slate-50 pt-8 pb-14 lg:pt-12 lg:pb-20 border-b border-slate-100">
    <!-- Gambar Latar Belakang Gedung/Tempat Rumah Sunat (Transparan Tipis & Lembut) -->
    <div class="absolute inset-0 z-0 pointer-events-none select-none overflow-hidden">
        <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=2000&q=80"
            alt="Rumah Sunat Elnara Klinik El Medika"
            class="w-full h-full object-cover object-center opacity-[0.16] filter contrast-110">
        <div class="absolute inset-0 bg-gradient-to-r from-white/95 via-white/80 to-white/95"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white/60 via-transparent to-white/90"></div>
    </div>

    <!-- Bentuk Lekukan Ombak Halus di Dasar Hero (Wave Shape Divider) -->
    <div class="absolute bottom-0 left-0 right-0 overflow-hidden leading-none z-10 pointer-events-none">
        <svg class="relative block w-full h-7 sm:h-11 text-slate-50 fill-current" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M0,0 C200,80 450,-30 700,50 C950,130 1100,20 1200,45 L1200,120 L0,120 Z"></path>
        </svg>
    </div>

    <!-- Lintasan Orbit Halus Melengkung Tipis -->
    <div class="absolute top-2 left-8 right-8 pointer-events-none select-none z-0 opacity-20 hidden md:block">
        <svg class="w-full h-14" viewBox="0 0 1000 50" fill="none" preserveAspectRatio="none">
            <path d="M0,38 Q250,8 500,26 T1000,14" stroke="#38bdf8" stroke-width="1.5" stroke-dasharray="4 8"/>
        </svg>
    </div>

    <!-- Taburan Bintang Kecil & Sparkle di Sepanjang Atas Hero -->
    <div class="absolute inset-x-0 top-1 h-16 pointer-events-none select-none z-10 overflow-hidden">
        <span class="absolute top-2 left-10 sm:left-20 text-amber-400 text-xs animate-pulse">✦</span>
        <span class="absolute top-9 left-28 text-sky-400 text-[10px]">★</span>
        <span class="absolute top-3 left-[34%] text-yellow-400 text-xs animate-pulse">✦</span>
        <span class="absolute top-7 left-[42%] text-sky-300 text-[8px]">•</span>
        <span class="absolute top-2 right-[42%] text-amber-400 text-xs animate-pulse">✦</span>
        <span class="absolute top-9 right-[30%] text-sky-400 text-[10px]">★</span>
        <span class="absolute top-2 right-20 text-yellow-300 text-xs animate-pulse">✦</span>
        <span class="absolute top-10 right-10 text-amber-300 text-[9px]">✦</span>
    </div>

    <!-- Ornamen: Roket Mini Ceria Meluncur (Sesuai Logo Astronot) -->
    <div class="absolute top-4 left-6 sm:left-14 lg:left-20 pointer-events-none select-none z-10 opacity-80"
        style="animation: floatPlanetRev 6s ease-in-out infinite;">
        <svg class="w-8 h-8 sm:w-10 sm:h-10 drop-shadow-sm" viewBox="0 0 48 48" fill="none">
            <!-- Asap / Semburan Api Roket -->
            <path d="M12 36C10 40 14 44 18 42C16 38 18 36 12 36Z" fill="#f97316"/>
            <path d="M14 37C13 39 15 41 17 40C16 38 17 37 14 37Z" fill="#facc15"/>
            <!-- Sayap Roket Kiri & Kanan -->
            <path d="M14 26L8 32C7 33 8 35 10 35L17 33L14 26Z" fill="#0284c7"/>
            <path d="M26 14L32 8C33 7 35 8 35 10L33 17L26 14Z" fill="#0284c7"/>
            <!-- Badan Roket Putih -->
            <path d="M38 10C30 12 18 24 16 32L32 16C34 14 36 12 38 10Z" fill="white" stroke="#0284c7" stroke-width="2"/>
            <!-- Moncong Roket Biru Muda -->
            <path d="M38 10C35 10 33 11 31 13L35 17C37 15 38 13 38 10Z" fill="#38bdf8"/>
            <!-- Kaca Jendela Bulat Roket -->
            <circle cx="26" cy="22" r="3.5" fill="#38bdf8" stroke="#0369a1" stroke-width="1.5"/>
            <circle cx="25" cy="21" r="1" fill="white"/>
        </svg>
    </div>

    <!-- Ornamen: Bintang Jatuh Halus & Lintasan Cahaya (Tengah Atas) -->
    <div class="absolute top-3 left-1/2 -translate-x-1/2 pointer-events-none select-none z-10 opacity-70 hidden md:block">
        <svg class="w-28 h-8" viewBox="0 0 120 32" fill="none">
            <line x1="8" y1="24" x2="88" y2="8" stroke="url(#heroShootingGrad)" stroke-width="2" stroke-dasharray="3 3" stroke-linecap="round"/>
            <path d="M96 6L97.5 9.5L101 11L97.5 12.5L96 16L94.5 12.5L91 11L94.5 9.5L96 6Z" fill="#facc15"/>
            <defs>
                <linearGradient id="heroShootingGrad" x1="0" y1="24" x2="90" y2="8" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#38bdf8" stop-opacity="0"/>
                    <stop offset="1" stop-color="#facc15" stop-opacity="0.8"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    <!-- Ornamen: Mini Moon / Planet Pastel Kuning (Tengah Kanan) -->
    <div class="absolute top-5 right-24 sm:right-36 lg:right-52 pointer-events-none select-none z-10 opacity-75 hidden sm:block"
        style="animation: floatPlanet 9s ease-in-out infinite;">
        <svg class="w-7 h-7 sm:w-9 sm:h-9 drop-shadow-sm" viewBox="0 0 36 36" fill="none">
            <circle cx="18" cy="18" r="12" fill="url(#heroMiniMoonGrad)" stroke="#eab308" stroke-width="1.8"/>
            <circle cx="14" cy="14" r="2.2" fill="#fef08a" opacity="0.8"/>
            <circle cx="22" cy="21" r="2.8" fill="#ca8a04" opacity="0.3"/>
            <circle cx="15" cy="23" r="1.5" fill="#ca8a04" opacity="0.25"/>
            <defs>
                <linearGradient id="heroMiniMoonGrad" x1="8" y1="8" x2="28" y2="28" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#fef08a"/>
                    <stop offset="1" stop-color="#facc15"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    <!-- Ornamen: Planet Mini & Bintang Kejora (Kanan Atas Hero) -->
    <div class="absolute top-8 right-4 sm:right-10 lg:right-16 pointer-events-none select-none z-10 opacity-75 hidden sm:block"
        style="animation: floatPlanetRev 8s ease-in-out infinite;">
        <svg class="w-10 h-10 sm:w-12 sm:h-12 drop-shadow-md" viewBox="0 0 54 54" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="27" cy="27" r="16" fill="url(#heroPlanetGrad2)" stroke="#0284c7" stroke-width="2" />
            <circle cx="22" cy="20" r="3" fill="#bae6fd" opacity="0.8" />
            <circle cx="33" cy="31" r="4" fill="#0369a1" opacity="0.3" />
            <circle cx="21" cy="34" r="2" fill="#0369a1" opacity="0.3" />
            <path d="M19 16C23 14 31 15 35 18" stroke="white" stroke-width="1.8" stroke-linecap="round" opacity="0.6" />
            <path d="M8 12L9 14.5L11.5 15.5L9 16.5L8 19L7 16.5L4.5 15.5L7 14.5L8 12Z" fill="#facc15" />
            <defs>
                <linearGradient id="heroPlanetGrad2" x1="11" y1="11" x2="43" y2="43" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#7dd3fc" />
                    <stop offset="1" stop-color="#0284c7" />
                </linearGradient>
            </defs>
        </svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

            <!-- Kolom Kiri: Pesan Utama & Aksi Langsung -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">

                <!-- Headline Utama -->
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-slate-900 tracking-tight leading-[1.15]">
                    Khitan Nyaman, <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-600">Bebas Rasa Takut</span> & Cepat Sembuh.
                </h1>

                <!-- Deskripsi Ramah & Menenangkan -->
                <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                    Selamat datang di <strong class="text-slate-900 font-extrabold">Rumah Sunat Elnara (Klinik El Medika)</strong>. Menghadirkan pengalaman sirkumsisi modern dengan bius tanpa jarum suntik, metode tanpa perban, dan pendampingan dokter spesialis yang ramah anak.
                </p>

                <!-- Tombol Aksi & Indikator Bukti Kepercayaan (Trust Bar) -->
                <div class="pt-5 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-6">
                    <a href="{{ route('pendaftaran.create') }}"
                        class="inline-flex items-center justify-center gap-2.5 bg-sky-600 hover:bg-sky-700 text-white font-extrabold text-sm sm:text-base px-7 py-3.5 rounded-xl shadow-lg shadow-sky-600/25 transition transform hover:-translate-y-0.5 shrink-0">
                        <i class="fa-solid fa-calendar-check"></i>
                        <span>Daftar Sekarang</span>
                    </a>

                    <div class="flex items-center gap-6">
                        <div class="text-center sm:text-left">
                            <div class="text-2xl font-black text-emerald-600">1.500+</div>
                            <div class="text-[11px] font-bold text-slate-500">Anak Berhasil Dikhitan</div>
                        </div>
                        <div class="text-center sm:text-left">
                            <div class="text-2xl font-black text-amber-500 flex items-center gap-1">
                                <span>{{ $avgRating ?? '4.9' }}</span>
                                <i class="fa-solid fa-star text-xs"></i>
                            </div>
                            <div class="text-[11px] font-bold text-slate-500">Kepuasan Orang Tua</div>
                        </div>
                    </div>
                </div>

            </div>

<!-- Kolom Kanan: Visual Utama & Kartu Antrean Mengambang -->
            <div class="lg:col-span-5">
                <div class="relative">

                    <!-- Slider Foto Suasana & Pelayanan Ramah Anak (Auto-Slide & Sentuh Langsung Berubah) -->
                    <div id="hero-slider-container" class="rounded-3xl overflow-hidden relative aspect-[16/11] sm:aspect-[4/3] bg-gradient-to-br from-sky-100 via-blue-50 to-white shadow-2xl border border-sky-100 group cursor-pointer select-none">
                        
                        <div class="w-full h-full relative">
                            <!-- Slide 1: Dr. Mooy bersama Naufal Afkar -->
                            <div class="hero-slide absolute inset-0 transition-opacity duration-500 ease-in-out opacity-100 pointer-events-auto" data-index="0">
                                <img src="{{ asset('images/gallery-hero-1.jpg') }}" 
                                    alt="Dr. Andrianus Mooy bersama Pasien Khitan Ramah Anak Naufal Afkar"
                                    class="w-full h-full object-cover object-center">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-black/20"></div>
                                <div class="absolute bottom-3 left-3 right-3 text-white flex items-center justify-between pointer-events-none">
                                    <span class="text-xs font-bold drop-shadow-md bg-black/40 backdrop-blur-md px-2.5 py-1 rounded-lg border border-white/20">
                                        <i class="fa-solid fa-certificate text-amber-400 mr-1"></i> Piagam Keberanian Khitan
                                    </span>
                                </div>
                            </div>

                            <!-- Slide 2: Dr. Andrianus Mooy di Klinik El Medika -->
                            <div class="hero-slide absolute inset-0 transition-opacity duration-500 ease-in-out opacity-0 pointer-events-none" data-index="1">
                                <img src="{{ asset('images/gallery-hero-2.jpg') }}" 
                                    alt="Dr. Andrianus Mooy Operator Khitan El Medika"
                                    class="w-full h-full object-cover object-center">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-black/20"></div>
                                <div class="absolute bottom-3 left-3 right-3 text-white flex items-center justify-between pointer-events-none">
                                    <span class="text-xs font-bold drop-shadow-md bg-black/40 backdrop-blur-md px-2.5 py-1 rounded-lg border border-white/20">
                                        <i class="fa-solid fa-user-doctor text-sky-400 mr-1"></i> Dr. Andrianus Mooy (Operator)
                                    </span>
                                </div>
                            </div>

                            <!-- Slide 3: Penyerahan Hadiah & Kebahagiaan Keluarga -->
                            <div class="hero-slide absolute inset-0 transition-opacity duration-500 ease-in-out opacity-0 pointer-events-none" data-index="2">
                                <img src="{{ asset('images/gallery-hero-3.jpg') }}" 
                                    alt="Kebahagiaan Pasien Khitan Rumah Sunat Elnara"
                                    class="w-full h-full object-cover object-center">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-black/20"></div>
                                <div class="absolute bottom-3 left-3 right-3 text-white flex items-center justify-between pointer-events-none">
                                    <span class="text-xs font-bold drop-shadow-md bg-black/40 backdrop-blur-md px-2.5 py-1 rounded-lg border border-white/20">
                                        <i class="fa-solid fa-gift text-rose-400 mr-1"></i> Hadiah Mobil Balap & Piagam
                                    </span>
                                </div>
                            </div>

                            <!-- Slide 4: Senyum Ceria Alvin Virendra Putra -->
                            <div class="hero-slide absolute inset-0 transition-opacity duration-500 ease-in-out opacity-0 pointer-events-none" data-index="3">
                                <img src="{{ asset('images/gallery-hero-4.jpg') }}" 
                                    alt="Senyum Ceria Pasien Khitan Alvin Virendra Putra"
                                    class="w-full h-full object-cover object-center">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-black/20"></div>
                                <div class="absolute bottom-3 left-3 right-3 text-white flex items-center justify-between pointer-events-none">
                                    <span class="text-xs font-bold drop-shadow-md bg-black/40 backdrop-blur-md px-2.5 py-1 rounded-lg border border-white/20">
                                        <i class="fa-solid fa-face-smile text-emerald-400 mr-1"></i> Senyum Ceria Bebas Trauma
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Kartu Live Antrean Monitor Hari Ini (Mengambang di Bawah Foto, Sinkron Otomatis dari Admin) -->
                    <div id="live-antrean-card" class="-mt-10 mx-3 sm:mx-5 relative z-20 rounded-2xl p-4 border shadow-xl backdrop-blur-md flex items-center justify-between gap-3 transition-colors duration-300 {{ $isAntreanAktif ? 'bg-white/95 border-sky-200' : 'bg-slate-50/95 border-slate-200' }}">
                        <div class="flex items-center gap-3 min-w-0">
                            <div id="live-icon-box" class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl text-white flex items-center justify-center text-lg sm:text-xl font-black shrink-0 shadow-md transition-colors duration-300 {{ $isAntreanAktif ? 'bg-gradient-to-tr from-emerald-600 to-teal-500 shadow-emerald-600/20' : 'bg-slate-400 shadow-slate-400/20' }}">
                                <i class="fa-solid fa-hospital-user"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5 mb-0.5">
                                    <span id="live-badge-status" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider shadow-xs transition-colors duration-300 {{ $isAntreanAktif ? 'bg-emerald-600 text-white' : 'bg-slate-500 text-white' }}">
                                        <span id="live-badge-dot" class="w-1.5 h-1.5 rounded-full bg-white {{ $isAntreanAktif ? 'animate-ping' : '' }}"></span>
                                        <span id="live-badge-text">{{ $isAntreanAktif ? 'ANTREAN AKTIF' : 'ANTREAN NON-AKTIF' }}</span>
                                    </span>
                                </div>
                                <div class="text-xs text-slate-700 font-bold truncate" id="live-status-desc">
                                    {{ $isAntreanAktif ? 'Sedang Ditangani' : 'Rumah Sunat Tutup / Belum Mulai' }}
                                </div>
                            </div>
                        </div>

                        <!-- Nomor Antrean Otomatis (Dimulai dari A-01 & Terupdate Otomatis) -->
                        <div class="shrink-0 text-right">
                            <span class="text-[10px] text-slate-500 font-bold block uppercase tracking-wider">No. Antrean:</span>
                            <div id="live-no-antrean" class="text-2xl sm:text-3xl font-black font-mono bg-white border px-3.5 py-1 rounded-xl shadow-xs inline-block tracking-wider transition-all duration-300 {{ $isAntreanAktif ? 'text-emerald-800 border-emerald-300' : 'text-slate-400 border-slate-200' }}">
                                {{ $nomorAntreanAktif ?? '-' }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 4. KEUNGGULAN LAYANAN DENGAN TATA LETAK BENTO GRID (MODERN & BERBEDA)    -->
<!-- ========================================================================= -->
<section class="py-16 bg-slate-50 border-b border-slate-100 relative overflow-hidden">
    <!-- Background Bersih & Minimalis -->
    <div class="absolute top-1/2 -right-24 w-80 h-80 bg-slate-50 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="flex items-center justify-center gap-3.5 mb-12">
            <div class="w-2.5 h-9 bg-gradient-to-b from-emerald-500 to-teal-600 rounded-full shrink-0 shadow-sm"></div>
            <h2 class="text-2xl sm:text-4xl font-black text-slate-900">Mengapa Ribuan Anak Nyaman di Sini?</h2>
        </div>

        <!-- Bento Grid Layout: Menarik, Tidak Membosankan, Sangat Jelas -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">

            <!-- Bento Box 1: Fitur Utama (2 Kolom di Desktop) -->
            <div class="md:col-span-2 bg-gradient-to-br from-emerald-600 to-teal-700 rounded-3xl p-8 text-white flex flex-col justify-between shadow-xl shadow-emerald-600/20 relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                <!-- Ornamen Planet Mini Cincin di Bento Box -->
                <div class="absolute top-5 right-5 pointer-events-none select-none opacity-30 hidden sm:block">
                    <svg class="w-14 h-14" viewBox="0 0 64 64" fill="none">
                        <circle cx="32" cy="32" r="14" fill="#38bdf8" stroke="white" stroke-width="2" opacity="0.9" />
                        <ellipse cx="32" cy="32" rx="24" ry="7" transform="rotate(-20 32 32)" stroke="#fde047" stroke-width="2.5" stroke-linecap="round" />
                        <circle cx="48" cy="16" r="2" fill="#facc15" />
                        <circle cx="16" cy="46" r="1.5" fill="white" />
                    </svg>
                </div>

                <div>
                    <h3 class="text-2xl sm:text-3xl font-black leading-tight">Anestesi Free-Needle (Bius Tanpa Jarum Suntik)</h3>
                    <p class="text-emerald-100 text-xs sm:text-sm mt-3 leading-relaxed max-w-xl">
                        Obat anestesi disemprotkan menggunakan semprotan mikro berkecepatan tinggi tanpa tusukan jarum sama sekali. Anak terhindar dari trauma histeris dan proses tindakan dapat berjalan dengan sangat tenang.
                    </p>
                </div>

                <div class="mt-6 pt-6 border-t border-emerald-500/40 flex items-center gap-6 text-xs text-emerald-100 font-semibold">
                    <span class="flex items-center gap-2"><i class="fa-solid fa-check-circle text-white"></i> Minim Nyeri</span>
                    <span class="flex items-center gap-2"><i class="fa-solid fa-check-circle text-white"></i> Bekerja Instan</span>
                    <span class="flex items-center gap-2"><i class="fa-solid fa-check-circle text-white"></i> Ramah Bayi & Anak</span>
                </div>
            </div>

            <!-- Bento Box 2: Bebas Mandi & Langsung Bermain -->
            <div class="bg-white hover:bg-emerald-50/40 p-6 rounded-3xl border border-slate-200/90 transition shadow-sm flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-teal-600 text-white flex items-center justify-center text-xl mb-4 shadow-md shadow-teal-600/20 group-hover:scale-110 transition">
                        <i class="fa-solid fa-shower"></i>
                    </div>
                    <h4 class="font-black text-base text-slate-900 mb-2">Bebas Mandi & Beraktivitas</h4>
                    <p class="text-slate-600 text-xs leading-relaxed">
                        Metode Super Klamp dan Lem Sealer tahan air. Anak boleh mandi seperti biasa dan langsung bisa memakai celana sunat pelindung.
                    </p>
                </div>
                <span class="text-[11px] font-bold text-teal-700 mt-4 block">Tanpa perban basah</span>
            </div>

            <!-- Bento Box 3: Ruang Tindakan Ceria & Animasi -->
            <div class="bg-white hover:bg-sky-50/40 p-6 rounded-3xl border border-slate-200/90 transition shadow-sm flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-sky-600 text-white flex items-center justify-center text-xl mb-4 shadow-md shadow-sky-600/20 group-hover:scale-110 transition">
                        <i class="fa-solid fa-gamepad"></i>
                    </div>
                    <h4 class="font-black text-base text-slate-900 mb-2">Ruang Tematik & Kartun</h4>
                    <p class="text-slate-600 text-xs leading-relaxed">
                        Dilengkapi pemutar video animasi kartun favorit si kecil, membuat anak asyik menonton tanpa merasa tegang saat dokter bertugas.
                    </p>
                </div>
                <span class="text-[11px] font-bold text-sky-700 mt-4 block">Fasilitas ramah anak</span>
            </div>

            <!-- Bento Box 4: 100% Alat Steril Sekali Pakai -->
            <div class="bg-white hover:bg-amber-50/40 p-6 rounded-3xl border border-slate-200/90 transition shadow-sm flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-xl mb-4 shadow-md shadow-amber-500/20 group-hover:scale-110 transition">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <h4 class="font-black text-base text-slate-900 mb-2">100% Alat Steril Sekali Pakai</h4>
                    <p class="text-slate-600 text-xs leading-relaxed">
                        Tabung klamp dan pisau bedah steril baru dibuka langsung di hadapan orang tua demi keamanan medis paripurna.
                    </p>
                </div>
                <span class="text-[11px] font-bold text-amber-700 mt-4 block">Standar higienitas WHO</span>
            </div>

            <!-- Bento Box 5: Piagam & Hadiah Mainan -->
            <div class="bg-white hover:bg-purple-50/40 p-6 rounded-3xl border border-slate-200/90 transition shadow-sm flex flex-col justify-between group">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-600 text-white flex items-center justify-center text-xl mb-4 shadow-md shadow-purple-600/20 group-hover:scale-110 transition">
                        <i class="fa-solid fa-gift"></i>
                    </div>
                    <h4 class="font-black text-base text-slate-900 mb-2">Piagam & Hadiah Mainan</h4>
                    <p class="text-slate-600 text-xs leading-relaxed">
                        Setiap anak yang selesai disunat mendapatkan Piagam Anak Pemberani serta hadiah mainan menarik untuk apresiasi keberaniannya.
                    </p>
                </div>
                <span class="text-[11px] font-bold text-purple-700 mt-4 block">Apresiasi ceria anak</span>
            </div>

            <!-- Bento Box 6 (2 Kolom di Desktop): Kontrol Sampai Sembuh & Hotline WA -->
            <div class="md:col-span-2 bg-gradient-to-br from-slate-900 via-slate-900 to-sky-950 rounded-3xl p-6 sm:p-8 text-white flex flex-col justify-between shadow-xl border border-slate-800 relative overflow-hidden">
                <div class="absolute -right-12 -top-12 w-44 h-44 bg-sky-500/15 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute -left-10 -bottom-10 w-36 h-36 bg-emerald-500/10 rounded-full blur-2xl pointer-events-none"></div>

                <div class="relative z-10 flex items-center gap-3 pb-4 border-b border-white/10">
                    <span class="text-xs font-extrabold text-sky-400 uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-hand-holding-medical"></i>
                        <span>Layanan Pasca Tindakan</span>
                    </span>
                </div>

                <div class="relative z-10 my-4 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-sky-500 to-cyan-400 text-white flex items-center justify-center text-xl shrink-0 shadow-lg shadow-sky-500/25">
                        <i class="fa-solid fa-user-nurse"></i>
                    </div>
                    <div>
                        <h4 class="text-lg sm:text-xl font-black text-white leading-snug">Pendampingan Perawatan Sampai Sembuh Tuntas</h4>
                        <p class="text-xs sm:text-sm text-slate-300 mt-1.5 leading-relaxed">
                            Orang tua tidak perlu khawatir merawat luka sirkumsisi di rumah. Tim dokter siap mendampingi lewat konsultasi WhatsApp harian serta kontrol gratis hingga masa pemulihan tuntas.
                        </p>
                    </div>
                </div>

                <div class="relative z-10 pt-4 border-t border-white/10 flex flex-wrap items-center gap-6 text-[11px] font-semibold text-slate-300">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-check-circle text-sky-400"></i> Konsultasi WA Harian</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-check-circle text-sky-400"></i> Kontrol Luka Gratis</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-check-circle text-sky-400"></i> Panduan Perawatan Rumah</span>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 5. TESTIMONI PENGALAMAN ORANG TUA                                         -->
<!-- ========================================================================= -->
<section class="py-16 bg-white relative overflow-hidden">
    <!-- Pendaran Latar Belakang -->
    <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-emerald-100/30 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="text-center max-w-2xl mx-auto mb-10">
            <div class="flex items-center justify-center gap-3.5 mb-3">
                <div class="w-2.5 h-9 bg-gradient-to-b from-emerald-500 to-teal-600 rounded-full shrink-0 shadow-sm"></div>
                <h2 class="text-2xl sm:text-4xl font-black text-slate-900">Apa Kata Orang Tua Pasien?</h2>
            </div>
            @if(isset($totalUlasan) && $totalUlasan > 0)
            <div class="inline-flex items-center gap-2 bg-emerald-50 border border-emerald-200/80 text-emerald-800 px-4 py-1.5 rounded-full text-xs font-bold shadow-sm">
                <span class="flex items-center gap-1 text-amber-500 font-black">
                    <i class="fa-solid fa-star"></i> {{ $avgRating ?? '5.0' }}/5.0
                </span>
                <span class="text-emerald-300">•</span>
                <span>Dari {{ $totalUlasan }} ulasan orang tua pasien</span>
            </div>
            @endif
        </div>

        @php
            $avatarGradients = [
                'from-sky-500 to-blue-600',
                'from-teal-500 to-emerald-600',
                'from-indigo-500 to-sky-600',
                'from-amber-500 to-orange-500',
                'from-blue-600 to-cyan-600',
            ];
        @endphp

        <div id="grid-ulasan-utama" class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            @forelse($ulasans->take(3) as $index => $u)
            @php
                $words = preg_split('/\s+/', trim($u->nama_orang_tua));
                $initials = '';
                foreach (array_slice($words, 0, 2) as $w) {
                    $initials .= mb_strtoupper(mb_substr($w, 0, 1));
                }
                $bgGradient = $avatarGradients[$index % count($avatarGradients)];
            @endphp
            <div class="ulasan-utama-card bg-slate-50/90 hover:bg-white p-6 rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-5">
                <div class="space-y-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="inline-flex items-center gap-1 bg-white border border-slate-200/80 px-2.5 py-1 rounded-full text-amber-400 text-[11px] shadow-sm">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-solid fa-star {{ $i <= $u->rating ? 'text-amber-400' : 'text-slate-200' }}"></i>
                            @endfor
                            <span class="text-slate-700 font-black ml-1">{{ $u->rating }}.0</span>
                        </div>
                        <i class="fa-solid fa-quote-right text-emerald-200 text-xl shrink-0"></i>
                    </div>
                    <p class="text-xs sm:text-[13px] text-slate-700 leading-relaxed italic break-words">
                        "{{ $u->komentar }}"
                    </p>
                </div>
                <div class="pt-3.5 border-t border-slate-200/80 flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr {{ $bgGradient }} text-white font-black flex items-center justify-center text-xs tracking-wider shadow-sm shrink-0 ring-2 ring-white">
                        {{ $initials ?: 'U' }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <h4 class="font-black text-xs text-slate-900 truncate">{{ $u->nama_orang_tua }}</h4>
                        <span class="block text-[11px] text-slate-500 truncate">{{ $u->nama_anak ? 'Wali dari ' . $u->nama_anak : 'Orang Tua Pasien' }}</span>
                    </div>
                    @if($u->created_at)
                        <span class="text-[10px] text-slate-400 font-medium shrink-0">{{ $u->created_at->format('d/m/Y') }}</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full bg-slate-50 border border-dashed border-slate-300 rounded-3xl text-center py-10 px-6 text-slate-500 text-xs sm:text-sm">
                Belum ada ulasan yang ditampilkan. Jadilah yang pertama memberikan ulasan di bawah!
            </div>
            @endforelse
        </div>

        @if(isset($allUlasans) && $allUlasans->count() > 3)
            <div class="mt-9 text-center">
                <button type="button" id="btn-komentar-lainnya"
                        class="inline-flex items-center gap-2.5 bg-white hover:bg-emerald-50 text-emerald-700 font-extrabold px-6 py-3 rounded-2xl border-2 border-emerald-200 hover:border-emerald-400 shadow-sm transition text-xs sm:text-sm cursor-pointer">
                    <i class="fa-regular fa-comments"></i>
                    <span>Komentar Lainnya</span>
                    <span class="bg-emerald-100 text-emerald-800 text-[11px] font-black px-2 py-0.5 rounded-full">{{ $allUlasans->count() }}</span>
                </button>
            </div>
        @endif

    </div>
</section>

<!-- ========================================================================= -->
<!-- 6. FORMULIR PENILAIAN & BINTANG KEPUASAN ORANG TUA (SEBELUM FOOTER)       -->
<!-- ========================================================================= -->
<section id="form-ulasan" class="py-16 bg-slate-50 border-t border-slate-200/90 relative overflow-hidden">
    <!-- Pendaran Latar Belakang Halus -->
    <div class="absolute -top-24 -left-24 w-80 h-80 bg-sky-100/50 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-amber-100/40 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Flash Alert Sukses -->
        @if(session('ulasan_success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-300 text-emerald-800 px-5 py-4 rounded-2xl shadow-sm flex items-center gap-3 text-sm font-bold">
            <i class="fa-solid fa-circle-check text-emerald-600 text-lg shrink-0"></i>
            <span>{{ session('ulasan_success') }}</span>
        </div>
        @endif

        @if($errors->any())
        <div class="mb-6 bg-rose-50 border border-rose-300 text-rose-800 px-5 py-4 rounded-2xl shadow-sm text-xs sm:text-sm space-y-1">
            <div class="font-bold flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                <span>Mohon periksa kembali isian penilaian Anda:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-0.5 pl-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/90 shadow-lg relative overflow-hidden">
            <!-- Ornamen Planet Mini Cincin di Sudut Kanan Atas -->
            <div class="absolute top-5 right-5 pointer-events-none select-none opacity-20 hidden sm:block">
                <svg class="w-16 h-16" viewBox="0 0 64 64" fill="none">
                    <circle cx="32" cy="32" r="16" fill="#0284c7" stroke="#38bdf8" stroke-width="2"/>
                    <ellipse cx="32" cy="32" rx="26" ry="8" transform="rotate(-20 32 32)" stroke="#facc15" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </div>

            <div class="text-center max-w-xl mx-auto mb-8">
                <span class="inline-flex items-center gap-1.5 bg-sky-50 border border-sky-200 text-sky-700 text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full mb-3">
                    <i class="fa-solid fa-star text-amber-400"></i>
                    <span>Ulasan & Kepuasan</span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Beri Penilaian & Bintang Kepuasan
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                    Pengalaman dan masukan Anda sangat berharga bagi kami untuk terus menghadirkan layanan khitan modern yang ramah, nyaman, dan menenangkan bagi anak-anak.
                </p>
            </div>

            <!-- Form Isi Kepuasan & Bintang -->
            <form action="{{ route('ulasan.store') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Pilih Bintang Interaktif -->
                <div class="bg-slate-50/90 p-5 rounded-2xl border border-slate-200/90 text-center">
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2.5">
                        Pilih Tingkat Kepuasan Anda:
                    </label>

                    @php $oldRating = (int) old('rating', 5); @endphp
                    <!-- Tombol Bintang 1 - 5 -->
                    <div class="flex items-center justify-center gap-2 sm:gap-3 py-1" id="star-container">
                        @for($r = 1; $r <= 5; $r++)
                        <button type="button"
                                data-rating="{{ $r }}"
                                class="star-item text-3xl sm:text-4xl {{ $r <= $oldRating ? 'text-amber-400' : 'text-slate-300' }} hover:scale-125 transition-transform duration-150 focus:outline-none cursor-pointer"
                                title="Beri {{ $r }} Bintang">
                            <i class="fa-solid fa-star pointer-events-none"></i>
                        </button>
                        @endfor
                    </div>

                    <!-- Hidden Input Rating -->
                    <input type="hidden" name="rating" id="rating-input" value="{{ $oldRating }}">

                    <!-- Text Rating Status Dinamis -->
                    <div id="rating-label" class="text-xs font-extrabold text-amber-600 mt-2">
                        ⭐⭐⭐⭐⭐ 5 Bintang (Sangat Puas & Pelayanan Luar Biasa)
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Nama Orang Tua / Wali -->
                    <div>
                        <label for="nama_orang_tua" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Nama Orang Tua / Wali <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               id="nama_orang_tua"
                               name="nama_orang_tua"
                               value="{{ old('nama_orang_tua') }}"
                               placeholder="Contoh: Ibu Rina / Bapak Hendra"
                               required
                               class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-3 text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 focus:bg-white transition font-medium">
                    </div>

                    <!-- Nama Pasien Anak (Opsional) -->
                    <div>
                        <label for="nama_anak" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Nama Pasien Anak & Usia <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <input type="text"
                               id="nama_anak"
                               name="nama_anak"
                               value="{{ old('nama_anak') }}"
                               placeholder="Contoh: Alvino (8 Tahun)"
                               class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-3 text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 focus:bg-white transition font-medium">
                    </div>
                </div>

                <!-- Teks Ulasan / Komentar -->
                <div>
                    <label for="komentar" class="block text-xs font-bold text-slate-700 mb-1.5">
                        Pesan & Ulasan Pengalaman Pelayanan <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="komentar"
                              name="komentar"
                              rows="4"
                              placeholder="Ceritakan pengalaman ananda saat dikhitan, keramahan dokter dan perawat, proses bius tanpa jarum suntik, maupun pemulihannya..."
                              required
                              class="w-full bg-slate-50 border border-slate-300 rounded-xl p-4 text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 focus:bg-white transition font-medium leading-relaxed">{{ old('komentar') }}</textarea>
                </div>

                <!-- Tombol Submit -->
                <div class="text-center pt-2">
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-gradient-to-r from-sky-600 via-sky-500 to-teal-500 hover:from-sky-700 hover:to-teal-600 text-white font-black px-8 py-3.5 rounded-2xl shadow-lg shadow-sky-600/20 transition transform hover:-translate-y-0.5 text-sm cursor-pointer">
                        <i class="fa-solid fa-paper-plane text-xs"></i>
                        <span>Kirim Penilaian & Ulasan</span>
                    </button>
                    <p class="text-[11px] text-slate-400 mt-2.5 font-medium">Ulasan Anda akan langsung ditampilkan di bagian ulasan orang tua di beranda website.</p>
                </div>

            </form>
        </div>

    </div>
</section>

<!-- Modal Mengambang Semua Komentar / Ulasan (terpisah di luar section agar formulir penilaian tidak ikut) -->
@if(isset($allUlasans) && $allUlasans->count() > 3)
<div id="modal-semua-komentar"
     role="dialog"
     aria-modal="true"
     aria-label="Semua Ulasan Orang Tua Pasien"
     class="hidden fixed inset-0 z-[9999] bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6">
    <div class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[85vh]">
        <div class="p-5 sm:p-6 bg-slate-900 text-white flex items-center justify-between gap-4 shrink-0">
            <div>
                <h3 class="font-black text-base sm:text-lg">Semua Komentar Orang Tua Pasien</h3>
                <p class="text-xs text-slate-300 mt-0.5 flex items-center gap-2">
                    <span class="text-amber-400 font-bold"><i class="fa-solid fa-star"></i> {{ $avgRating }}</span>
                    <span>• {{ $allUlasans->count() }} Ulasan Terverifikasi</span>
                </p>
            </div>
            <button type="button" id="btn-tutup-komentar-x"
                    class="w-9 h-9 rounded-full bg-white/10 hover:bg-rose-600 text-white flex items-center justify-center transition cursor-pointer shrink-0"
                    aria-label="Tutup Komentar">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="p-5 sm:p-6 overflow-y-auto space-y-4 bg-slate-50/70">
            @foreach($allUlasans as $idx => $ul)
                @php
                    $wList = preg_split('/\s+/', trim($ul->nama_orang_tua));
                    $initModal = '';
                    foreach (array_slice($wList, 0, 2) as $wm) {
                        $initModal .= mb_strtoupper(mb_substr($wm, 0, 1));
                    }
                    $gradModal = $avatarGradients[$idx % count($avatarGradients)];
                @endphp
                <div class="bg-white border border-slate-200/90 rounded-2xl p-4 sm:p-5 space-y-3 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-tr {{ $gradModal }} text-white font-black flex items-center justify-center text-xs shrink-0">
                                {{ $initModal ?: 'U' }}
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-bold text-slate-900 text-xs sm:text-sm truncate">{{ $ul->nama_orang_tua }}</h4>
                                <span class="block text-[11px] text-slate-500 truncate">{{ $ul->nama_anak ? 'Wali dari ' . $ul->nama_anak : 'Orang Tua Pasien' }}</span>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="flex items-center gap-0.5 text-amber-400 text-xs justify-end">
                                @for($s = 1; $s <= 5; $s++)
                                    <i class="fa-solid fa-star {{ $s <= $ul->rating ? 'text-amber-400' : 'text-slate-200' }}"></i>
                                @endfor
                                <span class="text-slate-700 font-black ml-1">{{ $ul->rating }}.0</span>
                            </div>
                            <span class="text-[10px] text-slate-400">{{ $ul->created_at ? $ul->created_at->format('d/m/Y') : '' }}</span>
                        </div>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed italic break-words">
                        "{{ $ul->komentar }}"
                    </p>
                </div>
            @endforeach
        </div>

        <div class="px-5 py-3.5 bg-white border-t border-slate-200 flex justify-end shrink-0">
            <button type="button" id="btn-tutup-komentar"
                    class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-5 py-2 rounded-xl text-xs transition cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>
@endif

<!-- Script Interaktif Bintang (Rating Selector) -->
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const stars = document.querySelectorAll('.star-item');
        const ratingInput = document.getElementById('rating-input');
        const ratingLabel = document.getElementById('rating-label');

        const labels = {
            1: '⭐ 1 Bintang (Kurang Puas)',
            2: '⭐⭐ 2 Bintang (Cukup)',
            3: '⭐⭐⭐ 3 Bintang (Baik)',
            4: '⭐⭐⭐⭐ 4 Bintang (Sangat Baik & Ramah)',
            5: '⭐⭐⭐⭐⭐ 5 Bintang (Sangat Puas & Pelayanan Luar Biasa)'
        };

        function updateStars(val) {
            stars.forEach(s => {
                const sVal = parseInt(s.getAttribute('data-rating'));
                if (sVal <= val) {
                    s.classList.remove('text-slate-300');
                    s.classList.add('text-amber-400');
                } else {
                    s.classList.remove('text-amber-400');
                    s.classList.add('text-slate-300');
                }
            });
            if (ratingLabel && labels[val]) {
                ratingLabel.textContent = labels[val];
            }
        }

        stars.forEach(star => {
            star.addEventListener('click', function () {
                const val = parseInt(this.getAttribute('data-rating'));
                ratingInput.value = val;
                updateStars(val);
            });

            star.addEventListener('mouseenter', function () {
                const val = parseInt(this.getAttribute('data-rating'));
                updateStars(val);
            });
        });

        const starContainer = document.getElementById('star-container');
        if (starContainer) {
            starContainer.addEventListener('mouseleave', function () {
                updateStars(parseInt(ratingInput.value));
            });
        }

        if (ratingInput) {
            updateStars(parseInt(ratingInput.value || 5));
        }
    });

    // Sinkronisasi nomor antrean live otomatis tanpa perlu membuka beda URL/portal
    (function () {
        const elNo = document.getElementById('live-no-antrean');
        const elDesc = document.getElementById('live-status-desc');
        const elBadge = document.getElementById('live-badge-status');
        const elBadgeDot = document.getElementById('live-badge-dot');
        const elBadgeText = document.getElementById('live-badge-text');
        const elCard = document.getElementById('live-antrean-card');
        const elIcon = document.getElementById('live-icon-box');

        function fetchLiveAntrean() {
            fetch("{{ route('api.antrean.realtime') }}")
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    if (!data) return;

                    const isAktif = data.antrean_aktif !== false;

                    if (elBadge && elBadgeDot && elBadgeText && elCard && elIcon && elNo) {
                        if (isAktif) {
                            elBadge.className = 'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider shadow-xs transition-colors duration-300 bg-emerald-600 text-white';
                            elBadgeDot.className = 'w-1.5 h-1.5 rounded-full bg-white animate-ping';
                            elBadgeText.textContent = 'ANTREAN AKTIF';
                            elCard.className = '-mt-10 mx-3 sm:mx-5 relative z-20 rounded-2xl p-4 border shadow-xl backdrop-blur-md flex items-center justify-between gap-3 transition-colors duration-300 bg-white/95 border-sky-200';
                            elIcon.className = 'w-11 h-11 sm:w-12 sm:h-12 rounded-xl text-white flex items-center justify-center text-lg sm:text-xl font-black shrink-0 shadow-md transition-colors duration-300 bg-gradient-to-tr from-emerald-600 to-teal-500 shadow-emerald-600/20';
                            elNo.classList.remove('text-slate-400', 'border-slate-200');
                            elNo.classList.add('text-emerald-800', 'border-emerald-300');
                        } else {
                            elBadge.className = 'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider shadow-xs transition-colors duration-300 bg-slate-500 text-white';
                            elBadgeDot.className = 'w-1.5 h-1.5 rounded-full bg-white';
                            elBadgeText.textContent = 'ANTREAN NON-AKTIF';
                            elCard.className = '-mt-10 mx-3 sm:mx-5 relative z-20 rounded-2xl p-4 border shadow-xl backdrop-blur-md flex items-center justify-between gap-3 transition-colors duration-300 bg-slate-50/95 border-slate-200';
                            elIcon.className = 'w-11 h-11 sm:w-12 sm:h-12 rounded-xl text-white flex items-center justify-center text-lg sm:text-xl font-black shrink-0 shadow-md transition-colors duration-300 bg-slate-400 shadow-slate-400/20';
                            elNo.classList.remove('text-emerald-800', 'border-emerald-300');
                            elNo.classList.add('text-slate-400', 'border-slate-200');
                        }
                    }

                    if (data.nomor_aktif && elNo) {
                        var targetNomor = data.nomor_aktif;
                        if (elNo.textContent.trim() !== targetNomor) {
                            elNo.textContent = targetNomor;
                            elNo.classList.add('scale-110', 'text-teal-600');
                            setTimeout(function() {
                                elNo.classList.remove('scale-110', 'text-teal-600');
                            }, 400);
                        }
                    }
                    if (elDesc) {
                        elDesc.textContent = isAktif ? 'Sedang Ditangani' : 'Rumah Sunat Tutup / Belum Mulai';
                    }
                })
                .catch(function() {});
        }

        // Jalankan polling periodik setiap 3 detik
        setInterval(fetchLiveAntrean, 3000);
    })();

    // Slider Otomatis & Berubah Saat Kena Sentuh (4 Gambar Suasana & Pelayanan)
    (function () {
        const container = document.getElementById('hero-slider-container');
        if (!container) return;

        const slides = container.querySelectorAll('.hero-slide');
        const total = slides.length;
        let current = 0;
        let autoSlideTimer = null;

        function showSlide(index) {
            current = (index + total) % total;

            slides.forEach(function (slide, i) {
                if (i === current) {
                    slide.classList.remove('opacity-0', 'pointer-events-none');
                    slide.classList.add('opacity-100', 'pointer-events-auto');
                } else {
                    slide.classList.remove('opacity-100', 'pointer-events-auto');
                    slide.classList.add('opacity-0', 'pointer-events-none');
                }
            });
        }

        function nextSlide() {
            showSlide(current + 1);
        }

        function startAutoSlide() {
            stopAutoSlide();
            autoSlideTimer = setInterval(function () {
                nextSlide();
            }, 3500);
        }

        function stopAutoSlide() {
            if (autoSlideTimer) clearInterval(autoSlideTimer);
        }

        // Kena sentuh / hover kursor mouse: langsung berganti ke slide berikutnya
        container.addEventListener('mouseenter', function () {
            nextSlide();
            startAutoSlide();
        });

        // Sentuhan pada layar hp/tablet (touch screen)
        container.addEventListener('touchstart', function () {
            nextSlide();
            startAutoSlide();
        }, { passive: true });

        // Klik mouse pada gambar
        container.addEventListener('click', function () {
            nextSlide();
            startAutoSlide();
        });

        // Inisialisasi awal slide pertama dan aktifkan auto-slide
        showSlide(0);
        startAutoSlide();
    })();

    // Cek apakah user memiliki E-Tiket terakhir yang belum dikonfirmasi / diunduh
    (function () {
        try {
            const raw = localStorage.getItem('elnara_last_tiket');
            if (!raw) return;
            const data = JSON.parse(raw);
            if (!data || !data.url || !data.no_pendaftaran) return;

            // Jika pasien sudah mengunduh tiket PNG, sembunyikan pengingat dari beranda
            if (data.png_done) {
                localStorage.removeItem('elnara_last_tiket');
                return;
            }

            // Tampilkan selama 24 jam jika masih ada tiket tersimpan
            if (data.saved_at && (Date.now() - data.saved_at > 24 * 60 * 60 * 1000)) {
                localStorage.removeItem('elnara_last_tiket');
                return;
            }

            const banner = document.getElementById('banner-last-tiket');
            const infoEl = document.getElementById('banner-tiket-info');
            const linkEl = document.getElementById('banner-tiket-link');
            const closeBtn = document.getElementById('banner-tiket-close');

            if (banner && linkEl) {
                linkEl.href = data.url;
                if (infoEl) {
                    infoEl.textContent = 'Pesanan #' + data.no_pendaftaran + ' (' + (data.nama_pasien || 'Pasien') + ') belum diunduh. Simpan bukti pendaftaran Anda.';
                }
                banner.classList.remove('hidden');
            }

            if (closeBtn && banner) {
                closeBtn.addEventListener('click', function () {
                    banner.classList.add('hidden');
                    localStorage.removeItem('elnara_last_tiket');
                });
            }
        } catch (e) {}
    })();

    @if(!empty($poster['aktif']) && !empty($poster['image_url']))
    // Tampilkan Poster Pembuka Website saat pertama kali membuka beranda di sesi ini
    (function () {
        const modal = document.getElementById('welcome-poster-modal');
        if (!modal) return;

        const storageKey = 'elnara_poster_seen_{{ $poster["version"] ?? "1" }}';
        const closeX = document.getElementById('welcome-poster-close-x');
        const closeBtn = document.getElementById('welcome-poster-close-btn');
        const ctaLink = document.getElementById('welcome-poster-cta');
        const ctaTextLink = document.getElementById('welcome-poster-cta-text');

        function openPoster() {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closePoster() {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            try {
                sessionStorage.setItem(storageKey, '1');
            } catch (e) {}
        }

        let alreadySeen = false;
        try {
            alreadySeen = sessionStorage.getItem(storageKey) === '1';
        } catch (e) {}

        if (!alreadySeen) {
            openPoster();
        }

        if (closeX) closeX.addEventListener('click', closePoster);
        if (closeBtn) closeBtn.addEventListener('click', closePoster);
        if (ctaLink) ctaLink.addEventListener('click', closePoster);
        if (ctaTextLink) ctaTextLink.addEventListener('click', closePoster);

        modal.addEventListener('click', function (e) {
            if (e.target === modal) closePoster();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closePoster();
            }
        });
    })();
    @endif

    // Modal Mengambang "Komentar Lainnya" untuk semua ulasan orang tua pasien
    (function () {
        const openBtn = document.getElementById('btn-komentar-lainnya');
        const modal = document.getElementById('modal-semua-komentar');
        const closeX = document.getElementById('btn-tutup-komentar-x');
        const closeBtn = document.getElementById('btn-tutup-komentar');
        if (!openBtn || !modal) return;

        function openModal() {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal() {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        openBtn.addEventListener('click', openModal);
        if (closeX) closeX.addEventListener('click', closeModal);
        if (closeBtn) closeBtn.addEventListener('click', closeModal);

        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    })();
</script>
@endpush

@endsection
