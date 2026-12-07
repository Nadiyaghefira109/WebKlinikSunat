<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran {{ $payment->channel_code }} - Rumah Sunat Elnara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4 font-sans">

@php
    $channel = strtoupper($payment->channel_code ?? 'DANA');
    $themes = [
        'DANA' => [
            'bg' => 'bg-[#118eea]',
            'text' => 'text-[#118eea]',
            'btn' => 'bg-[#118eea] hover:bg-[#0c7acb]',
            'logo_text' => 'DANA',
            'name' => 'DANA Saldo Dompet Digital',
        ],
        'GOPAY' => [
            'bg' => 'bg-[#00aed6]',
            'text' => 'text-[#00aed6]',
            'btn' => 'bg-[#00aed6] hover:bg-[#0092b3]',
            'logo_text' => 'gopay',
            'name' => 'GoPay / Gojek App',
        ],
        'OVO' => [
            'bg' => 'bg-[#4c3494]',
            'text' => 'text-[#4c3494]',
            'btn' => 'bg-[#4c3494] hover:bg-[#3d2977]',
            'logo_text' => 'OVO',
            'name' => 'OVO Cash Balance',
        ],
        'SHOPEEPAY' => [
            'bg' => 'bg-[#ee4d2d]',
            'text' => 'text-[#ee4d2d]',
            'btn' => 'bg-[#ee4d2d] hover:bg-[#d43f21]',
            'logo_text' => 'ShopeePay',
            'name' => 'ShopeePay Indonesia',
        ],
    ];
    $theme = $themes[$channel] ?? $themes['DANA'];
@endphp

<div class="max-w-md w-full bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-200">

    <!-- Header E-Wallet Brand -->
    <div class="{{ $theme['bg'] }} text-white p-6 relative">
        <div class="flex items-center justify-between">
            <span class="text-xl font-black tracking-wider uppercase">{{ $theme['logo_text'] }}</span>
            <span class="text-[10px] bg-white/20 px-2.5 py-1 rounded-full font-bold uppercase tracking-widest">
                Xendit Sandbox Mock
            </span>
        </div>
        <div class="mt-4">
            <span class="text-xs text-white/80 block">Pembayaran Sirkumsisi ke:</span>
            <h1 class="text-base font-black">Rumah Sunat Elnara (Klinik El Medika)</h1>
        </div>
    </div>

    <!-- Konten Simulasi Checkout -->
    <div class="p-6 space-y-6">

        <!-- Detail Tagihan -->
        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-2">
            <div class="flex justify-between items-center text-xs">
                <span class="text-slate-500">Nomor Pesanan:</span>
                <span class="font-mono font-bold text-slate-800">{{ $payment->order->order_number ?? '-' }}</span>
            </div>
            <div class="flex justify-between items-center text-xs">
                <span class="text-slate-500">Pasien Anak:</span>
                <span class="font-bold text-slate-900">{{ $payment->order->pendaftaran->nama_anak ?? 'Pasien' }}</span>
            </div>
            <div class="flex justify-between items-center text-xs">
                <span class="text-slate-500">Paket Khitan:</span>
                <span class="font-bold text-slate-800">{{ $payment->order->items->first()->product_name ?? 'Paket Khitan' }}</span>
            </div>
            <div class="flex justify-between items-center pt-2 border-t border-slate-200">
                <span class="text-xs font-bold text-slate-600">Total Pembayaran:</span>
                <span class="text-lg font-black text-slate-900">
                    Rp {{ number_format($payment->amount, 2, ',', '.') }}
                </span>
            </div>
        </div>

        <!-- Akun E-Wallet Pengguna -->
        <div class="p-4 rounded-2xl border border-slate-200 space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 {{ $theme['bg'] }} text-white rounded-xl flex items-center justify-center text-sm shadow">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <div>
                        <span class="text-xs font-black text-slate-900 block">{{ $theme['name'] }}</span>
                        <span class="text-[11px] text-slate-500">{{ $payment->order->customer_phone ?? '08xxxxxxxx' }}</span>
                    </div>
                </div>
                <span class="text-xs font-black text-emerald-600">Saldo: Rp 5.000.000</span>
            </div>
        </div>

        <!-- Tombol Konfirmasi Bayar -->
        <form action="{{ route('pembayaran.simulasi', $payment->reference_id) }}" method="POST" class="space-y-3">
            @csrf
            <button type="submit" class="w-full py-4 rounded-2xl {{ $theme['btn'] }} text-white font-extrabold text-sm shadow-xl transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                <i class="fa-solid fa-lock text-xs"></i>
                <span>BAYAR RP {{ number_format($payment->amount, 2, ',', '.') }}</span>
            </button>
            
            <a href="{{ route('pembayaran.instruksi', ['ref' => $payment->reference_id]) }}" class="w-full block py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs text-center transition">
                Batalkan & Kembali ke Instruksi
            </a>
        </form>

        <p class="text-[11px] text-slate-400 text-center leading-relaxed">
            Halaman ini adalah simulator checkout resmi Xendit Sandbox untuk menguji integrasi E-Wallet tanpa memotong saldo uang asli Anda.
        </p>

    </div>

</div>

</body>
</html>
