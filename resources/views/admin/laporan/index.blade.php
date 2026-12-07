@extends('layouts.admin')

@section('title', 'Rekap Laporan Kunjungan & Pendapatan')
@section('page-title', 'Rekap Laporan Pelayanan')

@section('content')
<div class="space-y-6">

    <!-- Filter Periode Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Mulai Tanggal Tindakan</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Sampai Tanggal Tindakan</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Status Pelayanan</label>
                <select name="status" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-emerald-500">
                    <option value="">-- Semua Status --</option>
                    <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="sedang_tindakan" {{ $status == 'sedang_tindakan' ? 'selected' : '' }}>Sedang Tindakan</option>
                    <option value="menunggu_antrean" {{ $status == 'menunggu_antrean' ? 'selected' : '' }}>Menunggu Antrean</option>
                    <option value="dikonfirmasi" {{ $status == 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="dibatalkan" {{ $status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition">
                    <i class="fa-solid fa-magnifying-glass mr-1"></i> Tampilkan
                </button>
                <a href="{{ route('admin.laporan.cetak', ['start_date' => $startDate, 'end_date' => $endDate, 'status' => $status]) }}" target="_blank" class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition" title="Cetak Rekap Laporan">
                    <i class="fa-solid fa-print mr-1"></i> Cetak
                </a>
            </div>
        </form>
    </div>

    <!-- Ringkasan Periode Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80">
            <span class="text-xs text-slate-400 font-bold uppercase">Total Pasien Terdaftar</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $ringkasan['total_pasien'] }} Orang</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80">
            <span class="text-xs text-teal-600 font-bold uppercase">Tindakan Selesai</span>
            <div class="text-2xl font-black text-teal-700 mt-1">{{ $ringkasan['total_selesai'] }} Pasien</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80">
            <span class="text-xs text-rose-500 font-bold uppercase">Batal / Dibatalkan</span>
            <div class="text-2xl font-black text-rose-600 mt-1">{{ $ringkasan['total_batal'] }} Pasien</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80">
            <span class="text-xs text-emerald-600 font-bold uppercase">Total Pendapatan Lunas</span>
            <div class="text-2xl font-black text-emerald-700 mt-1">Rp {{ number_format($ringkasan['total_pendapatan'], 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Table of Report Data -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-extrabold text-slate-900 text-sm">
                Rekap Data Periode {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            </h3>
            <span class="text-xs text-slate-500">{{ $pendaftarans->count() }} transaksi</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-6">Tgl Tindakan</th>
                        <th class="py-3 px-6">No. Pendaftaran</th>
                        <th class="py-3 px-6">Nama Anak</th>
                        <th class="py-3 px-6">Wali & Kontak</th>
                        <th class="py-3 px-6">Paket Sirkumsisi</th>
                        <th class="py-3 px-6">Dokter Operator</th>
                        <th class="py-3 px-6">Status Pelayanan</th>
                        <th class="py-3 px-6 text-right">Biaya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($pendaftarans as $row)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-6 font-bold text-slate-900">{{ $row->tanggal_tindakan->format('d/m/Y') }}</td>
                            <td class="py-3 px-6 font-mono font-semibold">{{ $row->no_pendaftaran }}</td>
                            <td class="py-3 px-6 font-bold text-slate-900">{{ $row->nama_anak }} ({{ $row->formatted_usia_singkat }})</td>
                            <td class="py-3 px-6">{{ $row->nama_orang_tua }} ({{ $row->no_whatsapp }})</td>
                            <td class="py-3 px-6 font-semibold text-emerald-700">{{ $row->paketSunat->nama_paket ?? '-' }}</td>
                            <td class="py-3 px-6">{{ $row->dokter ? $row->dokter->nama_lengkap : '-' }}</td>
                            <td class="py-3 px-6">
                                <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $row->status_badge['bg'] }}">
                                    {{ $row->status_badge['label'] }}
                                </span>
                            </td>
                            <td class="py-3 px-6 text-right font-black text-slate-900">
                                {{ $row->formatted_biaya }}
                                <span class="block text-[10px] font-semibold uppercase {{ $row->status_pembayaran == 'lunas' ? 'text-emerald-600' : 'text-rose-600' }}">
                                    ({{ $row->status_pembayaran }})
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">Tidak ada riwayat kunjungan pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
