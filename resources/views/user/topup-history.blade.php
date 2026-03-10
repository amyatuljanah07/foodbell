{{-- filepath: c:\laragon\www\FoodBell\resources\views\user\topup-history.blade.php --}}
@extends('layouts.app')

@section('title', 'Riwayat Top-up')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-cream via-white to-orange-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="container mx-auto px-4 py-6">
        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Sidebar -->
            <aside class="lg:w-64 flex-shrink-0">
                <div class="card rounded-2xl p-4 sticky top-24">
                    <div class="text-center mb-6 pb-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="w-20 h-20 bg-gradient-to-br from-primary to-orange-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                            <span class="text-3xl">👤</span>
                        </div>
                        <h3 class="font-bold text-gray-800 dark:text-white">{{ Auth::user()->nama }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ Auth::user()->nis_nip }}</p>
                    </div>
                    <nav class="space-y-2">
                        <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
                            <span>🏠</span> Dashboard
                        </a>
                        <a href="{{ route('user.order.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
                            <span>🛒</span> Pesan Menu
                        </a>
                        <a href="{{ route('user.orders') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
                            <span>⏳</span> Status Pesanan
                        </a>
                        <a href="{{ route('user.topup') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-primary to-orange-500 text-white font-semibold shadow-lg">
                            <span>💰</span> Isi Saldo
                        </a>
                        <a href="{{ route('user.history') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
                            <span>📋</span> Riwayat
                        </a>
                    </nav>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1">
                <!-- Header -->
                <div class="mb-6">
                    <div class="flex items-center gap-3 mb-2">
                        <a href="{{ route('user.topup') }}" class="text-gray-500 hover:text-primary transition-colors">
                            <span>←</span>
                        </a>
                        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">📜 Riwayat Top-up</h1>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400">Semua transaksi top-up saldo Anda</p>
                </div>

                {{-- Riwayat List --}}
                <div class="card rounded-3xl overflow-hidden">
                    @if($topups->count() > 0)
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($topups as $topup)
                            <div class="px-6 py-4 flex justify-between items-center hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full flex items-center justify-center 
                                        @if($topup->metode == 'gopay') bg-green-100 dark:bg-green-900/30
                                        @elseif($topup->metode == 'ovo') bg-purple-100 dark:bg-purple-900/30
                                        @elseif($topup->metode == 'dana') bg-blue-100 dark:bg-blue-900/30
                                        @else bg-orange-100 dark:bg-orange-900/30
                                        @endif">
                                        <span class="text-xl">
                                            @if($topup->metode == 'gopay') 💚
                                            @elseif($topup->metode == 'ovo') 💜
                                            @elseif($topup->metode == 'dana') 💙
                                            @else 🧡
                                            @endif
                                        </span>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-800 dark:text-white uppercase">{{ $topup->metode }}</div>
                                        <div class="text-gray-500 dark:text-gray-400 text-sm">{{ $topup->created_at->format('d M Y, H:i') }}</div>
                                        <div class="text-gray-400 dark:text-gray-500 text-xs font-mono">#TOP{{ str_pad($topup->id, 6, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold text-lg text-green-500">
                                        +Rp {{ number_format($topup->jumlah, 0, ',', '.') }}
                                    </div>
                                    <span class="inline-block px-3 py-1 text-xs rounded-full font-semibold bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400">
                                        ✓ Sukses
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        {{-- Pagination --}}
                        @if($topups->hasPages())
                        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                            {{ $topups->links() }}
                        </div>
                        @endif
                    @else
                        <div class="px-6 py-12 text-center">
                            <span class="text-6xl mb-4 block">💸</span>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Belum Ada Riwayat Top-up</h3>
                            <p class="text-gray-500 dark:text-gray-400 mb-4">Anda belum pernah melakukan top-up saldo</p>
                            <a href="{{ route('user.topup') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-primary to-orange-500 text-white px-6 py-2 rounded-xl font-semibold hover:shadow-lg transition-all">
                                <span>💰</span> Top-up Sekarang
                            </a>
                        </div>
                    @endif
                </div>
            </main>
        </div>
    </div>
</div>
@endsection