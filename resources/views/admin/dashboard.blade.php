@extends('layouts.app')

@section('title', 'Admin Dashboard')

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
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-primary to-orange-500 text-white font-semibold shadow-lg">
                            <span>📊</span> Dashboard
                        </a>
                        <a href="{{ route('admin.menu.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
                            <span>🍔</span> Kelola Menu
                        </a>
                        <a href="{{ route('admin.orders.queue') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
                            <span>📋</span> Antrean Pesanan
                        </a>
                        <a href="{{ route('admin.report') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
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
                        📊 Dashboard Admin
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Selamat datang di panel admin FoodBell!</p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-5 text-white shadow-lg hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white/80 text-sm">Pesanan Hari Ini</p>
                                <p class="text-3xl font-bold mt-1">{{ $todayOrders }}</p>
                            </div>
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                <span class="text-2xl">🛒</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-5 text-white shadow-lg hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white/80 text-sm">Pendapatan Hari Ini</p>
                                <p class="text-2xl font-bold mt-1">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                            </div>
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                <span class="text-2xl">💰</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-purple-500 to-violet-600 rounded-2xl p-5 text-white shadow-lg hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white/80 text-sm">Pesanan Selesai</p>
                                <p class="text-3xl font-bold mt-1">{{ $todayCompletedOrders }}</p>
                            </div>
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                <span class="text-2xl">✅</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-yellow-500 to-orange-500 rounded-2xl p-5 text-white shadow-lg hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-white/80 text-sm">Menunggu Proses</p>
                                <p class="text-3xl font-bold mt-1">{{ $pendingOrders }}</p>
                            </div>
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                <span class="text-2xl">⏳</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid lg:grid-cols-3 gap-6 mb-8">
                    <!-- Chart -->
                    <div class="lg:col-span-2 card rounded-3xl p-6">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                            <span>📈</span> Pendapatan 7 Hari Terakhir
                        </h3>
                        <canvas id="revenueChart" height="200"></canvas>
                    </div>

                    <!-- Best Selling -->
                    <div class="card rounded-3xl p-6 flex flex-col">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                            <span>⭐</span> Menu Terlaris Hari Ini
                        </h3>
                        <div class="flex-1 flex items-center justify-center">
                            @if($bestSellingMenu && $bestSellingMenu->menu)
                                <div class="text-center">
                                    <div class="w-24 h-24 mx-auto mb-4 rounded-2xl overflow-hidden shadow-lg bg-gray-100 dark:bg-gray-700">
                                        @if($bestSellingMenu->menu->foto)
                                            <img src="{{ asset('storage/' . $bestSellingMenu->menu->foto) }}" 
                                                class="w-full h-full object-cover" alt="{{ $bestSellingMenu->menu->nama_menu }}">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-4xl">
                                                🏆
                                            </div>
                                        @endif
                                    </div>
                                    <h4 class="font-bold text-gray-800 dark:text-white">{{ $bestSellingMenu->menu->nama_menu }}</h4>
                                    <p class="text-gray-500 dark:text-gray-400 mt-1">
                                        Terjual: <span class="font-bold text-primary">{{ $bestSellingMenu->total_sold }} porsi</span>
                                    </p>
                                    <span class="inline-block mt-3 px-4 py-2 bg-gradient-to-r from-yellow-400 to-orange-500 text-white rounded-full text-sm font-bold shadow-lg">
                                        🔥 Top Menu Hari Ini
                                    </span>
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <span class="text-5xl">😢</span>
                                    <p class="text-gray-500 dark:text-gray-400 mt-4">Belum ada penjualan hari ini</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card rounded-3xl p-6">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                        <span>⚡</span> Aksi Cepat
                    </h3>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.orders.queue') }}" class="btn-primary px-5 py-3 rounded-xl inline-flex items-center gap-2 hover:scale-105 transition-transform">
                            📋 Lihat Antrean
                        </a>
                        <a href="{{ route('admin.menu.create') }}" class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white px-5 py-3 rounded-xl font-semibold inline-flex items-center gap-2 hover:scale-105 transition-transform">
                            ➕ Tambah Menu
                        </a>
                        <a href="{{ route('admin.report') }}" class="bg-gradient-to-r from-purple-500 to-violet-600 hover:from-purple-600 hover:to-violet-700 text-white px-5 py-3 rounded-xl font-semibold inline-flex items-center gap-2 hover:scale-105 transition-transform">
                            📈 Lihat Laporan
                        </a>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartData = @json($chartData);
    const ctx = document.getElementById('revenueChart').getContext('2d');
    
    const isDarkMode = document.documentElement.classList.contains('dark');
    const textColor = isDarkMode ? '#9CA3AF' : '#6B7280';
    const gridColor = isDarkMode ? '#374151' : '#E5E7EB';
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.map(d => d.date),
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: chartData.map(d => d.revenue),
                backgroundColor: 'rgba(255, 138, 0, 0.8)',
                borderColor: 'rgba(255, 138, 0, 1)',
                borderWidth: 0,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: gridColor
                    },
                    ticks: {
                        color: textColor,
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: textColor
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
