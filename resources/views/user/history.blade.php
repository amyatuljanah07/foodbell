@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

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
                        <a href="{{ route('user.topup') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
                            <span>💰</span> Isi Saldo
                        </a>
                        <a href="{{ route('user.history') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-primary to-orange-500 text-white font-semibold shadow-lg">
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
                        📋 Riwayat Pesanan
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Semua pesanan yang pernah kamu buat!</p>
                </div>

                <div class="card rounded-3xl overflow-hidden">
                    @if($orders->count() > 0)
                        <!-- Desktop View -->
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50 dark:bg-gray-700/50">
                                    <tr class="text-left text-gray-500 dark:text-gray-400 text-sm">
                                        <th class="px-6 py-4 font-semibold">Kode</th>
                                        <th class="px-6 py-4 font-semibold">Tanggal</th>
                                        <th class="px-6 py-4 font-semibold">Menu</th>
                                        <th class="px-6 py-4 font-semibold">Waktu Ambil</th>
                                        <th class="px-6 py-4 font-semibold">Total</th>
                                        <th class="px-6 py-4 font-semibold">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-700 dark:text-gray-300 divide-y divide-gray-100 dark:divide-gray-700">
                                    @foreach($orders as $order)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                            <td class="px-6 py-4 font-bold text-primary">{{ $order->kode_pesanan }}</td>
                                            <td class="px-6 py-4">{{ $order->tanggal->format('d M Y') }}</td>
                                            <td class="px-6 py-4">
                                                @foreach($order->orderDetails as $detail)
                                                    <span class="inline-flex items-center gap-1 text-sm">
                                                        @if($detail->menu->kategori == 'Makanan') 🍔
                                                        @elseif($detail->menu->kategori == 'Minuman') 🥤
                                                        @else 🍿
                                                        @endif
                                                        {{ $detail->menu->nama_menu }} <span class="text-gray-400">({{ $detail->jumlah }})</span>
                                                    </span><br>
                                                @endforeach
                                            </td>
                                            <td class="px-6 py-4">{{ $order->waktu_pengambilan }}</td>
                                            <td class="px-6 py-4 font-semibold">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                            <td class="px-6 py-4">
                                                @if($order->status == 'Sedang Disiapkan')
                                                    <span class="px-3 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 rounded-full text-sm font-semibold">
                                                        🕐 Disiapkan
                                                    </span>
                                                @elseif($order->status == 'Siap Diambil')
                                                    <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-full text-sm font-semibold">
                                                        📦 Siap
                                                    </span>
                                                @else
                                                    <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-full text-sm font-semibold">
                                                        ✅ Selesai
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Mobile View -->
                        <div class="md:hidden divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($orders as $order)
                                <div class="p-4">
                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <span class="font-bold text-primary">{{ $order->kode_pesanan }}</span>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $order->tanggal->format('d M Y') }}</p>
                                        </div>
                                        @if($order->status == 'Sedang Disiapkan')
                                            <span class="px-2 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 rounded-full text-xs font-semibold">🕐 Disiapkan</span>
                                        @elseif($order->status == 'Siap Diambil')
                                            <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-full text-xs font-semibold">📦 Siap</span>
                                        @else
                                            <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-full text-xs font-semibold">✅ Selesai</span>
                                        @endif
                                    </div>
                                    <div class="space-y-1 mb-3">
                                        @foreach($order->orderDetails as $detail)
                                            <p class="text-sm text-gray-700 dark:text-gray-300">
                                                @if($detail->menu->kategori == 'Makanan') 🍔
                                                @elseif($detail->menu->kategori == 'Minuman') 🥤
                                                @else 🍿
                                                @endif
                                                {{ $detail->menu->nama_menu }} × {{ $detail->jumlah }}
                                            </p>
                                        @endforeach
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $order->waktu_pengambilan }}</span>
                                        <span class="font-bold text-primary">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($orders->hasPages())
                            <div class="p-4 border-t border-gray-100 dark:border-gray-700">
                                {{ $orders->links() }}
                            </div>
                        @endif
                    @else
                        <div class="p-12 text-center">
                            <div class="w-24 h-24 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                                <span class="text-5xl">📭</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">Belum ada riwayat pesanan</h3>
                            <p class="text-gray-500 dark:text-gray-400 mb-6">Pesanan kamu akan tercatat di sini</p>
                            <a href="{{ route('user.order.create') }}" class="btn-primary px-6 py-3 rounded-2xl inline-flex items-center gap-2">
                                🛒 Pesan Sekarang
                            </a>
                        </div>
                    @endif
                </div>
            </main>
        </div>
    </div>
</div>
@endsection
