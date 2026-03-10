@extends('layouts.app')

@section('title', 'Status Pesanan')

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
                        <a href="{{ route('user.orders') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-primary to-orange-500 text-white font-semibold shadow-lg">
                            <span>⏳</span> Status Pesanan
                        </a>
                        <a href="{{ route('user.topup') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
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
                    <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                        ⏳ Status Pesanan
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Pantau pesanan aktif kamu di sini!</p>
                </div>

                @if($activeOrders->count() > 0)
                    <div class="grid md:grid-cols-2 gap-6">
                        @foreach($activeOrders as $order)
                            <div class="card rounded-3xl overflow-hidden {{ $order->status == 'Siap Diambil' ? 'ring-4 ring-green-400 ring-offset-2' : '' }} hover:shadow-xl transition-all">
                                <!-- Card Header -->
                                <div class="bg-gradient-to-r {{ $order->status == 'Siap Diambil' ? 'from-green-500 to-emerald-600' : 'from-yellow-500 to-orange-500' }} p-4 text-white">
                                    <div class="flex justify-between items-center">
                                        <span class="font-bold text-lg">{{ $order->kode_pesanan }}</span>
                                        @if($order->status == 'Sedang Disiapkan')
                                            <span class="px-3 py-1 bg-white/20 rounded-full text-sm font-semibold flex items-center gap-1">
                                                🕐 Sedang Disiapkan
                                            </span>
                                        @else
                                            <span class="px-3 py-1 bg-white/20 rounded-full text-sm font-semibold flex items-center gap-1 animate-pulse">
                                                ✅ Siap Diambil!
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Card Body -->
                                <div class="p-6">
                                    <!-- Pickup Time -->
                                    <div class="mb-4 pb-4 border-b border-gray-100 dark:border-gray-700">
                                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Waktu Pengambilan</p>
                                        <p class="font-bold text-gray-800 dark:text-white text-lg flex items-center gap-2">
                                            <span>⏰</span> {{ $order->waktu_pengambilan }}
                                        </p>
                                    </div>

                                    <!-- Order Details -->
                                    <div class="mb-4">
                                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Detail Pesanan</p>
                                        <ul class="space-y-2">
                                            @foreach($order->orderDetails as $detail)
                                                <li class="flex items-center gap-3 text-gray-700 dark:text-gray-300">
                                                    <span class="w-8 h-8 bg-orange-100 dark:bg-orange-900/30 rounded-lg flex items-center justify-center text-sm">
                                                        @if($detail->menu->kategori == 'Makanan') 🍔
                                                        @elseif($detail->menu->kategori == 'Minuman') 🥤
                                                        @else 🍿
                                                        @endif
                                                    </span>
                                                    <span class="flex-1">{{ $detail->menu->nama_menu }}</span>
                                                    <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded-lg text-sm font-semibold">×{{ $detail->jumlah }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <!-- Total -->
                                    <div class="flex justify-between items-center pt-4 border-t border-gray-100 dark:border-gray-700">
                                        <span class="text-gray-500 dark:text-gray-400">Total</span>
                                        <span class="text-2xl font-bold text-primary">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                <!-- Card Footer -->
                                <div class="bg-gray-50 dark:bg-gray-700/50 px-6 py-3 text-sm text-gray-500 dark:text-gray-400 flex items-center gap-4">
                                    <span class="flex items-center gap-1">
                                        📅 {{ $order->tanggal->format('d M Y') }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        🕐 {{ $order->created_at->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="card rounded-3xl p-12 text-center">
                        <div class="w-24 h-24 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-5xl">📭</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">Tidak ada pesanan aktif</h3>
                        <p class="text-gray-500 dark:text-gray-400 mb-6">Pesanan yang sedang diproses akan muncul di sini</p>
                        <a href="{{ route('user.order.create') }}" class="btn-primary px-6 py-3 rounded-2xl inline-flex items-center gap-2">
                            🛒 Pesan Sekarang
                        </a>
                    </div>
                @endif
            </main>
        </div>
    </div>
</div>
@endsection
