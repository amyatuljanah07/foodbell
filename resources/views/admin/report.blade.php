@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-cream via-white to-orange-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="container mx-auto px-4 py-6">
        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Sidebar -->
            <aside class="lg:w-64 flex-shrink-0">
                <div class="card rounded-2xl p-4 sticky top-24">
                    <div class="text-center mb-6 pb-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="w-20 h-20 bg-gradient-to-br from-red-500 to-orange-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                            <span class="text-3xl">👨‍🍳</span>
                        </div>
                        <h3 class="font-bold text-gray-800 dark:text-white">Admin Panel</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Kelola FoodBell</p>
                    </div>
                    <nav class="space-y-2">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
                            <span>📊</span> Dashboard
                        </a>
                        <a href="{{ route('admin.menu.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
                            <span>🍔</span> Kelola Menu
                        </a>
                        <a href="{{ route('admin.orders.queue') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
                            <span>📋</span> Antrean Pesanan
                        </a>
                        <a href="{{ route('admin.report') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-primary to-orange-500 text-white font-semibold shadow-lg">
                            <span>📈</span> Laporan
                        </a>
                       
                    </nav>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1">
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                        📈 Laporan Penjualan
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Lihat data penjualan FoodBell</p>
                </div>

                <!-- Filter -->
                <div class="card rounded-2xl p-4 mb-6">
                    <form action="{{ route('admin.report') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
                        <div class="flex-1">
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">📅 Tanggal Mulai</label>
                            <input type="date" name="start_date" value="{{ $startDate }}"
                                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:border-primary outline-none">
                        </div>
                        <div class="flex-1">
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">📅 Tanggal Akhir</label>
                            <input type="date" name="end_date" value="{{ $endDate }}"
                                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:border-primary outline-none">
                        </div>
                        <button type="submit" class="btn-primary px-6 py-3 rounded-xl inline-flex items-center gap-2 hover:scale-105 transition-transform">
                            🔍 Filter
                        </button>
                    </form>
                </div>

                <!-- Summary Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-5 text-white shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white/80 text-sm">Total Pesanan</p>
                                <p class="text-3xl font-bold mt-1">{{ $totalOrders }}</p>
                            </div>
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                <span class="text-2xl">🛒</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-5 text-white shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white/80 text-sm">Total Pendapatan</p>
                                <p class="text-2xl font-bold mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                            </div>
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                <span class="text-2xl">💰</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-purple-500 to-violet-600 rounded-2xl p-5 text-white shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white/80 text-sm">Total Porsi Terjual</p>
                                <p class="text-3xl font-bold mt-1">{{ $menuSales->sum('total_sold') }}</p>
                            </div>
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                <span class="text-2xl">🍽️</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid lg:grid-cols-2 gap-6">
                    <!-- Menu Sales -->
                    <div class="card rounded-3xl p-6">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                            <span>🏆</span> Penjualan per Menu
                        </h3>
                        @if($menuSales->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead>
                                        <tr class="text-left text-gray-500 dark:text-gray-400 text-sm border-b border-gray-200 dark:border-gray-700">
                                            <th class="pb-3 font-semibold">Menu</th>
                                            <th class="pb-3 font-semibold text-center">Terjual</th>
                                            <th class="pb-3 font-semibold text-right">Pendapatan</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-gray-700 dark:text-gray-300">
                                        @foreach($menuSales as $index => $sale)
                                            <tr class="border-b border-gray-100 dark:border-gray-700/50">
                                                <td class="py-3 flex items-center gap-2">
                                                    @if($index == 0)
                                                        <span class="text-xl">🥇</span>
                                                    @elseif($index == 1)
                                                        <span class="text-xl">🥈</span>
                                                    @elseif($index == 2)
                                                        <span class="text-xl">🥉</span>
                                                    @else
                                                        <span class="w-6 text-center text-gray-400">{{ $index + 1 }}</span>
                                                    @endif
                                                    {{ $sale->menu->nama_menu ?? 'Menu Dihapus' }}
                                                </td>
                                                <td class="py-3 text-center">
                                                    <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded-lg text-sm font-semibold">
                                                        {{ $sale->total_sold }} porsi
                                                    </span>
                                                </td>
                                                <td class="py-3 text-right font-semibold text-primary">
                                                    Rp {{ number_format($sale->total_revenue, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-8">
                                <span class="text-4xl">📊</span>
                                <p class="text-gray-500 dark:text-gray-400 mt-2">Belum ada data penjualan</p>
                            </div>
                        @endif
                    </div>

                    <!-- Orders List -->
                    <div class="card rounded-3xl p-6">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                            <span>📋</span> Daftar Pesanan
                        </h3>
                        <div class="max-h-96 overflow-y-auto custom-scrollbar">
                            @if($orders->count() > 0)
                                <div class="space-y-3">
                                    @foreach($orders as $order)
                                        <div class="flex justify-between items-center p-3 rounded-xl bg-gray-50 dark:bg-gray-700/50 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                            <div>
                                                <p class="font-bold text-gray-800 dark:text-white">{{ $order->kode_pesanan }}</p>
                                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $order->tanggal->format('d/m/Y') }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-bold text-primary">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
                                                @if($order->status == 'Selesai')
                                                    <span class="text-xs px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-full">✅ Selesai</span>
                                                @elseif($order->status == 'Siap Diambil')
                                                    <span class="text-xs px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-full">📦 Siap</span>
                                                @else
                                                    <span class="text-xs px-2 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 rounded-full">🕐 Proses</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <span class="text-4xl">📭</span>
                                    <p class="text-gray-500 dark:text-gray-400 mt-2">Tidak ada pesanan dalam periode ini</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>
@endsection
