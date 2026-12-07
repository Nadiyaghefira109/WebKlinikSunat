<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rumah Sunat Elnara (Klinik El Medika)') - Layanan Khitan Modern & Ramah Anak</title>
    <meta name="description" content="Sistem Informasi Pelayanan Sirkumsisi Modern Rumah Sunat Elnara (Klinik El Medika) Bandar Lampung. Pendaftaran online dan antrean digital terpadu.">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-elnara.png') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        img { max-width: 100%; }
        .brand-logo-img { width: 52px !important; height: 52px !important; max-width: 52px !important; max-height: 52px !important; object-fit: contain !important; }
        .footer-logo-img { width: 44px !important; height: 44px !important; max-width: 44px !important; max-height: 44px !important; object-fit: contain !important; }
    </style>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        emerald: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                            950: '#082f49',
                        },
                        teal: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0284c7',
                            600: '#0369a1',
                            700: '#075985',
                            800: '#0c4a6e',
                            900: '#082f49',
                        },
                        green: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        @keyframes floatPlanet {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(3deg); }
        }
        @keyframes floatPlanetRev {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(8px) rotate(-4deg); }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Top Announcement Bar -->
    <div class="bg-gradient-to-r from-emerald-700 via-teal-700 to-emerald-800 text-white text-xs sm:text-sm py-2 px-4 shadow-sm">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center space-x-4">
                <span class="flex items-center gap-1.5 font-medium">
                    <i class="fa-solid fa-location-dot text-emerald-300"></i> Rajabasa Raya, Bandar Lampung
                </span>
                <span class="hidden md:inline text-emerald-300">|</span>
                <span class="hidden md:flex items-center gap-1.5">
                    <i class="fa-regular fa-clock text-emerald-300"></i> Buka Setiap Hari: 07.00 - 21.00 WIB
                </span>
            </div>
            @auth
            <div class="flex items-center space-x-4">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white px-2.5 py-0.5 rounded text-xs font-semibold">Panel Admin</a>
                @elseif(auth()->user()->isMedis())
                    <a href="{{ route('medis.dashboard') }}" class="bg-teal-600 hover:bg-teal-500 text-white px-2.5 py-0.5 rounded text-xs font-semibold">Panel Medis</a>
                @endif
            </div>
            @endauth
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="bg-white/95 backdrop-blur-md sticky top-0 z-40 border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand / Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3.5 group shrink-0">
                    <img src="{{ asset('images/logo-el-medika.jpg') }}" 
                         alt="Logo Resmi Klinik el Medika" 
                         style="height: 52px; width: auto; max-height: 52px; object-fit: contain;"
                         class="brand-logo-img h-12 sm:h-14 w-auto object-contain rounded-lg group-hover:scale-105 transition transform shrink-0">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xl sm:text-2xl font-black tracking-tight text-slate-900">KLINIK EL <span class="text-sky-600">MEDIKA</span></span>
                        </div>
                        <p class="text-xs font-semibold tracking-wider text-slate-500 uppercase">RUMAH SUNAT ELNARA</p>
                    </div>
                </a>

                <!-- Desktop Nav Menu -->
                <nav class="hidden lg:flex items-center space-x-1 font-medium text-slate-700 text-sm">
                    <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition {{ request()->routeIs('home') ? 'text-emerald-600 font-bold bg-emerald-50' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('paket') }}" class="px-3.5 py-2 rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition {{ request()->routeIs('paket') ? 'text-emerald-600 font-bold bg-emerald-50' : '' }}">
                        Paket & Biaya
                    </a>
                    <a href="{{ route('jadwal') }}" class="px-3.5 py-2 rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition {{ request()->routeIs('jadwal') ? 'text-emerald-600 font-bold bg-emerald-50' : '' }}">
                        Dokter
                    </a>
                    <a href="{{ route('pendaftaran.lacak') }}" class="px-3.5 py-2 rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition {{ request()->routeIs('pendaftaran.lacak') ? 'text-emerald-600 font-bold bg-emerald-50' : '' }}">
                        <i class="fa-solid fa-magnifying-glass text-xs mr-1 text-emerald-500"></i> Cek Status
                    </a>
                </nav>

                <!-- Mobile menu toggle -->
                <div class="flex items-center lg:hidden">
                    <button type="button" id="mobile-menu-btn" class="text-slate-600 hover:text-emerald-600 p-2 rounded-lg focus:outline-none" aria-label="Toggle Menu">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Menu -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-6 space-y-2">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-emerald-600 hover:bg-emerald-50">Beranda</a>
            <a href="{{ route('paket') }}" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-emerald-600 hover:bg-emerald-50">Paket Layanan & Biaya</a>
            <a href="{{ route('jadwal') }}" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-emerald-600 hover:bg-emerald-50">Jadwal Praktik Dokter</a>
            <a href="{{ route('pendaftaran.lacak') }}" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-emerald-600 hover:bg-emerald-50">Lacak Status Pendaftaran</a>
        </div>
    </header>

    <!-- Flash Alert Messages -->
    <main class="flex-grow">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-xl shadow-sm flex items-start gap-3">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-xl mt-0.5"></i>
                    <div>
                        <h4 class="font-bold text-emerald-800 text-sm">Berhasil!</h4>
                        <p class="text-emerald-700 text-sm mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-xl shadow-sm flex items-start gap-3">
                    <i class="fa-solid fa-circle-xmark text-rose-500 text-xl mt-0.5"></i>
                    <div>
                        <h4 class="font-bold text-rose-800 text-sm">Perhatian</h4>
                        <p class="text-rose-700 text-sm mt-0.5">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Floating WhatsApp Support Button -->
    <div class="fixed bottom-6 right-6 z-40">
        <a href="https://wa.me/6285783323019?text=Halo%20Rumah%20Sunat%20Elnara,%20saya%20ingin%20konsultasi%20paket%20sunat%20anak" 
           target="_blank" 
           class="flex items-center gap-2.5 bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-3 rounded-full shadow-lg hover:shadow-emerald-500/50 transition transform hover:scale-105"
           title="Konsultasi WhatsApp">
            <i class="fa-brands fa-whatsapp text-2xl"></i>
            <span class="font-semibold text-sm hidden sm:inline">Konsultasi Sunat</span>
        </a>
    </div>

    <!-- Main Footer -->
    <footer class="bg-slate-900 text-slate-300 pt-16 pb-8 border-t border-slate-800 mt-20 relative overflow-hidden">
        <!-- Ornamen Planet Luar Angkasa Halus di Footer (Sesuai Logo Astronot) -->
        <div class="absolute -right-8 -bottom-8 pointer-events-none select-none opacity-20 hidden md:block">
            <svg class="w-44 h-44 text-sky-400" viewBox="0 0 100 100" fill="none">
                <circle cx="50" cy="50" r="24" fill="#0284c7" stroke="#38bdf8" stroke-width="2" opacity="0.6"/>
                <ellipse cx="50" cy="50" rx="42" ry="12" transform="rotate(-25 50 50)" stroke="#facc15" stroke-width="2" stroke-linecap="round"/>
                <circle cx="20" cy="20" r="1.5" fill="#fde047"/>
                <circle cx="85" cy="25" r="1" fill="white"/>
                <circle cx="15" cy="70" r="1" fill="white"/>
            </svg>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12 mb-10 items-start">
                <!-- Col 1: Brand & Desc -->
                <div class="md:col-span-6">
                    <div class="flex items-center gap-3.5 mb-4">
                        <div class="bg-white p-1.5 rounded-xl shadow-md shrink-0">
                            <img src="{{ asset('images/logo-el-medika.jpg') }}" 
                                 alt="Logo Klinik el Medika" 
                                 style="height: 40px; width: auto; max-height: 40px; object-fit: contain;"
                                 class="footer-logo-img h-10 w-auto object-contain rounded-lg">
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white tracking-tight">KLINIK EL <span class="text-sky-400">MEDIKA</span></h3>
                            <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">RUMAH SUNAT ELNARA</p>
                        </div>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed mb-4">
                        Pusat pelayanan sirkumsisi (sunat) modern berstandar medis tinggi dengan konsep ramah anak, minim nyeri, serta pemulihan cepat tanpa rawat inap di Kota Bandar Lampung.
                    </p>
                    <div class="flex items-center space-x-3 text-slate-400">
                        <a href="#" class="w-9 h-9 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-emerald-600 hover:text-white transition"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-9 h-9 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-emerald-600 hover:text-white transition"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#" class="w-9 h-9 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-emerald-600 hover:text-white transition"><i class="fa-brands fa-tiktok"></i></a>
                        <a href="#" class="w-9 h-9 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-emerald-600 hover:text-white transition"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Col 4: Kontak & Alamat -->
                <div class="md:col-span-5 md:col-start-8 bg-white/5 border border-white/10 rounded-2xl p-6 backdrop-blur-sm">
                    <h4 class="text-white font-bold text-base mb-4 border-l-4 border-emerald-500 pl-3">Kontak & Lokasi</h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot text-emerald-400 mt-1"></i>
                            <span>Klinik El Medika, Rajabasa Raya, Kota Bandar Lampung, Lampung</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-regular fa-clock text-emerald-400"></i>
                            <span>Praktek: 08.00-12.00 & 15.00-21.00 (Setiap Hari)</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-brands fa-whatsapp text-emerald-400"></i>
                            <a href="https://wa.me/6285783323019" target="_blank" class="hover:text-emerald-300 transition">0857-8332-3019</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope text-emerald-400"></i>
                            <span>info@rumahsunatelnara.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-800/80 pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4 sm:pr-44">
                <p>&copy; 2026 Rumah Sunat Elnara (Klinik El Medika). Seluruh Hak Cipta Dilindungi.</p>
                <p>Layanan Sirkumsisi Modern & Ramah Anak</p>
            </div>
        </div>
    </footer>

    <!-- Floating Official Verification Stamp: Small Blue Checkmark Icon (CSS Only) -> Direct Link to Indeks Karya MI (http://127.0.0.1:8080/) -->
    <style>
        .stempel-indeks-mi {
            position: fixed;
            bottom: 20px;
            left: 20px;
            z-index: 40;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 9999px;
            background: #2563eb;
            color: #ffffff;
            border: 2px solid #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stempel-indeks-mi:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.45);
        }
    </style>
    <a href="http://127.0.0.1:8080/" target="_blank" rel="noopener noreferrer"
       class="stempel-indeks-mi"
       title="Terverifikasi Resmi • Indeks Karya MI (IDX-MI-2026-004)"
       aria-label="Terverifikasi Indeks Karya MI">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 13l4 4L19 7"/>
        </svg>
    </a>

    <!-- Scripts -->
    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        if (btn && menu) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
