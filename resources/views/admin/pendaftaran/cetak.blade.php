<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Registrasi & Kwitansi - {{ $pendaftaran->no_pendaftaran }}</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        receipt: ['"Courier Prime"', 'monospace'],
                    },
                    colors: {
                        primary: {
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                        },
                        emerald: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                        },
                        teal: {
                            500: '#0284c7',
                            600: '#0369a1',
                        }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Courier+Prime:wght@700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-receipt { font-family: 'Courier Prime', monospace; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; background: white; }
            .print-container { border: none !important; box-shadow: none !important; padding: 0 !important; width: 100% !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="bg-slate-100 p-4 sm:p-8 text-slate-900">

    <!-- Action Bar -->
    <div class="max-w-3xl mx-auto mb-6 flex items-center justify-between no-print">
        <a href="{{ route('admin.pendaftaran.show', $pendaftaran->id) }}" class="text-xs font-bold text-slate-600 hover:text-emerald-600">
            &larr; Kembali ke Detail Pasien
        </a>
        <button onclick="window.print()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-md">
            Cetak Dokumen Sekarang (Ctrl + P)
        </button>
    </div>

    <!-- Official Printable Sheet -->
    <div class="print-container max-w-3xl mx-auto bg-white p-8 sm:p-12 rounded-3xl border border-slate-200 shadow-xl">
        
        <!-- Header Kop Klinik -->
        <div class="flex items-center justify-between pb-6 border-b-2 border-slate-900 gap-4">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/logo-elnara.png') }}" 
                     alt="Logo Elnara" 
                     class="w-16 h-16 object-contain">
                <div>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900">RUMAH SUNAT ELNARA</h1>
                    <h2 class="text-sm font-bold text-emerald-800 uppercase tracking-widest">KLINIK EL MEDIKA RAJABASA RAYA</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Rajabasa Raya, Kota Bandar Lampung | WA: 0857-8332-3019 (Halodr Mooy)</p>
                </div>
            </div>
            <div class="text-right">
                <span class="text-xs font-bold uppercase text-slate-400 block">NO. PENDAFTARAN</span>
                <span class="text-base font-mono font-bold text-slate-900">{{ $pendaftaran->no_pendaftaran }}</span>
                <div class="mt-1">
                    @if($pendaftaran->isHomeCare())
                        <span class="text-xs font-extrabold bg-blue-100 text-blue-800 px-3 py-0.5 rounded-full border border-blue-300">
                            Layanan: Home Care
                        </span>
                    @else
                        <span class="text-xs font-extrabold bg-emerald-100 text-emerald-800 px-3 py-0.5 rounded-full border border-emerald-300">
                            Antrean: {{ $pendaftaran->no_antrean }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="py-4 text-center">
            <h3 class="text-base font-extrabold uppercase tracking-wider text-slate-900 underline">LEMBAR REGISTRASI & BUKTI PELAYANAN SIRKUMSISI</h3>
        </div>

        <!-- Data Pasien -->
        <div class="space-y-4 text-xs sm:text-sm">
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                <h4 class="font-bold text-slate-800 uppercase tracking-wider text-xs mb-3 border-b border-slate-200 pb-1">I. Data Calon Pasien</h4>
                <div class="grid grid-cols-2 gap-y-2">
                    <div><span class="text-slate-500">Nama Lengkap Pasien:</span> <strong class="text-slate-900">{{ $pendaftaran->nama_anak }}</strong></div>
                    <div><span class="text-slate-500">Usia:</span> <span class="text-slate-800 font-semibold">{{ $pendaftaran->formatted_usia }}</span></div>
                    <div><span class="text-slate-500">Berat Badan:</span> <span class="text-slate-800 font-semibold">{{ $pendaftaran->berat_badan ? $pendaftaran->berat_badan . ' kg' : '-' }}</span></div>
                    <div><span class="text-slate-500">Tinggi Badan:</span> <span class="text-slate-800 font-semibold">{{ $pendaftaran->tinggi_badan ? $pendaftaran->tinggi_badan . ' cm' : '-' }}</span></div>
                    <div><span class="text-slate-500">Nama Orang Tua / Wali:</span> <span class="text-slate-800 font-semibold">{{ $pendaftaran->nama_orang_tua }}</span></div>
                    <div><span class="text-slate-500">No. WhatsApp:</span> <span class="text-slate-800 font-mono font-semibold">{{ $pendaftaran->no_whatsapp }}</span></div>
                    <div class="col-span-2"><span class="text-slate-500">Alamat Tempat Tinggal:</span> <span class="text-slate-800 font-semibold">{{ $pendaftaran->alamat }}</span></div>
                    @if($pendaftaran->catatan_kesehatan)
                        <div class="col-span-2 text-rose-700 bg-rose-50 p-2 rounded border border-rose-200 mt-1">
                            <strong>Catatan Alergi / Khusus:</strong> {{ $pendaftaran->catatan_kesehatan }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Detail Layanan & Kasir -->
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                <h4 class="font-bold text-slate-800 uppercase tracking-wider text-xs mb-3 border-b border-slate-200 pb-1">II. Rincian Paket & Jadwal Tindakan</h4>
                <div class="grid grid-cols-2 gap-y-2">
                    <div><span class="text-slate-500">Paket Sunat Dipilih:</span> <strong class="text-emerald-700">{{ $pendaftaran->paketSunat->nama_paket ?? '-' }}</strong></div>
                    <div><span class="text-slate-500">Metode Khitan:</span> <span class="text-slate-800 font-semibold">{{ $pendaftaran->paketSunat->metode ?? '-' }}</span></div>
                    <div><span class="text-slate-500">Tanggal Rencana Tindakan:</span> <strong class="text-slate-900">{{ $pendaftaran->tanggal_tindakan->translatedFormat('l, d F Y') }}</strong></div>
                    <div><span class="text-slate-500">Sesi Waktu:</span> <span class="text-slate-800 font-semibold">{{ $pendaftaran->sesi_waktu }}</span></div>
                    <div><span class="text-slate-500">Lokasi Pelayanan:</span> <strong class="{{ $pendaftaran->isHomeCare() ? 'text-blue-700' : 'text-slate-900' }}">{{ $pendaftaran->isHomeCare() ? 'Panggilan ke Rumah (Home Care)' : 'Di Klinik Elnara' }}</strong></div>
                    <div><span class="text-slate-500">Metode Bayar:</span> <span class="text-slate-800 font-semibold">{{ $pendaftaran->metode_pembayaran ?? 'COD' }}</span></div>
                    <div class="col-span-2"><span class="text-slate-500">Dokter Penanggung Jawab:</span> <span class="text-slate-800 font-semibold">{{ $pendaftaran->dokter ? $pendaftaran->dokter->nama_lengkap : 'Dokter Praktisi Rumah Sunat Elnara' }}</span></div>
                    @if($pendaftaran->isHomeCare() && $pendaftaran->patokan_lokasi)
                        <div class="col-span-2 bg-blue-50 p-2.5 rounded border border-blue-200 text-blue-900">
                            <strong>Patokan Alamat Rumah:</strong> {{ $pendaftaran->patokan_lokasi }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Rincian Biaya -->
            <div class="border border-slate-300 rounded-xl overflow-hidden">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-100 border-b border-slate-300 font-bold uppercase text-slate-700">
                        <tr>
                            <th class="py-2.5 px-4">Deskripsi Layanan & Fasilitas</th>
                            <th class="py-2.5 px-4 text-center">Status Bayar</th>
                            <th class="py-2.5 px-4 text-right">Tarif</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <tr>
                            <td class="py-3 px-4">
                                <strong>{{ $pendaftaran->paketSunat->nama_paket ?? 'Paket Khitan' }}</strong>
                                <p class="text-[11px] text-slate-500">Termasuk bius bebas jarum suntik, tabung klem/lem medis, obat paten lengkap, celana sunat, dan kontrol gratis.</p>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="font-bold uppercase {{ $pendaftaran->status_pembayaran == 'lunas' ? 'text-emerald-700' : 'text-rose-700' }}">
                                    {{ $pendaftaran->status_pembayaran }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-black text-slate-900">
                                {{ $pendaftaran->formatted_biaya }}
                            </td>
                        </tr>
                    </tbody>
                    <tfoot class="bg-slate-50 font-bold">
                        <tr>
                            <td colspan="2" class="py-2.5 px-4 text-right">Total Tagihan:</td>
                            <td class="py-2.5 px-4 text-right text-sm text-emerald-800 font-black">{{ $pendaftaran->formatted_biaya }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Tanda Tangan -->
            <div class="pt-10 grid grid-cols-2 text-center text-xs">
                <div>
                    <p class="text-slate-500">Orang Tua / Wali Pasien,</p>
                    <div class="h-20"></div>
                    <p class="font-bold text-slate-900 border-t border-slate-300 inline-block px-8 pt-1">
                        ( {{ $pendaftaran->nama_orang_tua }} )
                    </p>
                </div>
                <div>
                    <p class="text-slate-500">Bandar Lampung, {{ now()->translatedFormat('d F Y') }}<br>Petugas Administrasi / Kasir,</p>
                    <div class="h-20"></div>
                    <p class="font-bold text-slate-900 border-t border-slate-300 inline-block px-8 pt-1">
                        ( {{ auth()->user()->name ?? 'Staf Administrasi Elnara' }} )
                    </p>
                </div>
            </div>
        </div>

    </div>
</body>
</html>
