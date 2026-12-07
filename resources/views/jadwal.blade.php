@extends('layouts.app')

@section('title', 'Jadwal Praktik Dokter & Kuota Pelayanan - Rumah Sunat Elnara')

@section('content')
<style>
    @keyframes floatSlow {
        0%, 100% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(24px, -20px) scale(1.06); }
        66% { transform: translate(-18px, 16px) scale(0.96); }
    }
    @keyframes floatReverse {
        0%, 100% { transform: translate(0px, 0px) scale(1); }
        50% { transform: translate(-28px, -18px) scale(1.08); }
    }
    @keyframes driftIcon {
        0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 0.35; }
        50% { transform: translateY(-22px) rotate(8deg); opacity: 0.55; }
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-float-slow {
        animation: floatSlow 14s ease-in-out infinite;
    }
    .animate-float-reverse {
        animation: floatReverse 18s ease-in-out infinite;
    }
    .animate-drift {
        animation: driftIcon 9s ease-in-out infinite;
    }
    .animate-fade-up {
        animation: fadeInUp 0.7s ease-out both;
    }
</style>

<div class="relative overflow-hidden">
    <!-- Animated Background Blobs & Floating Medical Icons -->
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="animate-float-slow absolute -top-24 -left-24 w-96 h-96 rounded-full bg-emerald-200/40 blur-3xl"></div>
        <div class="animate-float-reverse absolute top-1/3 -right-28 w-[28rem] h-[28rem] rounded-full bg-sky-200/40 blur-3xl"></div>
        <div class="animate-float-slow absolute -bottom-24 left-1/3 w-80 h-80 rounded-full bg-teal-200/35 blur-3xl"></div>

        <!-- Floating Icons -->
        <i class="fa-solid fa-stethoscope animate-drift absolute top-28 left-[6%] text-6xl text-emerald-500/45"></i>
        <i class="fa-solid fa-heart-pulse animate-drift absolute top-56 right-[8%] text-6xl text-sky-500/45" style="animation-delay: 2s;"></i>
        <i class="fa-solid fa-shield-halved animate-drift absolute bottom-36 left-[10%] text-5xl text-teal-500/45" style="animation-delay: 4s;"></i>
        <i class="fa-solid fa-notes-medical animate-drift absolute bottom-24 right-[10%] text-6xl text-emerald-500/45" style="animation-delay: 1.5s;"></i>
    </div>

<div class="bg-gradient-to-b from-emerald-50/60 to-white/70 py-12 border-b border-slate-100 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900">Kenali Dokter Khitan Kami</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <!-- List Dokter & Jadwalnya -->
    <div class="space-y-12">
        @foreach($dokters as $dokter)
            <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-sm">
                <div class="flex flex-col sm:flex-row items-center sm:items-start justify-between pb-8 border-b border-slate-100 gap-6">
                    <div class="flex flex-col sm:flex-row items-center gap-5 text-center sm:text-left">
                        <img src="{{ $dokter->foto_url }}" alt="{{ $dokter->nama_lengkap }}" class="w-32 sm:w-36 rounded-2xl object-cover object-top shadow-md border-2 border-emerald-100" style="aspect-ratio: 796 / 1024;">
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">{{ $dokter->nama_lengkap }}</h2>
                            <p class="text-xs text-slate-500 font-mono mt-0.5">{{ $dokter->sip ?? 'SIP Resmi Terdaftar Dinas Kesehatan' }}</p>
                            <p class="text-xs text-slate-600 mt-2 max-w-xl">{{ $dokter->biografi }}</p>
                        </div>
                    </div>
                </div>



                <!-- Lokasi & Jadwal Praktik + Kontak Resmi & Media Sosial -->
                <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Lokasi & Jadwal Praktik -->
                    <div class="bg-gradient-to-br from-slate-50 to-emerald-50/40 rounded-2xl p-6 border border-slate-200/80 space-y-4">
                        <h3 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-location-dot text-emerald-600"></i>
                            <span>Lokasi & Jadwal Praktik</span>
                        </h3>
                        <ul class="space-y-3 text-sm text-slate-600 leading-relaxed">
                            <li class="flex items-start gap-3">
                                <i class="fa-solid fa-clinic-medical text-emerald-600 mt-1 shrink-0"></i>
                                <div>
                                    <span class="font-bold text-slate-900">Alamat Klinik Utama:</span>
                                    Jl. H. Komarudin, Kampung Madiun (di samping Bakso Komar 2), Rajabasa Jaya, Kec. Rajabasa, Kota Bandar Lampung.
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fa-solid fa-house-medical text-sky-600 mt-1 shrink-0"></i>
                                <div>
                                    <span class="font-bold text-slate-900">Afiliasi Praktik Lain:</span>
                                    Tercatat sebagai dokter di Klinik Kosasih serta melayani kunjungan ke rumah (<em>home visit / homecare</em>) untuk area Bandar Lampung dan sekitarnya (termasuk Kedaton, Kemiling, dan Rajabasa).
                                </div>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fa-regular fa-clock text-amber-600 mt-1 shrink-0"></i>
                                <div>
                                    <span class="font-bold text-slate-900">Jam Operasional:</span>
                                    Buka setiap hari mulai pukul <strong>08.00 hingga 21.00 WIB</strong> (disarankan melakukan reservasi terlebih dahulu).
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Kontak Resmi & Media Sosial -->
                    <div class="bg-gradient-to-br from-slate-50 to-sky-50/40 rounded-2xl p-6 border border-slate-200/80 space-y-4">
                        <h3 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-address-book text-sky-600"></i>
                            <span>Kontak Resmi & Media Sosial</span>
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <a href="https://wa.me/6285783323019" target="_blank" class="flex items-center gap-3 p-3.5 rounded-xl bg-white border border-slate-200/80 hover:border-emerald-400 hover:shadow-sm transition group">
                                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-lg shrink-0 group-hover:scale-105 transition">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-[11px] font-bold text-slate-400 uppercase">WhatsApp / Konsultasi 1</div>
                                    <div class="text-sm font-bold text-slate-900 truncate">0857-8332-3019</div>
                                </div>
                            </a>
                            <a href="https://wa.me/6282373444480" target="_blank" class="flex items-center gap-3 p-3.5 rounded-xl bg-white border border-slate-200/80 hover:border-emerald-400 hover:shadow-sm transition group">
                                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-lg shrink-0 group-hover:scale-105 transition">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-[11px] font-bold text-slate-400 uppercase">WhatsApp / Konsultasi 2</div>
                                    <div class="text-sm font-bold text-slate-900 truncate">0823-7344-4480</div>
                                </div>
                            </a>
                            <a href="https://instagram.com/dr_mooy11" target="_blank" class="flex items-center gap-3 p-3.5 rounded-xl bg-white border border-slate-200/80 hover:border-pink-400 hover:shadow-sm transition group">
                                <div class="w-10 h-10 rounded-xl bg-pink-100 text-pink-600 flex items-center justify-center text-lg shrink-0 group-hover:scale-105 transition">
                                    <i class="fa-brands fa-instagram"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-[11px] font-bold text-slate-400 uppercase">Instagram</div>
                                    <div class="text-sm font-bold text-slate-900 truncate">@dr_mooy11</div>
                                </div>
                            </a>
                            <a href="https://www.tiktok.com/@dr.mooy.dokter.sunat" target="_blank" class="flex items-center gap-3 p-3.5 rounded-xl bg-white border border-slate-200/80 hover:border-slate-400 hover:shadow-sm transition group">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-800 flex items-center justify-center text-lg shrink-0 group-hover:scale-105 transition">
                                    <i class="fa-brands fa-tiktok"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-[11px] font-bold text-slate-400 uppercase">TikTok</div>
                                    <div class="text-sm font-bold text-slate-900 truncate">@dr.mooy.dokter.sunat</div>
                                </div>
                            </a>
                            <a href="https://www.facebook.com/RumahSunatelnara" target="_blank" class="sm:col-span-2 flex items-center gap-3 p-3.5 rounded-xl bg-white border border-slate-200/80 hover:border-blue-400 hover:shadow-sm transition group">
                                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-lg shrink-0 group-hover:scale-105 transition">
                                    <i class="fa-brands fa-facebook"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-[11px] font-bold text-slate-400 uppercase">Facebook</div>
                                    <div class="text-sm font-bold text-slate-900 truncate">RumahSunatelnara</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Informasi Petunjuk Kunjungan -->
    <div class="mt-16 bg-gradient-to-r from-emerald-600 to-teal-700 rounded-3xl p-8 sm:p-12 text-white">
        <div class="max-w-3xl">
            <h3 class="text-2xl font-bold">Panduan Menjelang Hari Tindakan Khitan</h3>
            <div class="mt-4 space-y-3 text-sm text-emerald-50">
                <p class="flex items-start gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-200 mt-1 shrink-0"></i>
                    <span><strong>Sarapan Ringan:</strong> Pastikan ananda sudah makan 1 jam sebelum sesi tindakan agar kondisi tubuh prima dan gula darah stabil.</span>
                </p>
                <p class="flex items-start gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-200 mt-1 shrink-0"></i>
                    <span><strong>Pakaian Longgar:</strong> Sebaiknya kenakan sarung, baju gamis/kaos longgar yang mudah dilepas dan nyaman.</span>
                </p>
                <p class="flex items-start gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-200 mt-1 shrink-0"></i>
                    <span><strong>Hadir Tepat Waktu:</strong> Cukup hadir 15 menit sebelum sesi untuk verifikasi administrasi dan tensi awal tanpa perlu mengantre dari subuh.</span>
                </p>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
