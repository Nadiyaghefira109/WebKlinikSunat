<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Laporan Pelayanan Sirkumsisi - Rumah Sunat Elnara</title>
    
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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; background: white; }
            .print-sheet { border: none !important; box-shadow: none !important; padding: 0 !important; width: 100% !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="bg-slate-100 p-4 sm:p-8 text-slate-900">

    <div class="max-w-4xl mx-auto mb-4 flex items-center justify-between no-print">
        <a href="{{ route('admin.laporan.index') }}" class="text-xs font-bold text-slate-600 hover:text-emerald-600">
            &larr; Kembali ke Rekap Laporan
        </a>
        <button onclick="window.print()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-md">
            Cetak / Simpan PDF (Ctrl + P)
        </button>
    </div>

    <div class="print-sheet max-w-4xl mx-auto bg-white p-8 sm:p-12 rounded-3xl border border-slate-200 shadow-xl">
        <!-- Kop Surat -->
        <div class="flex items-center justify-between pb-6 border-b-2 border-slate-900 gap-4">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/logo-elnara.png') }}" 
                     alt="Logo Elnara" 
                     class="w-14 h-14 object-contain">
                <div>
                    <h1 class="text-xl font-black text-slate-900">RUMAH SUNAT ELNARA (KLINIK EL MEDIKA)</h1>
                    <h2 class="text-xs font-bold text-emerald-800 uppercase tracking-widest">PUSAT PELAYANAN SIRKUMSISI MODERN & RAMAH ANAK</h2>
                    <p class="text-[11px] text-slate-500">Rajabasa Raya, Kota Bandar Lampung | WA: 0857-8332-3019 (Halodr Mooy)</p>
                </div>
            </div>
            <div class="text-right text-xs">
                <span class="text-slate-400 block font-medium">Dicetak pada:</span>
                <strong class="text-slate-800">{{ now()->translatedFormat('d F Y H:i') }}</strong>
            </div>
        </div>

        <div class="py-5 text-center">
            <h3 class="text-base font-extrabold uppercase tracking-wider text-slate-900 underline">LAPORAN KUNJUNGAN & PELAYANAN SIRKUMSISI</h3>
            <p class="text-xs text-slate-600 mt-1">
                Periode: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</strong>
            </p>
        </div>

        <!-- Ringkasan Singkat -->
        <div class="grid grid-cols-4 gap-3 text-xs mb-6 bg-slate-50 p-4 rounded-xl border border-slate-200">
            <div><span class="text-slate-500 block">Total Pasien:</span> <strong class="text-slate-900 text-sm">{{ $ringkasan['total_pasien'] }} Orang</strong></div>
            <div><span class="text-slate-500 block">Tindakan Selesai:</span> <strong class="text-emerald-700 text-sm">{{ $ringkasan['total_selesai'] }} Pasien</strong></div>
            <div><span class="text-slate-500 block">Pasien Batal:</span> <strong class="text-rose-600 text-sm">{{ $ringkasan['total_batal'] }} Pasien</strong></div>
            <div><span class="text-slate-500 block">Total Pendapatan:</span> <strong class="text-slate-900 text-sm">Rp {{ number_format($ringkasan['total_pendapatan'], 0, ',', '.') }}</strong></div>
        </div>

        <!-- Tabel Rekap -->
        <table class="w-full text-left text-xs border border-slate-300">
            <thead class="bg-slate-100 font-bold uppercase text-slate-800 border-b border-slate-300">
                <tr>
                    <th class="py-2 px-3 border-r border-slate-300">No</th>
                    <th class="py-2 px-3 border-r border-slate-300">Tgl Tindakan</th>
                    <th class="py-2 px-3 border-r border-slate-300">No. Reg</th>
                    <th class="py-2 px-3 border-r border-slate-300">Nama Anak (Usia)</th>
                    <th class="py-2 px-3 border-r border-slate-300">Wali / WhatsApp</th>
                    <th class="py-2 px-3 border-r border-slate-300">Paket Sunat</th>
                    <th class="py-2 px-3 border-r border-slate-300">Status</th>
                    <th class="py-2 px-3 text-right">Tarif</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-700">
                @forelse($pendaftarans as $index => $row)
                    <tr>
                        <td class="py-2 px-3 border-r border-slate-200 text-center">{{ $index + 1 }}</td>
                        <td class="py-2 px-3 border-r border-slate-200">{{ $row->tanggal_tindakan->format('d/m/Y') }}</td>
                        <td class="py-2 px-3 border-r border-slate-200 font-mono">{{ $row->no_pendaftaran }}</td>
                        <td class="py-2 px-3 border-r border-slate-200 font-bold text-slate-900">{{ $row->nama_anak }} ({{ $row->formatted_usia_singkat }})</td>
                        <td class="py-2 px-3 border-r border-slate-200">{{ $row->nama_orang_tua }}</td>
                        <td class="py-2 px-3 border-r border-slate-200">{{ $row->paketSunat->nama_paket ?? '-' }}</td>
                        <td class="py-2 px-3 border-r border-slate-200 font-semibold uppercase text-[10px]">{{ $row->status }}</td>
                        <td class="py-2 px-3 text-right font-black text-slate-900">{{ $row->formatted_biaya }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-6 text-center text-slate-400">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot class="bg-slate-50 font-bold border-t-2 border-slate-300">
                <tr>
                    <td colspan="7" class="py-2.5 px-3 text-right">Total Pendapatan Terverifikasi:</td>
                    <td class="py-2.5 px-3 text-right text-emerald-800">Rp {{ number_format($ringkasan['total_pendapatan'], 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <!-- Tanda Tangan -->
        <div class="pt-12 grid grid-cols-2 text-center text-xs">
            <div>
                <p class="text-slate-500">Mengetahui,<br>Pimpinan Klinik El Medika,</p>
                <div class="h-20"></div>
                <p class="font-bold text-slate-900 border-t border-slate-300 inline-block px-8 pt-1">
                    ( Dr. Ahmad Fauzi, Sp.B )
                </p>
            </div>
            <div>
                <p class="text-slate-500">Bandar Lampung, {{ now()->translatedFormat('d F Y') }}<br>Penanggung Jawab Administrasi,</p>
                <div class="h-20"></div>
                <p class="font-bold text-slate-900 border-t border-slate-300 inline-block px-8 pt-1">
                    ( {{ auth()->user()->name ?? 'Staf Administrasi' }} )
                </p>
            </div>
        </div>
    </div>
</body>
</html>
