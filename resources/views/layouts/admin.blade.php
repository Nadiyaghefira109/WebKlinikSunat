<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Pengelolaan') - Rumah Sunat Elnara</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-elnara.png') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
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
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-800 antialiased flex h-screen overflow-hidden">

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/50 z-20 lg:hidden hidden"></div>

    <!-- Sidebar Navigation -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-72 bg-slate-900 text-slate-200 flex flex-col transition-transform transform -translate-x-full lg:translate-x-0 lg:static lg:inset-0 shadow-xl shrink-0">
        <!-- Brand -->
        <div class="h-16 flex items-center px-4 border-b border-slate-800 bg-slate-950/50">
            <div class="flex items-center gap-2.5 min-w-0">
                <img src="{{ asset('images/logo-elnara.png') }}" 
                     alt="Logo Elnara" 
                     class="w-9 h-9 object-contain drop-shadow-md shrink-0">
                <div class="min-w-0">
                    <h1 class="text-xs font-bold text-white tracking-wide whitespace-nowrap">Rumah Sunat Elnara</h1>
                    <p class="text-[10px] text-emerald-400 font-semibold tracking-wider uppercase whitespace-nowrap">Klinik El Medika</p>
                </div>
            </div>
        </div>

        <!-- User Info in Sidebar -->
        <div class="p-4 mx-4 my-3 rounded-xl bg-slate-800/60 border border-slate-700/60 flex items-center gap-3">
            @if(auth()->user()->avatar_url)
                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-full object-cover object-top ring-2 ring-emerald-400/60 shrink-0">
            @else
                <div class="w-10 h-10 rounded-full bg-emerald-600 flex items-center justify-center text-white font-bold shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
            @endif
            <div class="overflow-hidden">
                <div class="font-bold text-sm text-white truncate">{{ auth()->user()->name ?? 'Pengguna' }}</div>
                <div class="flex items-center gap-1.5 mt-0.5">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span class="text-xs uppercase font-semibold text-emerald-300">
                        {{ auth()->user()->role ?? 'Admin' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Nav Items -->
        <div class="flex-1 overflow-y-auto px-3 py-2 space-y-1 text-[13px] font-medium whitespace-nowrap">
            @if(auth()->user()->isAdmin())
                @php
                    $pendingPendaftaranNavCount = \App\Models\Pendaftaran::where('status', 'pending')->count();
                @endphp
                <div class="text-[11px] uppercase tracking-wider text-slate-400 px-3 pt-2 pb-1 font-bold">Menu Administrasi</div>
                
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                    <span>Dashboard Admin</span>
                </a>

                <a href="{{ route('admin.pendaftaran.index') }}" class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.pendaftaran.index', 'admin.pendaftaran.show') ? 'bg-emerald-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-users-line w-5 text-center"></i>
                        <span>Pendaftaran Pasien</span>
                    </span>
                    <span id="sidebar-pending-badge" class="{{ $pendingPendaftaranNavCount > 0 ? '' : 'hidden' }} bg-amber-400 text-slate-950 text-[10px] font-black px-2 py-0.5 rounded-full">
                        {{ $pendingPendaftaranNavCount }}
                    </span>
                </a>

                <a href="{{ route('admin.pendaftaran.riwayat') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.pendaftaran.riwayat') ? 'bg-emerald-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-clock-rotate-left w-5 text-center"></i>
                    <span>Riwayat Pesanan Selesai</span>
                </a>

                <a href="{{ route('admin.paket.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.paket.*') ? 'bg-emerald-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-tags w-5 text-center"></i>
                    <span>Paket Sunat & Biaya</span>
                </a>

                <a href="{{ route('admin.dokter.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dokter.*') ? 'bg-emerald-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-user-doctor w-5 text-center"></i>
                    <span>Dokter & Tenaga Medis</span>
                </a>

                <a href="{{ route('admin.laporan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.laporan.*') ? 'bg-emerald-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-file-invoice-dollar w-5 text-center"></i>
                    <span>Rekap Laporan & Cetak</span>
                </a>

                <a href="{{ route('admin.poster.edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.poster.*') ? 'bg-emerald-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-image w-5 text-center"></i>
                    <span>Poster Website</span>
                </a>
            @endif

            @if(auth()->user()->isMedis() || auth()->user()->isAdmin())
                <div class="text-[11px] uppercase tracking-wider text-slate-400 px-3 pt-4 pb-1 font-bold">Pelayanan Medis</div>

                <a href="{{ route('medis.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('medis.dashboard') ? 'bg-teal-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-stethoscope w-5 text-center"></i>
                    <span>Dashboard Dokter</span>
                </a>
            @endif

            <div class="text-[11px] uppercase tracking-wider text-slate-400 px-3 pt-4 pb-1 font-bold">Akun & Pengaturan</div>
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('profile.*') ? 'bg-emerald-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-user-gear w-5 text-center text-emerald-400"></i>
                <span>Profil & Keamanan</span>
            </a>

            <div class="text-[11px] uppercase tracking-wider text-slate-400 px-3 pt-4 pb-1 font-bold">Lainnya</div>
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition">
                <i class="fa-solid fa-globe w-5 text-center"></i>
                <span>Lihat Website Publik</span>
            </a>
        </div>

        <!-- Footer / Logout -->
        <div class="p-4 border-t border-slate-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-rose-600/20 hover:bg-rose-600 text-rose-300 hover:text-white font-semibold py-2.5 px-4 rounded-xl transition text-sm">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Topbar -->
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 z-10">
            <div class="flex items-center gap-3">
                <button id="toggle-sidebar-btn" class="text-slate-600 hover:text-emerald-600 p-2 rounded-lg lg:hidden focus:outline-none">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-800">@yield('page-title', 'Dashboard')</h2>
                </div>
            </div>

            <div class="flex items-center gap-3 sm:gap-4">
                @if(auth()->user()->isAdmin())
                    @php
                        $notifPendaftarTerbaru = \App\Models\Pendaftaran::with('paketSunat')
                            ->orderBy('created_at', 'desc')
                            ->take(6)
                            ->get();
                        $notifPendingCount = $pendingPendaftaranNavCount ?? \App\Models\Pendaftaran::where('status', 'pending')->count();
                    @endphp
                    <div class="relative" id="admin-notif-wrapper">
                        <button type="button" id="admin-notif-btn" class="relative w-10 h-10 rounded-2xl bg-slate-50 hover:bg-amber-50 border border-slate-200 text-slate-600 hover:text-amber-600 flex items-center justify-center transition" title="Notifikasi Pendaftaran Pasien">
                            <i class="fa-solid fa-bell text-base"></i>
                            <span id="admin-notif-badge" class="{{ $notifPendingCount > 0 ? '' : 'hidden' }} absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 rounded-full bg-rose-500 text-white text-[10px] font-black flex items-center justify-center shadow-sm ring-2 ring-white">
                                {{ $notifPendingCount }}
                            </span>
                        </button>

                        <div id="admin-notif-dropdown" class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden z-50">
                            <div class="px-4 py-3 bg-slate-900 text-white flex items-center justify-between">
                                <div>
                                    <h4 class="text-xs font-extrabold uppercase tracking-wider">Notifikasi Pendaftar Masuk</h4>
                                    <p class="text-[11px] text-slate-300" id="admin-notif-subtitle">{{ $notifPendingCount }} menunggu verifikasi admin</p>
                                </div>
                                <span class="w-2.5 h-2.5 rounded-full {{ $notifPendingCount > 0 ? 'bg-amber-400 animate-pulse' : 'bg-emerald-400' }}" id="admin-notif-dot"></span>
                            </div>

                            <div id="admin-notif-list" class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                                @forelse($notifPendaftarTerbaru as $notifItem)
                                    <a href="{{ route('admin.pendaftaran.show', $notifItem->id) }}" class="block px-4 py-3 hover:bg-slate-50 transition">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-xs font-bold text-slate-900 truncate">{{ $notifItem->nama_anak }}</span>
                                            @if($notifItem->status === 'pending')
                                                <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase bg-amber-100 text-amber-800 border border-amber-200 shrink-0">Baru</span>
                                            @else
                                                <span class="text-[10px] text-slate-400 shrink-0">{{ $notifItem->created_at->format('d/m H:i') }}</span>
                                            @endif
                                        </div>
                                        <p class="text-[11px] text-slate-600 mt-0.5 truncate">
                                            Wali: {{ $notifItem->nama_orang_tua }} • {{ $notifItem->paketSunat->nama_paket ?? 'Paket Sunat' }}
                                        </p>
                                        <div class="flex items-center justify-between mt-1 text-[10px] text-slate-400 font-mono">
                                            <span>{{ $notifItem->no_pendaftaran }}</span>
                                            <span>{{ $notifItem->created_at->diffForHumans() }}</span>
                                        </div>
                                    </a>
                                @empty
                                    <div class="p-6 text-center text-xs text-slate-400">
                                        Belum ada pendaftaran masuk.
                                    </div>
                                @endforelse
                            </div>

                            <a href="{{ route('admin.pendaftaran.index') }}" class="block text-center py-2.5 bg-slate-50 hover:bg-slate-100 text-xs font-bold text-emerald-700 border-t border-slate-100 transition">
                                Kelola Semua Pendaftaran →
                            </a>
                        </div>
                    </div>
                @endif

                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 hover:bg-slate-50 p-1.5 sm:px-3 sm:py-2 rounded-2xl transition border border-transparent hover:border-slate-200 group" title="Kelola Profil & Kata Sandi Akun">
                    <div class="text-right hidden sm:block">
                        <div class="text-sm font-bold text-slate-800 group-hover:text-emerald-700 flex items-center justify-end gap-1.5 transition">
                            <span>{{ auth()->user()->name }}</span>
                            <i class="fa-solid fa-user-pen text-[11px] text-emerald-600"></i>
                        </div>
                        <div class="text-xs text-slate-400 capitalize">{{ auth()->user()->role }} • Profil & Sandi</div>
                    </div>
                    @if(auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-full object-cover object-top shadow-md shadow-emerald-600/20 ring-2 ring-emerald-200 group-hover:scale-105 transition shrink-0">
                    @else
                        <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-500 text-white font-black flex items-center justify-center shadow-md shadow-emerald-600/20 group-hover:scale-105 transition">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                </a>
            </div>
        </header>

        <!-- Body Scrollable Content -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
            <!-- Flash Message -->
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-xl shadow-sm flex items-start gap-3">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-xl mt-0.5"></i>
                    <div>
                        <h4 class="font-bold text-emerald-800 text-sm">Berhasil!</h4>
                        <p class="text-emerald-700 text-sm mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-xl shadow-sm flex items-start gap-3">
                    <i class="fa-solid fa-circle-xmark text-rose-500 text-xl mt-0.5"></i>
                    <div>
                        <h4 class="font-bold text-rose-800 text-sm">Gagal!</h4>
                        <p class="text-rose-700 text-sm mt-0.5">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-xl shadow-sm flex items-start gap-3">
                    <i class="fa-solid fa-circle-info text-blue-500 text-xl mt-0.5"></i>
                    <div>
                        <h4 class="font-bold text-blue-800 text-sm">Informasi</h4>
                        <p class="text-blue-700 text-sm mt-0.5">{{ session('info') }}</p>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        const toggleBtn = document.getElementById('toggle-sidebar-btn');

        if (toggleBtn && sidebar && backdrop) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
                backdrop.classList.toggle('hidden');
            });

            backdrop.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            });
        }
    </script>
    @if(auth()->user()->isAdmin())
        <!-- Live Toast Notifikasi Pendaftaran Baru -->
        <div id="admin-live-toast" class="hidden fixed bottom-5 right-5 z-50 max-w-sm w-full bg-slate-900 text-white rounded-2xl shadow-2xl border border-emerald-500/40 p-4 transition">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-400 text-slate-950 flex items-center justify-center text-lg shrink-0 animate-bounce">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black uppercase tracking-wider text-amber-300">Pendaftar Baru Masuk!</span>
                        <button type="button" id="admin-live-toast-close" class="text-slate-400 hover:text-white text-xs">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <p id="admin-live-toast-msg" class="text-xs font-bold text-white mt-1 leading-snug"></p>
                    <div class="mt-2.5 flex items-center gap-2">
                        <a id="admin-live-toast-link" href="{{ route('admin.pendaftaran.index') }}" class="inline-flex items-center gap-1 bg-emerald-500 hover:bg-emerald-600 text-white text-[11px] font-bold px-3 py-1.5 rounded-lg transition">
                            <span>Lihat Detail</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <script>
            (function () {
                const notifBtn = document.getElementById('admin-notif-btn');
                const notifDropdown = document.getElementById('admin-notif-dropdown');
                const notifBadge = document.getElementById('admin-notif-badge');
                const sidebarBadge = document.getElementById('sidebar-pending-badge');
                const notifSubtitle = document.getElementById('admin-notif-subtitle');
                const notifDot = document.getElementById('admin-notif-dot');
                const notifList = document.getElementById('admin-notif-list');
                const toastEl = document.getElementById('admin-live-toast');
                const toastMsg = document.getElementById('admin-live-toast-msg');
                const toastLink = document.getElementById('admin-live-toast-link');
                const toastClose = document.getElementById('admin-live-toast-close');

                if (notifBtn && notifDropdown) {
                    notifBtn.addEventListener('click', function (e) {
                        e.stopPropagation();
                        notifDropdown.classList.toggle('hidden');
                    });

                    document.addEventListener('click', function (e) {
                        if (!notifDropdown.contains(e.target) && !notifBtn.contains(e.target)) {
                            notifDropdown.classList.add('hidden');
                        }
                    });
                }

                if (toastClose && toastEl) {
                    toastClose.addEventListener('click', function () {
                        toastEl.classList.add('hidden');
                    });
                }

                const STORAGE_KEY = 'elnara_admin_last_reg_id';
                let initialized = false;
                let knownLatestId = parseInt(localStorage.getItem(STORAGE_KEY) || '0', 10) || 0;

                function escapeHtml(text) {
                    const div = document.createElement('div');
                    div.textContent = text == null ? '' : String(text);
                    return div.innerHTML;
                }

                function updateNotifUI(data) {
                    const pending = Number(data.pending_count || 0);

                    [notifBadge, sidebarBadge].forEach(function (el) {
                        if (!el) return;
                        el.textContent = pending;
                        el.classList.toggle('hidden', pending <= 0);
                    });

                    if (notifSubtitle) {
                        notifSubtitle.textContent = pending + ' menunggu verifikasi admin';
                    }

                    if (notifDot) {
                        notifDot.className = 'w-2.5 h-2.5 rounded-full ' + (pending > 0 ? 'bg-amber-400 animate-pulse' : 'bg-emerald-400');
                    }

                    if (notifList && Array.isArray(data.items)) {
                        if (data.items.length === 0) {
                            notifList.innerHTML = '<div class="p-6 text-center text-xs text-slate-400">Belum ada pendaftaran masuk.</div>';
                        } else {
                            notifList.innerHTML = data.items.map(function (item) {
                                const badgeHtml = item.is_baru
                                    ? '<span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase bg-amber-100 text-amber-800 border border-amber-200 shrink-0">Baru</span>'
                                    : '<span class="text-[10px] text-slate-400 shrink-0">' + escapeHtml(item.waktu) + '</span>';

                                return '<a href="' + escapeHtml(item.url) + '" class="block px-4 py-3 hover:bg-slate-50 transition">' +
                                    '<div class="flex items-center justify-between gap-2">' +
                                        '<span class="text-xs font-bold text-slate-900 truncate">' + escapeHtml(item.nama_anak) + '</span>' +
                                        badgeHtml +
                                    '</div>' +
                                    '<p class="text-[11px] text-slate-600 mt-0.5 truncate">Wali: ' + escapeHtml(item.nama_orang_tua) + ' • ' + escapeHtml(item.paket) + '</p>' +
                                    '<div class="flex items-center justify-between mt-1 text-[10px] text-slate-400 font-mono">' +
                                        '<span>' + escapeHtml(item.no_pendaftaran) + '</span>' +
                                        '<span>' + escapeHtml(item.created_human) + '</span>' +
                                    '</div>' +
                                '</a>';
                            }).join('');
                        }
                    }
                }

                async function pollPendaftarBaru() {
                    try {
                        const res = await fetch('{{ route("admin.api.notifikasiPendaftar") }}', {
                            headers: { 'Accept': 'application/json' },
                            cache: 'no-store'
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        updateNotifUI(data);

                        const latestId = Number(data.latest_id || 0);
                        if (!initialized) {
                            initialized = true;
                            if (latestId > knownLatestId) {
                                knownLatestId = latestId;
                                localStorage.setItem(STORAGE_KEY, String(latestId));
                            }
                            return;
                        }

                        if (latestId > knownLatestId && Array.isArray(data.items) && data.items.length > 0) {
                            knownLatestId = latestId;
                            localStorage.setItem(STORAGE_KEY, String(latestId));
                            const newest = data.items[0];

                            if (toastEl && toastMsg && toastLink) {
                                toastMsg.textContent = newest.nama_anak + ' (' + newest.no_pendaftaran + ') — ' + newest.paket;
                                toastLink.href = newest.url;
                                toastEl.classList.remove('hidden');
                            }

                            window.dispatchEvent(new CustomEvent('elnara:pendaftar-baru', { detail: data }));
                        }
                    } catch (_) {}
                }

                pollPendaftarBaru();
                setInterval(pollPendaftarBaru, 10000);
            })();
        </script>
    @endif
    @stack('scripts')
</body>
</html>
