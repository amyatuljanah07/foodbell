{{-- filepath: c:\laragon\www\FoodBell\resources\views\user\topup-confirm.blade.php --}}
@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-cream via-white to-orange-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="container mx-auto px-4 py-6">
        <div class="max-w-lg mx-auto">
            {{-- Header --}}
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Konfirmasi Pembayaran</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Selesaikan pembayaran top-up Anda</p>
            </div>

            {{-- Payment Card --}}
            <div class="card rounded-3xl overflow-hidden">
                {{-- Status Pending --}}
                <div class="bg-yellow-50 dark:bg-yellow-900/20 px-6 py-4 text-center border-b border-yellow-200 dark:border-yellow-800">
                    <div class="w-16 h-16 bg-yellow-100 dark:bg-yellow-900/40 rounded-full flex items-center justify-center mx-auto mb-3">
                        <span class="text-4xl">⏳</span>
                    </div>
                    <p class="text-yellow-700 dark:text-yellow-400 font-semibold">Menunggu Pembayaran</p>
                </div>

                {{-- Detail Topup --}}
                <div class="p-6">
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between items-center py-3 border-b border-gray-100 dark:border-gray-700">
                            <span class="text-gray-500 dark:text-gray-400">ID Transaksi</span>
                            <span class="font-mono font-semibold text-gray-800 dark:text-white">#TOP{{ str_pad($topup->id, 6, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-gray-100 dark:border-gray-700">
                            <span class="text-gray-500 dark:text-gray-400">Metode Pembayaran</span>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center 
                                    @if($topup->metode == 'gopay') bg-green-500
                                    @elseif($topup->metode == 'ovo') bg-purple-500
                                    @elseif($topup->metode == 'dana') bg-blue-500
                                    @else bg-orange-500
                                    @endif">
                                    <span class="text-white font-bold text-sm">{{ strtoupper(substr($topup->metode, 0, 1)) }}</span>
                                </div>
                                <span class="font-semibold text-gray-800 dark:text-white uppercase">{{ $topup->metode }}</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-gray-100 dark:border-gray-700">
                            <span class="text-gray-500 dark:text-gray-400">Jumlah Top-up</span>
                            <span class="font-bold text-xl text-primary">Rp {{ number_format($topup->jumlah, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3">
                            <span class="text-gray-500 dark:text-gray-400">Batas Waktu</span>
                            <span class="font-semibold text-red-500" id="countdown">
                                {{ $topup->expired_at ? $topup->expired_at->format('H:i:s') : '30:00' }}
                            </span>
                        </div>
                    </div>

                    {{-- Instructions --}}
                    <div class="bg-gray-50 dark:bg-gray-700/30 rounded-xl p-4 mb-6">
                        <h3 class="font-semibold text-gray-800 dark:text-white mb-3 flex items-center gap-2">
                            <span>📱</span> Cara Pembayaran
                        </h3>
                        <ol class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex gap-2">
                                <span class="font-bold text-primary">1.</span>
                                Buka aplikasi {{ ucfirst($topup->metode) }} di HP Anda
                            </li>
                            <li class="flex gap-2">
                                <span class="font-bold text-primary">2.</span>
                                Pilih menu Scan QR atau Bayar
                            </li>
                            <li class="flex gap-2">
                                <span class="font-bold text-primary">3.</span>
                                Scan QR Code atau masukkan kode pembayaran
                            </li>
                            <li class="flex gap-2">
                                <span class="font-bold text-primary">4.</span>
                                Konfirmasi pembayaran di aplikasi e-wallet
                            </li>
                        </ol>
                    </div>

                    {{-- QR Placeholder --}}
                    <div class="bg-white dark:bg-gray-800 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl p-8 text-center mb-6">
                        <div class="w-48 h-48 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center mx-auto mb-4">
                            <span class="text-6xl">📱</span>
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">QR Code akan muncul di sini<br>(Integrasi Payment Gateway)</p>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="space-y-3">
                        {{-- Simulasi Sukses (Development Only) --}}
                        <form action="{{ route('user.topup.success', $topup->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full btn-primary py-3 px-6 rounded-xl font-semibold flex items-center justify-center gap-2">
                                <span>✓</span> Simulasi: Saya Sudah Bayar
                            </button>
                        </form>
                        
                        <p class="text-center text-xs text-gray-500 dark:text-gray-400">
                            ⚠️ Tombol di atas hanya untuk development/testing
                        </p>

                        <a href="{{ route('user.topup') }}" class="w-full block text-center py-3 px-6 rounded-xl font-semibold border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            ← Kembali
                        </a>
                    </div>
                </div>
            </div>

            {{-- Info --}}
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Butuh bantuan? <a href="#" class="text-primary hover:underline">Hubungi Admin</a>
                </p>
            </div>
        </div>
    </div>
</div>

@if($topup->expired_at)
<script>
    // Countdown timer
    const expiredAt = new Date('{{ $topup->expired_at->toISOString() }}').getTime();
    
    const countdownEl = document.getElementById('countdown');
    
    const timer = setInterval(function() {
        const now = new Date().getTime();
        const distance = expiredAt - now;
        
        if (distance < 0) {
            clearInterval(timer);
            countdownEl.innerHTML = "EXPIRED";
            countdownEl.classList.add('text-red-600');
            return;
        }
        
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        countdownEl.innerHTML = String(minutes).padStart(2, '0') + ":" + String(seconds).padStart(2, '0');
    }, 1000);
</script>
@endif
@endsection