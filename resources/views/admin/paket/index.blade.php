@extends('layouts.admin')

@section('title', 'Manajemen Paket Sunat & Biaya')
@section('page-title', 'Paket Sunat & Estimasi Tarif')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-sm font-bold text-slate-800">Daftar Paket Sirkumsisi</h3>
            <p class="text-xs text-slate-500">Kelola informasi paket layanan, metode, fasilitas, dan biaya transparan</p>
        </div>
        <a href="{{ route('admin.paket.create') }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs shadow-md shadow-emerald-600/20 transition">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Paket Baru</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($pakets as $paket)
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-lg border border-emerald-200">
                            {{ $paket->kategori_usia }}
                        </span>
                        @if($paket->badge)
                            <span class="text-[11px] font-extrabold text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded-full border border-amber-200">
                                {{ $paket->badge }}
                            </span>
                        @endif
                    </div>

                    <h4 class="text-lg font-bold text-slate-900 mt-3">{{ $paket->nama_paket }}</h4>
                    <p class="text-xs font-semibold text-slate-500 mt-0.5">{{ $paket->metode }}</p>

                    <div class="my-4 p-3 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[11px] text-slate-400 block font-medium">Tarif Layanan:</span>
                        <span class="text-2xl font-black text-slate-900 block">{{ $paket->formatted_harga }}</span>
                        <span class="text-xs text-slate-500 mt-1 block">Durasi: {{ $paket->estimasi_durasi }}</span>
                    </div>

                    <p class="text-xs text-slate-600 leading-relaxed line-clamp-3 mb-4">
                        {{ $paket->deskripsi }}
                    </p>

                    <div class="text-[11px] text-slate-500 font-semibold mb-4">
                        <i class="fa-solid fa-users text-emerald-500 mr-1"></i> Dipilih oleh <strong>{{ $paket->pendaftarans_count }}</strong> pasien
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs font-bold {{ $paket->is_active ? 'text-emerald-600' : 'text-slate-400' }}">
                        {{ $paket->is_active ? '● Aktif Tampil' : '○ Nonaktif' }}
                    </span>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.paket.edit', $paket->id) }}" class="bg-slate-100 hover:bg-emerald-600 hover:text-white text-slate-700 px-3 py-1.5 rounded-lg text-xs font-bold transition">
                            <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                        </a>
                        <form action="{{ route('admin.paket.destroy', $paket->id) }}" method="POST" onsubmit="return confirm('Hapus paket ini?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-slate-100 hover:bg-rose-600 hover:text-white text-slate-700 p-1.5 rounded-lg text-xs transition" title="Hapus Paket">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
