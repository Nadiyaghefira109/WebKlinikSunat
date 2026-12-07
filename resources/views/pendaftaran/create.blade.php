@extends('layouts.app')

@section('title', 'Formulir Pendaftaran Sunat Online - Rumah Sunat Elnara')

@section('content')
<div class="bg-gradient-to-b from-emerald-50/70 via-white to-slate-50 py-10 border-b border-slate-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900">Formulir Pendaftaran Khitan Online</h1>
        <p class="text-slate-600 text-sm sm:text-base mt-2">
            Silakan lengkapi formulir di bawah ini dengan data yang benar. Nomor antrean dan konfirmasi otomatis akan dikirimkan ke WhatsApp Anda.
        </p>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Validation Error Messages -->
    @if ($errors->any())
        <div class="mb-8 bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-2xl shadow-sm">
            <div class="flex items-start gap-3">
                <i class="fa-solid fa-circle-exclamation text-rose-500 text-xl mt-0.5"></i>
                <div>
                    <h4 class="font-bold text-rose-800 text-sm">Mohon perbaiki kesalahan berikut:</h4>
                    <ul class="list-disc list-inside text-xs text-rose-700 mt-1 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('pendaftaran.store') }}" method="POST" id="form-pendaftaran">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Form Fields -->
            <div class="lg:col-span-8 space-y-8">
                
                <!-- Section 1: Data Calon Pasien -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-base">
                            1
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Data Calon Pasien</h2>
                            <p class="text-xs text-slate-500">Informasi identitas pasien yang akan dikhitan</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Pasien <span class="text-rose-500">*</span></label>
                            <input type="text" name="nama_anak" value="{{ old('nama_anak') }}" placeholder="Contoh: Muhammad Rayhan Wijaya" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">NIK Pasien (Opsional)</label>
                            <input type="text" name="nik_anak" value="{{ old('nik_anak') }}" placeholder="16 Digit NIK di Kartu Keluarga" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <div class="sm:col-span-2 grid grid-cols-2 sm:grid-cols-3 gap-3.5">
                            <div class="col-span-2 sm:col-span-1">
                                <label for="usia_pasien" class="block text-xs font-bold text-slate-700 mb-1.5">Usia Pasien <span class="text-rose-500">*</span></label>
                                <select name="usia_pasien" id="usia_pasien" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-3 text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                                    <option value="" disabled {{ old('usia_pasien') ? '' : 'selected' }}>Pilih Usia</option>
                                    @for($bln = 1; $bln <= 11; $bln++)
                                        <option value="0-{{ $bln }}" {{ old('usia_pasien') === "0-{$bln}" ? 'selected' : '' }}>{{ $bln }} Bulan</option>
                                    @endfor
                                    @for($th = 1; $th <= 80; $th++)
                                        <option value="{{ $th }}-0" {{ old('usia_pasien') === "{$th}-0" ? 'selected' : '' }}>{{ $th }} Tahun</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-span-1">
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Berat Badan</label>
                                <div class="relative flex items-center">
                                    <input type="number" name="berat_badan" id="berat_badan" value="{{ old('berat_badan') }}" min="1" max="300" step="0.1" placeholder="24" class="w-full bg-slate-50 border border-slate-300 rounded-xl pl-3.5 pr-10 py-3 text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <span class="absolute right-3 text-xs font-bold text-slate-400 pointer-events-none">kg</span>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tinggi Badan</label>
                                <div class="relative flex items-center">
                                    <input type="number" name="tinggi_badan" id="tinggi_badan" value="{{ old('tinggi_badan') }}" min="30" max="250" step="0.1" placeholder="120" class="w-full bg-slate-50 border border-slate-300 rounded-xl pl-3.5 pr-10 py-3 text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <span class="absolute right-3 text-xs font-bold text-slate-400 pointer-events-none">cm</span>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="jenis_kelamin" value="Laki-laki">
                    </div>
                </div>

                <!-- Section 2: Data Orang Tua / Wali -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-600 flex items-center justify-center font-bold text-base">
                            2
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Data Orang Tua / Wali</h2>
                            <p class="text-xs text-slate-500">Untuk verifikasi dan penerimaan konfirmasi WhatsApp</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Ayah / Ibu / Wali <span class="text-rose-500">*</span></label>
                            <input type="text" name="nama_orang_tua" value="{{ old('nama_orang_tua') }}" placeholder="Contoh: Hendra Wijaya" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp Aktif <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 text-sm">
                                    <i class="fa-brands fa-whatsapp text-emerald-500"></i>
                                </span>
                                <input type="tel" name="no_whatsapp" value="{{ old('no_whatsapp') }}" placeholder="081234567890" class="w-full bg-slate-50 border border-slate-300 rounded-xl pl-10 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                            </div>
                            <span class="text-[11px] text-slate-500 mt-1 block">Tiket pendaftaran akan dikirim ke nomor ini</span>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Tempat Tinggal Lengkap <span class="text-rose-500">*</span></label>
                            <textarea name="alamat" rows="2" placeholder="Nama Jalan, No. Rumah, RT/RW, Kelurahan, Kecamatan, Kota" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required>{{ old('alamat') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Pilihan Paket Khitan & Praktisi (Didahulukan sebelum Lokasi Tindakan) -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center font-bold text-base">
                            3
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Pilihan Paket Khitan & Praktisi</h2>
                            <p class="text-xs text-slate-500">Pilih metode sunat modern sesuai kenyamanan ananda terlebih dahulu</p>
                        </div>
                    </div>

                    <!-- Paket Sunat Options Radio Cards -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-3">Pilih Paket Layanan: <span class="text-rose-500">*</span></label>
                        <div class="space-y-3">
                            @php
                                $selectedPaketObj = $pakets->firstWhere('id', old('paket_sunat_id', $selectedPaketId)) ?? $pakets->first();
                                $initialSupportsHomeCare = $selectedPaketObj && $selectedPaketObj->supportsHomeCare();
                            @endphp
                            @foreach($pakets as $paket)
                                @php
                                    $isSelectedPaket = (old('paket_sunat_id', $selectedPaketId) == $paket->id || (!old('paket_sunat_id') && !$selectedPaketId && $loop->first));
                                    $supportsHomeCare = $paket->supportsHomeCare();
                                @endphp
                                <label class="paket-card relative flex items-start gap-4 p-4 rounded-2xl border-2 cursor-pointer transition {{ $isSelectedPaket ? 'border-emerald-500 bg-emerald-50/40' : 'border-slate-200 hover:border-slate-300 bg-white' }}">
                                    <input type="radio"
                                           name="paket_sunat_id"
                                           value="{{ $paket->id }}"
                                           data-nama="{{ $paket->nama_paket }}"
                                           data-harga="{{ $paket->harga }}"
                                           data-formatted="{{ $paket->formatted_harga }}"
                                           data-supports-homecare="{{ $supportsHomeCare ? '1' : '0' }}"
                                           {{ $isSelectedPaket ? 'checked' : '' }}
                                           class="mt-1 text-emerald-600 focus:ring-emerald-500 radio-paket">
                                    <div class="flex-1">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="font-extrabold text-slate-900 text-sm sm:text-base">{{ $paket->nama_paket }}</span>
                                            <span class="font-black text-emerald-700 text-base">{{ $paket->formatted_harga }}</span>
                                        </div>
                                        <div class="text-xs font-semibold text-emerald-600 mt-0.5">{{ $paket->metode }} ({{ $paket->kategori_usia }})</div>
                                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $paket->deskripsi }}</p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Dokter Praktisi Khitan -->
                    @php $dokterUtama = $dokters->first(); @endphp
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Dokter Praktisi Khitan</label>
                        <input type="hidden" name="dokter_id" value="{{ $dokterUtama?->id }}">
                        <div class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold text-slate-800 flex items-center gap-2">
                            <i class="fa-solid fa-user-doctor text-emerald-600"></i>
                            <span>{{ $dokterUtama ? $dokterUtama->nama_lengkap . ' (' . $dokterUtama->spesialisasi . ')' : 'Dokter Jaga Klinik El Medika' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Pilihan Lokasi Tindakan Sunat (Tepat di bawah Pilihan Paket) -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-base">
                            4
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Pilihan Lokasi Tindakan Sunat</h2>
                            <p class="text-xs text-slate-500" id="lokasi-section-subtitle">
                                {{ $initialSupportsHomeCare ? 'Pilih apakah pasien dikhitan di klinik atau tim dokter dipanggil ke rumah (Home Care)' : 'Paket yang dipilih dilaksanakan langsung di Klinik Elnara (Klinik El Medika)' }}
                            </p>
                        </div>
                    </div>

                    @php
                        $initialLokasi = $initialSupportsHomeCare ? old('lokasi_pelayanan', 'klinik') : 'klinik';
                    @endphp
                    <div id="lokasi-options-grid" class="grid grid-cols-1 {{ $initialSupportsHomeCare ? 'sm:grid-cols-2' : '' }} gap-4">
                        <!-- Option 1: Di Klinik -->
                        <label class="relative flex items-start gap-3.5 p-4 sm:p-5 rounded-2xl border-2 cursor-pointer transition lokasi-card border-emerald-500 bg-emerald-50/40" id="card-lokasi-klinik">
                            <input type="radio" name="lokasi_pelayanan" value="klinik" {{ $initialLokasi == 'klinik' ? 'checked' : '' }} class="mt-1 text-emerald-600 focus:ring-emerald-500 radio-lokasi">
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs">
                                        <i class="fa-solid fa-hospital"></i>
                                    </span>
                                    <span class="text-sm font-black text-slate-900">Di Klinik Elnara</span>
                                </div>
                                <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                                    Pasien datang ke Rumah Sunat Elnara (Klinik El Medika). Ruang tindakan steril, ruang tunggu ber-AC, dan antrean layar TV.
                                </p>
                                <span class="inline-block mt-3 px-2.5 py-1 rounded-md bg-emerald-100/70 text-emerald-800 text-[11px] font-bold">
                                    ✓ Bayar di Kasir Klinik / Online
                                </span>
                            </div>
                        </label>

                        <!-- Option 2: Panggilan ke Rumah (Hanya tampil saat pilih Paket Khusus) -->
                        <label class="{{ $initialSupportsHomeCare ? '' : 'hidden' }} relative flex items-start gap-3.5 p-4 sm:p-5 rounded-2xl border-2 cursor-pointer transition lokasi-card border-slate-200 hover:border-slate-300 bg-white" id="card-lokasi-rumah">
                            <input type="radio" name="lokasi_pelayanan" value="rumah" {{ $initialLokasi == 'rumah' ? 'checked' : '' }} class="mt-1 text-emerald-600 focus:ring-emerald-500 radio-lokasi">
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs">
                                        <i class="fa-solid fa-house-medical"></i>
                                    </span>
                                    <span class="text-sm font-black text-slate-900">Panggilan ke Rumah (Home Care)</span>
                                </div>
                                <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                                    Dokter dan asisten medis datang langsung ke rumah Anda dengan perlengkapan steril. Pasien lebih tenang dan nyaman di rumah.
                                </p>
                                <span class="inline-block mt-3 px-2.5 py-1 rounded-md bg-indigo-100/70 text-indigo-800 text-[11px] font-bold">
                                    ✓ Lokasi Shareloc via WhatsApp Admin
                                </span>
                            </div>
                        </label>
                    </div>



                    <!-- Patokan / Petunjuk Alamat (Tampil dinamis jika pilih Di Rumah) -->
                    <div id="box-patokan-lokasi" class="{{ $initialLokasi == 'rumah' ? '' : 'hidden' }} p-4 rounded-2xl bg-indigo-50/70 border border-indigo-200 space-y-2">
                        <label class="block text-xs font-bold text-indigo-900">
                            <i class="fa-solid fa-map-pin text-indigo-600 mr-1"></i>
                            Patokan Lokasi / Petunjuk Arah Rumah (Untuk Kunjungan Dokter)
                        </label>
                        <input type="text" name="patokan_lokasi" id="input_patokan_lokasi" value="{{ old('patokan_lokasi') }}" placeholder="Contoh: Depan Masjid Al-Muhajirin / Masuk gang samping Alfamart rumah pagar hijau" class="w-full bg-white border border-indigo-300 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <p class="text-[11px] text-indigo-700 leading-relaxed">
                            ðŸ“ <strong>Share-Location (Sherlok) via WhatsApp:</strong> Silakan kirimkan titik lokasi (shareloc) rumah Anda langsung ke WhatsApp Admin setelah pendaftaran agar tim dokter dapat menuju lokasi tepat waktu.
                        </p>
                    </div>
                </div>

                <!-- Section 5: Jadwal Kunjungan & Sesi -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-base">
                            5
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Rencana Jadwal Tindakan</h2>
                            <p class="text-xs text-slate-500">Tentukan tanggal rencana tindakan (maksimal 7 pasien per hari)</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Rencana Tindakan <span class="text-rose-500">*</span></label>
                        <input type="text" name="tanggal_tindakan" id="tanggal_tindakan" value="{{ old('tanggal_tindakan', date('Y-m-d')) }}" placeholder="Pilih tanggal tindakan" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required readonly>
                        <input type="hidden" name="sesi_waktu" id="sesi_waktu" value="Sesi Harian">
                        <p class="text-[11px] text-slate-400 mt-1"><span class="inline-block w-2.5 h-2.5 rounded-full bg-rose-500 mr-1 align-middle"></span>Tanggal bertanda merah menandakan klinik libur / dokter berhalangan.</p>
                    </div>

                    <!-- Notifikasi Tanggal Libur Klinik / Dokter -->
                    <div id="hari-libur-alert" class="hidden p-4 rounded-2xl bg-amber-50 border border-amber-300 text-amber-900 flex items-start gap-3">
                        <i class="fa-solid fa-calendar-xmark text-amber-600 text-lg mt-0.5 shrink-0"></i>
                        <div class="text-xs leading-relaxed">
                            <p class="font-extrabold text-amber-950 mb-0.5">Klinik Libur / Dokter Berhalangan</p>
                            <p id="hari-libur-msg">Maaf, tanggal yang Anda pilih ditandai sebagai hari libur. Silakan pilih tanggal lain.</p>
                        </div>
                    </div>

                    <!-- Notifikasi Kuota Harian Penuh (Maks 7 Pasien/Hari) -->
                    <div id="kuota-penuh-alert" class="hidden p-4 rounded-2xl bg-rose-50 border border-rose-300 text-rose-900 flex items-start gap-3">
                        <i class="fa-solid fa-circle-exclamation text-rose-600 text-lg mt-0.5 shrink-0"></i>
                        <div class="text-xs leading-relaxed">
                            <p class="font-extrabold text-rose-950 mb-0.5">Kuota Pasien Sudah Penuh (7/7 Pasien)</p>
                            <p>Maaf, jadwal dokter pada tanggal yang dipilih sudah penuh. Silakan lakukan booking di hari esok atau pilih tanggal lain.</p>
                        </div>
                    </div>
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
                    <style>
                        .flatpickr-day.libur-klinik {
                            background: #ef4444 !important;
                            color: #ffffff !important;
                            border-color: #ef4444 !important;
                            font-weight: 700;
                            opacity: 0.9 !important;
                        }
                    </style>
                    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
                    <script>
                        (function () {
                            const fullDates = @json($kuotaPenuhDates ?? []);
                            const holidayMap = @json($hariLiburMap ?? []);
                            const holidayDates = Object.keys(holidayMap);
                            const dateInput = document.getElementById('tanggal_tindakan');
                            const alertBox = document.getElementById('kuota-penuh-alert');
                            const holidayBox = document.getElementById('hari-libur-alert');
                            const holidayMsg = document.getElementById('hari-libur-msg');

                            function checkFullDate() {
                                if (!dateInput) return;
                                const val = dateInput.value;

                                if (holidayBox) {
                                    if (Object.prototype.hasOwnProperty.call(holidayMap, val)) {
                                        if (holidayMsg) {
                                            holidayMsg.textContent = 'Maaf, tidak dapat booking pada tanggal ini (' + holidayMap[val] + '). Silakan pilih tanggal lain.';
                                        }
                                        holidayBox.classList.remove('hidden');
                                    } else {
                                        holidayBox.classList.add('hidden');
                                    }
                                }

                                if (alertBox) {
                                    if (fullDates.includes(val)) {
                                        alertBox.classList.remove('hidden');
                                    } else {
                                        alertBox.classList.add('hidden');
                                    }
                                }
                            }

                            if (dateInput && typeof flatpickr !== 'undefined') {
                                flatpickr(dateInput, {
                                    dateFormat: 'Y-m-d',
                                    minDate: 'today',
                                    disable: holidayDates,
                                    onDayCreate: function (dObj, dStr, fp, dayElem) {
                                        const d = dayElem.dateObj;
                                        const ymd = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
                                        if (holidayDates.includes(ymd)) {
                                            dayElem.classList.add('libur-klinik');
                                            dayElem.title = holidayMap[ymd] || 'Klinik Libur';
                                        }
                                    },
                                    onChange: checkFullDate
                                });
                            }

                            if (dateInput) {
                                dateInput.addEventListener('change', checkFullDate);
                                checkFullDate();
                            }
                        })();
                    </script>

                    <!-- Notifikasi Bentrok Jadwal Home Care -->
                    <div id="homecare-alert-box" class="hidden p-4 rounded-2xl bg-amber-50 border border-amber-300 text-amber-900 flex items-start gap-3">
                        <i class="fa-solid fa-triangle-exclamation text-amber-600 text-lg mt-0.5 shrink-0"></i>
                        <div class="text-xs leading-relaxed">
                            <p class="font-extrabold text-amber-950 mb-0.5">Jadwal Home Care Tidak Tersedia pada Sesi Ini</p>
                            <p id="homecare-alert-msg">Maaf, pendaftaran Home Care tidak bisa dilakukan pada jam tersebut. Disarankan untuk memilih rentang waktu atau tanggal lain dikarenakan dokter sedang menangani pasien lain.</p>
                        </div>
                    </div>
                </div>

                <!-- Section 6: Riwayat Kesehatan / Catatan Alergi -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-base">
                            6
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Skrining Kesehatan Pasien (Opsional)</h2>
                            <p class="text-xs text-slate-500">Bantu tim dokter kami mempersiapkan penanganan terbaik</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Riwayat Alergi / Kondisi Khusus</label>
                        <textarea name="catatan_kesehatan" rows="3" placeholder="Contoh: Ada alergi obat antibiotik penisilin / anak grogi dan takut / kondisi anak agak gemuk" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('catatan_kesehatan') }}</textarea>
                    </div>

                </div>

            </div>

            <!-- Right Sticky Summary Box -->
            <div class="lg:col-span-4 sticky top-28 space-y-6">
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-lg">
                    <h3 class="font-extrabold text-slate-900 text-base pb-3 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-receipt text-emerald-600"></i>
                        <span>Ringkasan Registrasi</span>
                    </h3>

                    <div class="py-4 space-y-3 text-xs sm:text-sm">
                        <div class="flex justify-between items-start">
                            <span class="text-slate-500">Paket Khitan:</span>
                            <span class="font-bold text-slate-800 text-right" id="summary-paket">-</span>
                        </div>
                        <div class="flex justify-between items-start">
                            <span class="text-slate-500">Estimasi Biaya:</span>
                            <span class="font-extrabold text-emerald-600 text-base text-right" id="summary-harga">-</span>
                        </div>
                        <div class="flex justify-between items-start pt-2 border-t border-slate-100">
                            <span class="text-slate-500">Lokasi Layanan:</span>
                            <span class="font-bold text-indigo-700 text-right text-xs" id="summary-lokasi">Di Klinik Elnara</span>
                        </div>
                        <div class="flex justify-between items-start pt-2 border-t border-slate-100">
                            <span class="text-slate-500">Metode Bayar:</span>
                            <span class="font-bold text-sky-700 text-right text-xs" id="summary-metode">SeaBank (901814432242)</span>
                        </div>
                        <div class="flex justify-between items-start pt-2 border-t border-slate-100">
                            <span class="text-slate-500">Fasilitas Termasuk:</span>
                            <span class="text-xs text-slate-700 text-right font-medium">Bius Bebas Jarum + Obat + Kontrol</span>
                        </div>
                    </div>

                    <div class="bg-emerald-50 rounded-2xl p-4 border border-emerald-200 text-xs text-emerald-900 space-y-1 mb-6">
                        <div class="font-bold flex items-center gap-1.5 text-emerald-950">
                            <i class="fa-brands fa-whatsapp text-emerald-600 text-base"></i> Konfirmasi Cepat via WhatsApp
                        </div>
                        <p class="leading-relaxed text-slate-600">
                            Setelah mendaftar, tiket antrean langsung terbit dan Anda langsung diarahkan ke WhatsApp Admin Klinik untuk konfirmasi jadwal & pembayaran.
                        </p>
                    </div>

                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold py-4 px-6 rounded-2xl shadow-xl shadow-emerald-600/30 transition transform hover:-translate-y-0.5 text-base">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                        <span>Buat Pesanan</span>
                    </button>

                    <p class="text-[11px] text-slate-400 text-center mt-3">
                        Dengan mendaftar, Anda menyetujui ketentuan pelayanan di Rumah Sunat Elnara (Klinik El Medika).
                    </p>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Helper Salin Nomor Rekening / E-Wallet ke Clipboard
    window.copyRek = function(text, btn, e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(() => {
                showCopiedFeedback(btn);
            }).catch(() => {
                fallbackCopy(text, btn);
            });
        } else {
            fallbackCopy(text, btn);
        }
    };

    function fallbackCopy(text, btn) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        try {
            document.execCommand('copy');
            showCopiedFeedback(btn);
        } catch (err) {}
        document.body.removeChild(textarea);
    }

    function showCopiedFeedback(btn) {
        if (!btn) return;
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-check text-emerald-600 text-[11px]"></i>';
        setTimeout(() => {
            btn.innerHTML = originalHtml;
        }, 2000);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const radios = document.querySelectorAll('.radio-paket');
        const summaryPaket = document.getElementById('summary-paket');
        const summaryHarga = document.getElementById('summary-harga');
        const sectionPembayaran = document.getElementById('section-metode-pembayaran');

        const tabBtns = document.querySelectorAll('.pay-tab-btn');
        const panels = {
            va: document.getElementById('panel-va'),
            qris: document.getElementById('panel-qris'),
            cod: document.getElementById('panel-cod')
        };
        const hiddenMethod = document.getElementById('selected_payment_method');
        const hiddenChannel = document.getElementById('selected_channel_code');
        const hiddenMetode = document.getElementById('selected_metode_pembayaran');
        const summaryMetode = document.getElementById('summary-metode');
        const channelCards = document.querySelectorAll('.pay-channel-card');

        const radioLokasi = document.querySelectorAll('.radio-lokasi');
        const lokasiGrid = document.getElementById('lokasi-options-grid');
        const infoKlinikOnly = document.getElementById('info-klinik-only');
        const lokasiSubtitle = document.getElementById('lokasi-section-subtitle');
        const boxPatokan = document.getElementById('box-patokan-lokasi');
        const cardKlinik = document.getElementById('card-lokasi-klinik');
        const cardRumah = document.getElementById('card-lokasi-rumah');
        const tabCodText = document.getElementById('tab-cod-text');
        const tabCodIcon = document.getElementById('tab-cod-icon');
        const codTitle = document.getElementById('cod-title');
        const codDesc = document.getElementById('cod-desc');
        const codIcon = document.getElementById('cod-icon');
        const codRadio = document.getElementById('input-cod');
        const summaryLokasi = document.getElementById('summary-lokasi');

        function syncLokasiByPaket() {
            let supportsHomeCare = false;
            radios.forEach(radio => {
                const card = radio.closest('.paket-card');
                if (radio.checked) {
                    supportsHomeCare = radio.getAttribute('data-supports-homecare') === '1';
                    if (card) {
                        card.classList.add('border-emerald-500', 'bg-emerald-50/40');
                        card.classList.remove('border-slate-200', 'bg-white');
                    }
                } else if (card) {
                    card.classList.remove('border-emerald-500', 'bg-emerald-50/40');
                    card.classList.add('border-slate-200', 'bg-white');
                }
            });

            if (supportsHomeCare) {
                if (cardRumah) cardRumah.classList.remove('hidden');
                if (lokasiGrid) lokasiGrid.classList.add('sm:grid-cols-2');
                if (infoKlinikOnly) infoKlinikOnly.classList.add('hidden');
                if (lokasiSubtitle) {
                    lokasiSubtitle.textContent = 'Pilih apakah pasien dikhitan di klinik atau tim dokter dipanggil ke rumah (Home Care)';
                }
            } else {
                const klinikRadio = document.querySelector('input[name="lokasi_pelayanan"][value="klinik"]');
                if (klinikRadio) klinikRadio.checked = true;
                if (cardRumah) cardRumah.classList.add('hidden');
                if (lokasiGrid) lokasiGrid.classList.remove('sm:grid-cols-2');
                if (infoKlinikOnly) infoKlinikOnly.classList.remove('hidden');
                if (lokasiSubtitle) {
                    lokasiSubtitle.textContent = 'Paket yang dipilih dilaksanakan langsung di Klinik Elnara (Klinik El Medika)';
                }
            }

            updateLokasi();
        }

        function updateSummary() {
            radios.forEach(radio => {
                if (radio.checked) {
                    summaryPaket.textContent = radio.getAttribute('data-nama');
                    summaryHarga.textContent = radio.getAttribute('data-formatted');

                    const harga = parseInt(radio.getAttribute('data-harga') || '0', 10);
                    if (harga <= 0) {
                        if (sectionPembayaran) sectionPembayaran.classList.add('hidden');
                        if (hiddenMethod) hiddenMethod.value = 'cod';
                        if (hiddenChannel) hiddenChannel.value = 'COD';
                        if (hiddenMetode) hiddenMetode.value = 'Program Sosial (Gratis - Verifikasi Klinik)';
                        if (summaryMetode) summaryMetode.textContent = 'Gratis (Program Sosial)';
                    } else {
                        if (sectionPembayaran) sectionPembayaran.classList.remove('hidden');
                        const checkedChannel = document.querySelector('input[name="ui_channel"]:checked');
                        if (checkedChannel) {
                            if (hiddenMethod) hiddenMethod.value = checkedChannel.getAttribute('data-method') || 'virtual_account';
                            if (hiddenChannel) hiddenChannel.value = checkedChannel.value || 'SEABANK';
                            if (hiddenMetode) hiddenMetode.value = checkedChannel.getAttribute('data-label') || 'SeaBank Transfer';
                            if (summaryMetode) summaryMetode.textContent = checkedChannel.getAttribute('data-label') || 'SeaBank Transfer';
                        }
                    }
                }
            });
            syncLokasiByPaket();
        }

        radios.forEach(radio => {
            radio.addEventListener('change', updateSummary);
        });

        // Payment Category Tabs & Channel Card Switching

        tabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const cat = this.getAttribute('data-cat');

                tabBtns.forEach(b => {
                    b.classList.remove('bg-sky-50', 'text-sky-700', 'border-sky-400', 'shadow-sm');
                    b.classList.add('bg-white', 'text-slate-600', 'border-slate-200');
                });
                this.classList.remove('bg-white', 'text-slate-600', 'border-slate-200');
                this.classList.add('bg-sky-50', 'text-sky-700', 'border-sky-400', 'shadow-sm');

                Object.keys(panels).forEach(k => {
                    if (panels[k]) {
                        if (k === cat) {
                            panels[k].classList.remove('hidden');
                            const firstRadio = panels[k].querySelector('input[type="radio"]');
                            if (firstRadio) {
                                firstRadio.checked = true;
                                firstRadio.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                        } else {
                            panels[k].classList.add('hidden');
                        }
                    }
                });
            });
        });

        // -------------------------------------------------------------
        // Pilihan Lokasi Pelayanan (Di Klinik vs Panggilan ke Rumah)
        // -------------------------------------------------------------
        function updateLokasi() {
            let selectedLokasi = 'klinik';
            radioLokasi.forEach(r => {
                if (r.checked) selectedLokasi = r.value;
            });

            if (selectedLokasi === 'rumah') {
                if (cardRumah) {
                    cardRumah.classList.add('border-indigo-500', 'bg-indigo-50/40');
                    cardRumah.classList.remove('border-slate-200', 'bg-white');
                }
                if (cardKlinik) {
                    cardKlinik.classList.remove('border-emerald-500', 'bg-emerald-50/40');
                    cardKlinik.classList.add('border-slate-200', 'bg-white');
                }
                if (boxPatokan) boxPatokan.classList.remove('hidden');
                if (summaryLokasi) {
                    summaryLokasi.textContent = 'Panggilan ke Rumah (Home Care)';
                    summaryLokasi.className = 'font-bold text-indigo-700 text-right text-xs';
                }

                // Ubah Teks & Icon Tab COD
                if (tabCodText) tabCodText.textContent = 'Bayar di Rumah';
                if (tabCodIcon) tabCodIcon.className = 'fa-solid fa-house-user text-sm';

                // Ubah Konten Panel COD
                if (codTitle) codTitle.textContent = 'Bayar Tunai Langsung ke Dokter di Rumah (COD)';
                if (codDesc) codDesc.innerHTML = 'Status pesanan <em>unpaid (menunggu konfirmasi)</em>. Anda <strong>tidak perlu ke klinik</strong>; pembayaran tunai diserahkan langsung ke tim dokter/perawat setelah tindakan khitan selesai di rumah Anda.';
                if (codIcon) codIcon.className = 'fa-solid fa-house-medical';
                if (codRadio) codRadio.setAttribute('data-label', 'Bayar Tunai ke Dokter di Rumah (COD)');
            } else {
                if (cardKlinik) {
                    cardKlinik.classList.add('border-emerald-500', 'bg-emerald-50/40');
                    cardKlinik.classList.remove('border-slate-200', 'bg-white');
                }
                if (cardRumah) {
                    cardRumah.classList.remove('border-indigo-500', 'bg-indigo-50/40');
                    cardRumah.classList.add('border-slate-200', 'bg-white');
                }
                if (boxPatokan) boxPatokan.classList.add('hidden');
                if (summaryLokasi) {
                    summaryLokasi.textContent = 'Di Klinik Elnara';
                    summaryLokasi.className = 'font-bold text-emerald-700 text-right text-xs';
                }

                // Kembalikan Teks & Icon Tab COD
                if (tabCodText) tabCodText.textContent = 'Bayar di Kasir';
                if (tabCodIcon) tabCodIcon.className = 'fa-solid fa-hand-holding-dollar text-sm';

                // Kembalikan Konten Panel COD
                if (codTitle) codTitle.textContent = 'Bayar Saat Tindakan di Meja Kasir Klinik';
                if (codDesc) codDesc.innerHTML = 'Status pesanan <em>unpaid (menunggu konfirmasi)</em>. Pembayaran dilakukan secara langsung di meja kasir klinik saat hari-H (Tunai, EDC Debit, atau QRIS fisik kasir).';
                if (codIcon) codIcon.className = 'fa-solid fa-hospital-user';
                if (codRadio) codRadio.setAttribute('data-label', 'Bayar di Kasir Klinik (COD)');
            }

            // Jika radio COD sedang aktif, sinkronkan labelnya
            if (codRadio && codRadio.checked) {
                const label = codRadio.getAttribute('data-label');
                if (hiddenMetode) hiddenMetode.value = label;
                if (summaryMetode) summaryMetode.textContent = label;
            }
        }

        radioLokasi.forEach(r => r.addEventListener('change', updateLokasi));
        updateSummary();

        document.querySelectorAll('input[name="ui_channel"]').forEach(radio => {
            radio.addEventListener('change', function() {
                if (!this.checked) return;

                const method = this.getAttribute('data-method');
                const channel = this.value;
                const label = this.getAttribute('data-label');

                if (hiddenMethod) hiddenMethod.value = method;
                if (hiddenChannel) hiddenChannel.value = channel;
                if (hiddenMetode) hiddenMetode.value = label;
                if (summaryMetode) summaryMetode.textContent = label;

                channelCards.forEach(card => {
                    const r = card.querySelector('input[type="radio"]');
                    const icon = card.querySelector('.fa-circle-check, .fa-circle');
                    if (r && r.checked) {
                        card.classList.add('border-sky-500', 'bg-sky-50/50');
                        card.classList.remove('border-slate-200', 'bg-white');
                        if (icon) {
                            icon.className = 'fa-solid fa-circle-check text-sky-600 text-sm';
                        }
                    } else {
                        card.classList.remove('border-sky-500', 'bg-sky-50/50');
                        card.classList.add('border-slate-200', 'bg-white');
                        if (icon) {
                            icon.className = 'fa-regular fa-circle text-slate-300 text-sm';
                        }
                    }
                });
            });
        });

        // =========================================================
        // AUTO-SAVE & AUTO-RESTORE DRAFT FORM PENDAFTARAN (localStorage)
        // =========================================================
        const draftKey = 'elnara_pendaftaran_draft_v1';
        const formPendaftaran = document.getElementById('form-pendaftaran');
        const hasValidationErrors = {{ $errors->any() ? 'true' : 'false' }};

        if (formPendaftaran) {
            function saveFormDraft() {
                const draft = {};
                const fields = formPendaftaran.querySelectorAll('input, textarea, select');
                fields.forEach(field => {
                    if (!field.name || field.name === '_token' || field.type === 'hidden') return;
                    if (field.type === 'radio') {
                        if (field.checked) {
                            draft[field.name] = field.value;
                        }
                    } else if (field.type === 'checkbox') {
                        draft[field.name] = field.checked;
                    } else {
                        draft[field.name] = field.value;
                    }
                });
                try {
                    localStorage.setItem(draftKey, JSON.stringify(draft));
                } catch (e) {}
            }

            function restoreFormDraft() {
                if (hasValidationErrors) return; // Pertahankan nilai Laravel old() jika validasi gagal
                try {
                    const raw = localStorage.getItem(draftKey);
                    if (!raw) return;
                    const draft = JSON.parse(raw);
                    if (!draft || typeof draft !== 'object') return;

                    Object.keys(draft).forEach(name => {
                        const val = draft[name];
                        const els = formPendaftaran.querySelectorAll('[name="' + name + '"]');
                        if (!els.length) return;

                        if (els[0].type === 'radio') {
                            els.forEach(r => {
                                if (r.value === String(val)) {
                                    r.checked = true;
                                    r.dispatchEvent(new Event('change', { bubbles: true }));
                                    if (name === 'ui_channel') {
                                        const method = r.getAttribute('data-method');
                                        const tabBtn = document.querySelector('.pay-tab-btn[data-tab="' + method + '"]');
                                        if (tabBtn) tabBtn.click();
                                    }
                                }
                            });
                        } else if (els[0].type === 'checkbox') {
                            els[0].checked = Boolean(val);
                        } else if (val !== undefined && val !== null && val !== '') {
                            els[0].value = val;
                        }
                    });
                } catch (e) {}
            }

            restoreFormDraft();
            updateSummary();

            formPendaftaran.addEventListener('input', saveFormDraft);
            formPendaftaran.addEventListener('change', saveFormDraft);

            // =========================================================
            // CEK KETERSEDIAAN JADWAL HOME CARE & CEGAH DOUBLE SUBMIT
            // =========================================================
            const tanggalEl = document.getElementById('tanggal_tindakan');
            const sesiEl = document.getElementById('sesi_waktu');
            const homecareAlertBox = document.getElementById('homecare-alert-box');
            const homecareAlertMsg = document.getElementById('homecare-alert-msg');
            const submitBtn = formPendaftaran.querySelector('button[type="submit"]');
            let homecareBlocked = false;

            async function checkHomecareAvailability() {
                let selectedLokasi = 'klinik';
                document.querySelectorAll('.radio-lokasi').forEach(r => {
                    if (r.checked) selectedLokasi = r.value;
                });

                if (selectedLokasi !== 'rumah' || !tanggalEl || !sesiEl) {
                    homecareBlocked = false;
                    if (homecareAlertBox) homecareAlertBox.classList.add('hidden');
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('opacity-60', 'cursor-not-allowed');
                    }
                    return;
                }

                try {
                    const params = new URLSearchParams({
                        lokasi_pelayanan: selectedLokasi,
                        tanggal_tindakan: tanggalEl.value,
                        sesi_waktu: sesiEl.value
                    });
                    const res = await fetch('{{ route("api.cek.homecare") }}?' + params.toString(), {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) return;
                    const data = await res.json();

                    if (data && data.available === false) {
                        homecareBlocked = true;
                        if (homecareAlertMsg && data.message) {
                            homecareAlertMsg.textContent = data.message;
                        }
                        if (homecareAlertBox) homecareAlertBox.classList.remove('hidden');
                        if (submitBtn) {
                            submitBtn.disabled = true;
                            submitBtn.classList.add('opacity-60', 'cursor-not-allowed');
                        }
                    } else {
                        homecareBlocked = false;
                        if (homecareAlertBox) homecareAlertBox.classList.add('hidden');
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.classList.remove('opacity-60', 'cursor-not-allowed');
                        }
                    }
                } catch (e) {}
            }

            document.querySelectorAll('.radio-lokasi').forEach(r => r.addEventListener('change', checkHomecareAvailability));
            radios.forEach(r => r.addEventListener('change', checkHomecareAvailability));
            if (tanggalEl) tanggalEl.addEventListener('change', checkHomecareAvailability);
            if (sesiEl) sesiEl.addEventListener('change', checkHomecareAvailability);
            checkHomecareAvailability();

            formPendaftaran.addEventListener('submit', function(e) {
                if (homecareBlocked) {
                    e.preventDefault();
                    if (homecareAlertBox) {
                        homecareAlertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    return;
                }
                if (submitBtn && !submitBtn.disabled) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-75', 'cursor-wait');
                    const spanEl = submitBtn.querySelector('span');
                    if (spanEl) spanEl.textContent = 'Memproses Pendaftaran...';
                }
            });
        }
    });
</script>
@endpush
