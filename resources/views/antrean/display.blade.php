<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrean Klinik - Rumah Sunat Elnara (Klinik El Medika)</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-elnara.png') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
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
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes floatPlanet {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(3deg); }
        }
    </style>
</head>
<body class="bg-slate-950 text-white min-h-screen flex flex-col justify-between overflow-x-hidden">

    <!-- Top Monitor Bar -->
    <header class="bg-slate-900 border-b border-slate-800 px-6 sm:px-10 py-5">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/logo-elnara.png') }}" 
                     alt="Logo Rumah Sunat Elnara" 
                     class="w-14 h-14 object-contain drop-shadow-lg">
                <div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight text-white">RUMAH SUNAT ELNARA</h1>
                    <p class="text-xs sm:text-sm font-semibold tracking-wider text-emerald-400 uppercase">Klinik El Medika • Monitor Antrean Ruang Tunggu</p>
                </div>
            </div>

            <!-- Live Clock & Date -->
            <div class="text-right">
                <div id="live-clock" class="text-2xl sm:text-3xl font-black font-mono text-emerald-400 tracking-wider">
                    {{ now()->format('H:i:s') }} WIB
                </div>
                <div class="text-xs sm:text-sm text-slate-400 font-medium">
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </div>
    </header>

    <!-- Main Display Section -->
    <main class="flex-1 p-6 sm:p-10 max-w-7xl mx-auto w-full grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
        
        <!-- Left: Sedang Dilayani (Hero Card) -->
        <div class="lg:col-span-7 flex flex-col justify-between bg-gradient-to-br from-emerald-900/40 via-slate-900 to-slate-900 rounded-3xl p-8 sm:p-10 border-2 border-emerald-500/40 shadow-2xl relative overflow-hidden">
            <div class="absolute -top-16 -right-16 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <!-- Ornamen Planet Luar Angkasa Halus (Khas Logo Astronot) -->
            <div class="absolute -right-4 -bottom-4 pointer-events-none select-none opacity-20" style="animation: floatPlanet 8s ease-in-out infinite;">
                <svg class="w-36 h-36" viewBox="0 0 100 100" fill="none">
                    <circle cx="50" cy="50" r="26" fill="#0284c7" stroke="#38bdf8" stroke-width="2"/>
                    <ellipse cx="50" cy="50" rx="46" ry="14" transform="rotate(-25 50 50)" stroke="#facc15" stroke-width="2.5" stroke-linecap="round"/>
                    <circle cx="20" cy="24" r="2" fill="#fde047"/>
                    <circle cx="85" cy="30" r="1.5" fill="white"/>
                </svg>
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center gap-2 bg-emerald-500/20 border border-emerald-400 text-emerald-300 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                        <span>SEDANG TINDAKAN / DILAYANI</span>
                    </span>
                    <span class="text-xs font-semibold text-slate-400">RUANG TINDAKAN 1</span>
                </div>

                <!-- Nomor Antrean Raksasa -->
                <div class="text-center my-10">
                    <span class="text-xs font-bold text-slate-400 tracking-widest uppercase block">NOMOR ANTREAN</span>
                    <div id="display-no-antrean" class="text-7xl sm:text-9xl font-black text-emerald-400 tracking-tight drop-shadow-[0_10px_20px_rgba(16,185,129,0.3)]">
                        {{ $sedangTindakan?->no_antrean ?? '-' }}
                    </div>
                    <div id="display-nama-anak" class="text-xl sm:text-3xl font-bold text-white mt-4">
                        {{ $sedangTindakan?->nama_anak ?? 'Belum ada antrean berjalan' }}
                    </div>
                    <div id="display-paket" class="text-sm font-semibold text-emerald-300 mt-1">
                        {{ $sedangTindakan?->paketSunat?->nama_paket ?? '' }}
                    </div>
                </div>
            </div>

            <!-- Dokter Sedang Melihat (Khusus Akun Dokter) -->
            @auth
                @if(auth()->user()->isMedis())
                <div class="bg-slate-950/70 backdrop-blur-md rounded-2xl p-4 border border-slate-800 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold">
                        <i class="fa-solid fa-eye"></i>
                    </div>
                    <span class="font-bold text-sm text-emerald-400">Dokter sedang melihat</span>
                </div>
                @endif
            @endauth
        </div>

        <!-- Right: Antrean Berikutnya & List Hari Ini -->
        <div class="lg:col-span-5 flex flex-col gap-6">
            
            <!-- Antrean Berikutnya Card -->
            <div class="bg-slate-900 rounded-3xl p-6 border border-slate-800 shadow-xl">
                <span class="text-xs font-bold text-teal-400 uppercase tracking-wider block">ANTREAN BERIKUTNYA (SIAP-SIAP)</span>
                <div class="flex items-center justify-between mt-3">
                    <div>
                        <div id="next-no-antrean" class="text-4xl sm:text-5xl font-black text-teal-300">
                            {{ $antreanBerikutnya?->no_antrean ?? '-' }}
                        </div>
                        <div id="next-nama-anak" class="text-base font-bold text-white mt-1">
                            {{ $antreanBerikutnya?->nama_anak ?? 'Menunggu pasien selanjutnya' }}
                        </div>
                        <span id="next-paket" class="text-xs text-slate-400">
                            {{ $antreanBerikutnya?->paketSunat?->nama_paket ?? '' }}
                        </span>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-teal-500/10 border border-teal-500/30 flex items-center justify-center text-teal-400 text-2xl">
                        <i class="fa-solid fa-user-clock"></i>
                    </div>
                </div>
            </div>

            <!-- Daftar Antrean Hari Ini -->
            <div class="bg-slate-900 rounded-3xl p-6 border border-slate-800 shadow-xl flex-1 flex flex-col">
                <div class="flex items-center justify-between pb-3 border-b border-slate-800 mb-3">
                    <h3 class="text-sm font-bold text-slate-300 uppercase tracking-wider">Daftar Antrean Hari Ini</h3>
                    <span class="text-xs text-emerald-400 font-semibold">{{ $daftarAntrean->count() }} Pasien Terdaftar</span>
                </div>

                <div class="space-y-2 flex-1 overflow-y-auto max-h-[320px] pr-1">
                    @forelse($daftarAntrean as $antri)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-950/60 border border-slate-800/80">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center font-black text-sm text-emerald-400 border border-slate-700">
                                    {{ $antri->no_antrean }}
                                </span>
                                <div>
                                    <h4 class="font-bold text-xs sm:text-sm text-white truncate max-w-[140px] sm:max-w-[180px]">{{ $antri->nama_anak }}</h4>
                                    <span class="text-[11px] text-slate-400 block truncate">{{ $antri->paketSunat->nama_paket ?? '-' }}</span>
                                </div>
                            </div>
                            <div>
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $antri->status == 'sedang_tindakan' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400' : ($antri->status == 'selesai' ? 'bg-teal-500/20 text-teal-300' : 'bg-slate-800 text-slate-300') }}">
                                    {{ $antri->status == 'sedang_tindakan' ? 'Sedang Tindakan' : ($antri->status == 'selesai' ? 'Selesai' : 'Menunggu') }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-xs text-slate-500">
                            Belum ada jadwal pasien khitan untuk hari ini.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </main>

    <!-- Bottom Ticker / Running Text -->
    <footer class="bg-emerald-950/90 border-t border-emerald-800/60 py-3 px-6 sm:px-10">
        <div class="flex items-center gap-4 text-xs sm:text-sm text-emerald-100">
            <span class="font-bold bg-emerald-600 px-3 py-1 rounded-full text-white text-xs shrink-0 uppercase tracking-wide">
                INFORMASI KLINIK
            </span>
            <div class="overflow-hidden whitespace-nowrap">
                <div class="inline-block animate-marquee pl-4">
                    Selamat datang di Rumah Sunat Elnara (Klinik El Medika Rajabasa Raya). Mohon keluarga pasien memperhatikan panggilan layar dan notifikasi WhatsApp. Pastikan ananda dalam kondisi nyaman sebelum memasuki ruang tindakan. Konsultasi CS / Dr. Mooy: 0857-8332-3019.
                </div>
            </div>
        </div>
    </footer>

    <!-- Real-time Polling & Live Clock Script -->
    <script>
        // Update Live Clock
        setInterval(() => {
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('live-clock').textContent = `${h}:${m}:${s} WIB`;
        }, 1000);

        // Auto Poll Realtime Queue every 5 seconds
        setInterval(async () => {
            try {
                const res = await fetch("{{ route('api.antrean.realtime') }}");
                if (res.ok) {
                    const data = await res.json();
                    
                    // Update sedang tindakan
                    if (data.sedang_tindakan) {
                        document.getElementById('display-no-antrean').textContent = data.sedang_tindakan.no_antrean;
                        document.getElementById('display-nama-anak').textContent = data.sedang_tindakan.nama_anak;
                        document.getElementById('display-paket').textContent = data.sedang_tindakan.paket_sunat ? data.sedang_tindakan.paket_sunat.nama_paket : '';
                        if (data.sedang_tindakan.dokter) {
                            document.getElementById('display-dokter').textContent = data.sedang_tindakan.dokter.nama;
                        }
                    } else {
                        document.getElementById('display-no-antrean').textContent = '-';
                        document.getElementById('display-nama-anak').textContent = 'Belum ada antrean berjalan';
                        document.getElementById('display-paket').textContent = '';
                    }

                    // Update antrean berikutnya
                    if (data.antrean_berikutnya) {
                        document.getElementById('next-no-antrean').textContent = data.antrean_berikutnya.no_antrean;
                        document.getElementById('next-nama-anak').textContent = data.antrean_berikutnya.nama_anak;
                    } else {
                        document.getElementById('next-no-antrean').textContent = '-';
                        document.getElementById('next-nama-anak').textContent = 'Tidak ada antrean berikutnya';
                    }
                }
            } catch (err) {
                console.error("Gagal sinkronisasi data antrean:", err);
            }
        }, 5000);
    </script>
</body>
</html>
