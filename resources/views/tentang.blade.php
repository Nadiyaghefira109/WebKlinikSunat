@extends('layouts.app')

@section('title', 'Tentang Kami - Rumah Sunat Elnara (Klinik El Medika)')

@section('content')
<div class="bg-gradient-to-b from-emerald-50/60 to-white py-12 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900">Rumah Sunat Elnara (Klinik El Medika)</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-16">
    <!-- Profil Cerita & Sejarah Singkat -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900">Pelopor Khitan Modern & Digital Terpadu di Bandar Lampung</h2>
            <p class="text-slate-600 text-sm sm:text-base mt-4 leading-relaxed">
                Rumah Sunat Elnara merupakan unit layanan khusus sirkumsisi yang bernaung di bawah **Klinik El Medika**. Didirikan dengan misi mengubah paradigma masyarakat bahwa sunat itu sakit, menakutkan, dan mengharuskan anak berbaring berhari-hari.
            </p>
            <p class="text-slate-600 text-sm sm:text-base mt-3 leading-relaxed">
                Melalui transformasi sistem informasi berbasis website ini, kami memadukan keunggulan klinis dengan kemudahan pelayanan digital—mulai dari pendaftaran daring tanpa antre kertas, pemantauan nomor antrean langsung, hingga notifikasi pengingat via WhatsApp Gateway.
            </p>

            <div class="grid grid-cols-2 gap-4 mt-6 pt-6 border-t border-slate-100">
                <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200">
                    <div class="text-2xl font-black text-emerald-700">100%</div>
                    <div class="text-xs text-slate-600 mt-0.5 font-medium">Standar Medis & Sterilitas Tinggi</div>
                </div>
                <div class="p-4 rounded-2xl bg-teal-50/60 border border-teal-200">
                    <div class="text-2xl font-black text-teal-700">Digital</div>
                    <div class="text-xs text-slate-600 mt-0.5 font-medium">Pendaftaran & Antrean Online</div>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="bg-gradient-to-tr from-emerald-600 to-teal-500 rounded-3xl p-8 sm:p-10 text-white shadow-2xl relative overflow-hidden">
                <div class="absolute -bottom-10 -right-10 w-48 h-48 bg-white/10 rounded-full blur-2xl"></div>
                
                <h3 class="text-2xl font-black mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-bullseye text-emerald-200"></i>
                    <span>Visi & Misi Klinik</span>
                </h3>

                <div class="space-y-6">
                    <div>
                        <h4 class="font-extrabold text-lg text-emerald-100 flex items-center gap-2">
                            <i class="fa-solid fa-star text-amber-300 text-sm"></i> Visi Kami:
                        </h4>
                        <p class="text-xs sm:text-sm text-white/90 mt-1 leading-relaxed">
                            "Menjadi pusat pelayanan sirkumsisi modern terkemuka di Provinsi Lampung yang mengedepankan keamanan medis, kenyamanan ramah anak, dan transparansi tata kelola pelayanan digital."
                        </p>
                    </div>

                    <div>
                        <h4 class="font-extrabold text-lg text-emerald-100 flex items-center gap-2">
                            <i class="fa-solid fa-list-check text-emerald-200 text-sm"></i> Misi Kami:
                        </h4>
                        <ul class="text-xs sm:text-sm text-white/90 mt-1 space-y-2">
                            <li class="flex items-start gap-2">
                                <i class="fa-solid fa-check text-emerald-200 mt-1 shrink-0"></i>
                                <span>Menyediakan metode sunat termutakhir tanpa jarum suntik, tanpa jahit, dan pemulihan cepat.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fa-solid fa-check text-emerald-200 mt-1 shrink-0"></i>
                                <span>Menciptakan ruang tindakan yang bersahabat, atraktif, dan meminimalisir kecemasan emosional anak.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fa-solid fa-check text-emerald-200 mt-1 shrink-0"></i>
                                <span>Menerapkan sistem informasi klinik terintegrasi yang memudahkan akses masyarakat serta efisiensi manajemen.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fasilitas Klinik -->
    <div class="bg-slate-50 rounded-3xl p-8 sm:p-12 border border-slate-200">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Kenyamanan Pasien & Keluarga</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 text-center">
                <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl mb-3">
                    <i class="fa-solid fa-couch"></i>
                </div>
                <h4 class="font-bold text-slate-800 text-sm">Ruang Tunggu Ber-AC</h4>
                <p class="text-xs text-slate-500 mt-1">Dilengkapi TV layar antrean, Wi-Fi gratis, sofa empuk, dan water dispenser.</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 text-center">
                <div class="w-12 h-12 mx-auto rounded-xl bg-teal-100 text-teal-600 flex items-center justify-center text-xl mb-3">
                    <i class="fa-solid fa-masks-theater"></i>
                </div>
                <h4 class="font-bold text-slate-800 text-sm">Ruang Tindakan Tematik</h4>
                <p class="text-xs text-slate-500 mt-1">Didesain dengan wallpaper kartun ramah anak dan monitor pemutar animasi.</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 text-center">
                <div class="w-12 h-12 mx-auto rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center text-xl mb-3">
                    <i class="fa-solid fa-pump-medical"></i>
                </div>
                <h4 class="font-bold text-slate-800 text-sm">Alat Khitan Sekali Pakai</h4>
                <p class="text-xs text-slate-500 mt-1">Semua klem, jarum bius tekanan, dan pisau dipastikan baru dan dibuka di depan orang tua.</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 text-center">
                <div class="w-12 h-12 mx-auto rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl mb-3">
                    <i class="fa-solid fa-square-parking"></i>
                </div>
                <h4 class="font-bold text-slate-800 text-sm">Parkir Luas & Akses Mudah</h4>
                <p class="text-xs text-slate-500 mt-1">Berada di jalur protokol Kedaton yang mudah dijangkau dari seluruh penjuru kota.</p>
            </div>
        </div>
    </div>
</div>
@endsection
