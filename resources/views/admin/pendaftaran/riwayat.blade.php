@extends('layouts.admin')

@section('title', 'Riwayat Pesanan Selesai')
@section('page-title', 'Riwayat Pesanan Selesai')

@section('content')
<div class="space-y-6">

    <!-- Filter Pencarian Ringkas -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.pendaftaran.riwayat') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
            <div class="flex-1">
                <label class="block text-xs font-bold text-slate-600 mb-1">Cari Riwayat Pesanan Selesai</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No. Pendaftaran / No. Antrean / Nama Pasien / No. WA" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-emerald-500">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-5 rounded-xl text-xs transition">
                    <i class="fa-solid fa-magnifying-glass mr-1"></i> Cari
                </button>
                <a href="{{ route('admin.pendaftaran.riwayat') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-2.5 px-3.5 rounded-xl text-xs transition" title="Reset Pencarian">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Riwayat Selesai -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">Daftar Pesanan & Tindakan yang Sudah Selesai</h3>
                    <p class="text-[11px] text-slate-500">Otomatis tercatat ketika antrean beralih ke pasien berikutnya atau ditandai selesai</p>
                </div>
            </div>
            <span class="text-xs font-semibold text-teal-700 bg-teal-50 border border-teal-200 px-3 py-1 rounded-full">
                {{ $pendaftarans->total() }} selesai
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-6 whitespace-nowrap">No. Pendaftaran</th>
                        <th class="py-3.5 px-6 whitespace-nowrap">No. Antrean</th>
                        <th class="py-3.5 px-6">Data Pasien</th>
                        <th class="py-3.5 px-6">Wali / No. WA</th>
                        <th class="py-3.5 px-6">Paket & Biaya</th>
                        <th class="py-3.5 px-6">Tanggal Tindakan</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($pendaftarans as $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-4 px-6 font-mono font-bold text-slate-900 whitespace-nowrap">
                                {{ $item->no_pendaftaran }}
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                <span class="inline-flex items-center justify-center font-mono font-black text-teal-900 bg-teal-50 border border-teal-200 px-3 py-1 rounded-lg text-xs">
                                    {{ $item->no_antrean ?? '-' }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-slate-900 block">{{ $item->nama_anak }}</span>
                                <span class="text-xs text-slate-500">
                                    Usia: {{ $item->formatted_usia_singkat }}
                                    @if($item->berat_badan) • BB: {{ $item->berat_badan }} kg @endif
                                    @if($item->tinggi_badan) • TB: {{ $item->tinggi_badan }} cm @endif
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-semibold text-slate-800 block">{{ $item->nama_orang_tua }}</span>
                                <span class="text-xs text-slate-500 font-mono">{{ $item->no_whatsapp }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-slate-900 block">{{ $item->paketSunat->nama_paket ?? '-' }}</span>
                                <span class="text-xs text-slate-500">{{ $item->formatted_biaya }}</span>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap text-xs">
                                <span class="font-bold text-slate-800 block">{{ $item->tanggal_tindakan->translatedFormat('d M Y') }}</span>
                                <span class="text-slate-500">{{ $item->sesi_waktu }}</span>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-50 text-teal-700 border border-teal-200">
                                    <i class="fa-solid fa-circle-check"></i> Selesai
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center whitespace-nowrap">
                                <a href="{{ route('admin.pendaftaran.show', $item->id) }}" class="inline-flex items-center gap-1 bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1.5 rounded-lg text-xs font-bold transition">
                                    <i class="fa-solid fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400">Belum ada riwayat pesanan yang selesai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pendaftarans->hasPages())
            <div class="p-5 border-t border-slate-100">
                {{ $pendaftarans->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
