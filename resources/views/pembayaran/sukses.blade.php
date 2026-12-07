@extends('layouts.app')

@section('title', 'Pembayaran Berhasil - ' . $payment->reference_id)

@section('content')
<div class="py-14 bg-slate-50 min-h-screen">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Kartu Sukses -->
        <div class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200 shadow-2xl text-center relative overflow-hidden">
            <!-- Pendaran Latar Hijau Sukses -->
            <div class="absolute -top-20 -right-20 w-52 h-52 bg-emerald-100/60 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Icon Sukses Besar -->
            <div class="w-20 h-20 bg-gradient-to-tr from-emerald-500 to-teal-500 text-white rounded-3xl flex items-center justify-center text-4xl mx-auto shadow-xl shadow-emerald-500/30 mb-6">
                <i class="fa-solid fa-check"></i>
            </div>

            <span class="inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-wider text-emerald-800 bg-emerald-50 px-3.5 py-1 rounded-full border border-emerald-200 mb-3">
                <i class="fa-solid fa-circle-check text-emerald-600"></i> Transaksi Berhasil & Lunas
            </span>

            <h1 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight mb-2">
                Pembayaran Diterima!
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto leading-relaxed mb-8">
                Terima kasih, pembayaran sirkumsisi ananda telah berhasil diverifikasi oleh sistem Xendit secara otomatis.
            </p>

            <!-- Rincian Transaksi -->
            <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200 text-left space-y-3.5 mb-8">
                <div class="flex justify-between items-center text-xs pb-3 border-b border-slate-200">
                    <span class="text-slate-500">Nomor Referensi:</span>
                    <span class="font-mono font-black text-slate-900">{{ $payment->reference_id }}</span>
                </div>
                <div class="flex justify-between items-center text-xs pb-3 border-b border-slate-200">
                    <span class="text-slate-500">Nomor Pesanan (Order):</span>
                    <span class="font-mono font-bold text-slate-900">{{ $payment->order->order_number ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center text-xs pb-3 border-b border-slate-200">
                    <span class="text-slate-500">Metode & Channel:</span>
                    <span class="font-bold text-sky-700">{{ $payment->channel_code }} ({{ ucfirst($payment->payment_method) }})</span>
                </div>
                <div class="flex justify-between items-center text-xs pb-3 border-b border-slate-200">
                    <span class="text-slate-500">Waktu Pembayaran:</span>
                    <span class="font-medium text-slate-800">{{ $payment->paid_at ? $payment->paid_at->translatedFormat('d F Y - H:i') : now()->translatedFormat('d F Y - H:i') }} WIB</span>
                </div>
                <div class="flex justify-between items-center pt-1">
                    <span class="text-xs font-bold text-slate-600 uppercase tracking-wider">Total Lunas:</span>
                    <span class="text-xl font-black text-emerald-600">
                        Rp {{ number_format($payment->amount, 2, ',', '.') }}
                    </span>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                @if($payment->order && $payment->order->pendaftaran)
                <a href="{{ route('pendaftaran.tiket', $payment->order->pendaftaran->token) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold px-8 py-4 rounded-2xl shadow-xl shadow-emerald-600/25 transition transform hover:-translate-y-0.5 text-sm">
                    <i class="fa-solid fa-ticket"></i>
                    <span>Buka E-Tiket & Bukti Pendaftaran</span>
                </a>
                @endif
                <a href="{{ route('home') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-700 font-bold px-6 py-4 rounded-2xl border border-slate-200 transition text-sm">
                    <i class="fa-solid fa-house"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>

        </div>

    </div>
</div>
@endsection
