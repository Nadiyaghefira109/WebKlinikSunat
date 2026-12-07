@extends('layouts.admin')

@section('title', 'Manajemen Dokter & Tenaga Medis')
@section('page-title', 'Dokter & Tenaga Medis Sirkumsisi')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-sm font-bold text-slate-800">Daftar Dokter Praktisi</h3>
            <p class="text-xs text-slate-500">Kelola identitas, spesialisasi, SIP, dan jadwal operasional dokter khitan</p>
        </div>
        <a href="{{ route('admin.dokter.create') }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs shadow-md shadow-emerald-600/20 transition">
            <i class="fa-solid fa-user-plus"></i>
            <span>Tambah Tenaga Medis</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($dokters as $dok)
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                <div>
                    <div class="flex items-center gap-4">
                        @if($dok->custom_foto_url)
                            <img src="{{ $dok->custom_foto_url }}" alt="{{ $dok->nama_lengkap }}" class="w-16 h-16 rounded-2xl object-cover object-top border-2 border-emerald-200 shadow-md shrink-0">
                        @else
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center text-2xl font-bold shadow-md shadow-emerald-600/20 shrink-0">
                                <i class="fa-solid fa-user-doctor"></i>
                            </div>
                        @endif
                        <div>
                            <span class="text-xs font-bold text-emerald-600 uppercase">{{ $dok->spesialisasi }}</span>
                            <h4 class="text-lg font-bold text-slate-900 mt-0.5">{{ $dok->nama_lengkap }}</h4>
                            <p class="text-xs text-slate-500 font-mono mt-0.5">{{ $dok->sip ?? 'SIP Belum Dicatat' }}</p>
                        </div>
                    </div>

                    <p class="text-xs text-slate-600 mt-4 leading-relaxed line-clamp-3">
                        {{ $dok->biografi ?? 'Praktisi khitan profesional di Rumah Sunat Elnara (Klinik El Medika).' }}
                    </p>

                    <div class="mt-4 p-3 bg-slate-50 rounded-xl border border-slate-100 text-xs text-slate-700 space-y-1">
                        <div><i class="fa-regular fa-calendar text-emerald-600 mr-1.5"></i> <strong>Hari:</strong> {{ $dok->hari_praktik }}</div>
                        <div><i class="fa-regular fa-clock text-emerald-600 mr-1.5"></i> <strong>Jam:</strong> {{ $dok->jam_praktik }}</div>
                        <div><i class="fa-solid fa-phone text-emerald-600 mr-1.5"></i> <strong>Kontak:</strong> {{ $dok->no_hp ?? '-' }}</div>
                    </div>
                </div>

                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs font-bold {{ $dok->is_active ? 'text-emerald-600' : 'text-slate-400' }}">
                        {{ $dok->is_active ? '● Aktif Bertugas' : '○ Cuti / Nonaktif' }}
                    </span>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.dokter.edit', $dok->id) }}" class="bg-slate-100 hover:bg-emerald-600 hover:text-white text-slate-700 px-3 py-1.5 rounded-lg text-xs font-bold transition">
                            <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                        </a>
                        <form action="{{ route('admin.dokter.destroy', $dok->id) }}" method="POST" onsubmit="return confirm('Hapus data tenaga medis ini?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-slate-100 hover:bg-rose-600 hover:text-white text-slate-700 p-1.5 rounded-lg text-xs transition">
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
