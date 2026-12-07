@extends('layouts.admin')

@section('title', 'Manajemen Pendaftaran Pasien')
@section('page-title', 'Data Pendaftaran Pasien')

@section('content')
<div class="space-y-6">

    <!-- Papan Kendali Antrean Ringkas (Khusus Admin) -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 flex-1">
                <!-- Sedang Tindakan -->
                <div class="bg-slate-900 text-white px-4 py-3 rounded-xl flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-400 block">Sedang Tindakan</span>
                        <div class="text-sm font-bold truncate mt-0.5">{{ $sedangTindakan?->nama_anak ?? 'Tidak ada pasien di ruang bedah' }}</div>
                    </div>
                    <span class="text-xl font-black font-mono text-white shrink-0">{{ $sedangTindakan?->no_antrean ?? '-' }}</span>
                </div>
                <!-- Antrean Berikutnya -->
                <div class="bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-amber-600 block">Antrean Berikutnya</span>
                        <div class="text-sm font-bold text-slate-800 truncate mt-0.5">{{ $antreanBerikutnya?->nama_anak ?? 'Belum ada antrean menunggu' }}</div>
                    </div>
                    <span class="text-xl font-black font-mono text-slate-900 shrink-0">{{ $antreanBerikutnya?->no_antrean ?? '-' }}</span>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('antrean.display') }}" target="_blank" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-3.5 py-2.5 rounded-xl transition inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-tv"></i>
                    <span>Monitor TV</span>
                </a>
                <form action="{{ route('admin.antrean.lanjutBerikutnya') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold px-3.5 py-2.5 rounded-xl transition inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-forward-step"></i>
                        <span>Lanjut Antrean</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Top Action & Collapsible Filter Bar -->
    @php
        $hasExtraFilter = request()->filled('lokasi_pelayanan') || request()->filled('tanggal_tindakan');
    @endphp
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.pendaftaran.index') }}" method="GET" class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-end gap-3">
                <div class="flex-1">
                    <label class="block text-xs font-bold text-slate-600 mb-1">Cari Data Pasien</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="No. Pendaftaran / No. Antrean / Nama Pasien" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-emerald-500">
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" onclick="document.getElementById('admin-filter-panel').classList.toggle('hidden')" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-2.5 px-4 rounded-xl text-xs transition inline-flex items-center gap-1.5 border border-slate-200">
                        <i class="fa-solid fa-sliders"></i>
                        <span>Filter Lanjutan</span>
                        @if($hasExtraFilter)
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        @endif
                    </button>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-5 rounded-xl text-xs transition inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-filter"></i>
                        <span>Filter</span>
                    </button>
                    <a href="{{ route('admin.pendaftaran.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-2.5 px-3 rounded-xl text-xs transition" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>
            </div>

            <!-- Panel Filter Lanjutan (Disesuaikan dengan kolom tabel di bawah: Lokasi/Antrean & Tanggal Tindakan) -->
            <div id="admin-filter-panel" class="{{ $hasExtraFilter ? '' : 'hidden' }} pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Lokasi Antrean (Klinik / Home Care)</label>
                    <select name="lokasi_pelayanan" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-emerald-500">
                        <option value="">-- Semua Lokasi --</option>
                        <option value="klinik" {{ request('lokasi_pelayanan') == 'klinik' ? 'selected' : '' }}>Di Klinik</option>
                        <option value="rumah" {{ request('lokasi_pelayanan') == 'rumah' ? 'selected' : '' }}>Panggilan ke Rumah (Home Care)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal Tindakan</label>
                    <input type="date" name="tanggal_tindakan" value="{{ request('tanggal_tindakan') }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>
        </form>
    </div>

    <!-- Data Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/40">
            <h3 class="font-bold text-slate-900 text-sm">Daftar Pasien Khitan Terdaftar</h3>
            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-xs font-semibold text-slate-600">{{ $pendaftarans->total() }} total data</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full lg:table-fixed text-left text-xs sm:text-sm">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-5 lg:w-[22%] whitespace-nowrap">Nama Pasien</th>
                        <th class="py-3 px-5 lg:w-[18%] whitespace-nowrap">No. Antrean</th>
                        <th class="py-3 px-5 lg:w-[22%] whitespace-nowrap">Tanggal Tindakan</th>
                        <th class="py-3 px-5 lg:w-[20%] whitespace-nowrap">Status Pelayanan</th>
                        <th class="py-3 px-5 lg:w-[18%] text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($pendaftarans as $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-5 font-bold text-slate-900 truncate">
                                {{ $item->nama_anak }}
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    @if($item->isHomeCare())
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-blue-700 bg-blue-50 border border-blue-200 px-2.5 py-1 rounded-lg">
                                            <i class="fa-solid fa-house-chimney-medical"></i> Home Care
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center whitespace-nowrap font-mono font-black text-emerald-900 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-lg text-xs tracking-wider">
                                            {{ $item->no_antrean ?? '-' }}
                                        </span>
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md">
                                            <i class="fa-solid fa-hospital"></i> Klinik
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                <div class="inline-flex flex-col gap-1">
                                    <span class="inline-flex items-center gap-1.5 font-bold text-slate-900 text-xs sm:text-sm">
                                        <i class="fa-regular fa-calendar text-emerald-600 text-xs"></i>
                                        <span>{{ $item->tanggal_tindakan->translatedFormat('d M Y') }}</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md w-fit">
                                        <i class="fa-regular fa-clock text-[10px]"></i>
                                        <span>{{ $item->sesi_waktu }}</span>
                                    </span>
                                </div>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold border whitespace-nowrap {{ $item->status_badge['bg'] }}">
                                    <i class="fa-solid {{ $item->status_badge['icon'] }}"></i>
                                    <span>{{ $item->status_badge['label'] }}</span>
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.pendaftaran.show', $item->id) }}" class="bg-slate-100 hover:bg-emerald-600 hover:text-white text-slate-700 px-3 py-2 rounded-xl transition inline-flex items-center gap-1.5 text-xs font-bold" title="Lihat Detail & Verifikasi">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                        <span>Detail</span>
                                    </a>
                                    <a href="{{ route('admin.pendaftaran.cetak', $item->id) }}" target="_blank" class="bg-slate-100 hover:bg-teal-600 hover:text-white text-slate-700 p-2 rounded-xl transition" title="Cetak Formulir / Invoice">
                                        <i class="fa-solid fa-print text-xs"></i>
                                    </a>
                                    <form action="{{ route('admin.pendaftaran.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pendaftaran ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-slate-100 hover:bg-rose-600 hover:text-white text-slate-700 p-2 rounded-xl transition" title="Hapus Data">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Tidak ada data pendaftaran yang sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pendaftarans->hasPages())
            <div class="p-6 border-t border-slate-100">
                {{ $pendaftarans->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
