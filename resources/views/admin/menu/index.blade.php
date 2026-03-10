@extends('layouts.app')

@section('title', 'Kelola Menu')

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
                        <a href="{{ route('admin.menu.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-primary to-orange-500 text-white font-semibold shadow-lg">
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
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                            🍔 Kelola Menu
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">Kelola daftar menu FoodBell</p>
                    </div>
                    <a href="{{ route('admin.menu.create') }}" class="mt-4 sm:mt-0 btn-primary px-5 py-3 rounded-xl inline-flex items-center gap-2 hover:scale-105 transition-transform">
                        ➕ Tambah Menu
                    </a>
                </div>

                <!-- Filter Kategori -->
                <div class="card rounded-2xl p-4 mb-6">
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.menu.index') }}" 
                           class="px-4 py-2 rounded-full text-sm font-semibold transition-all {{ !request('kategori') ? 'bg-gradient-to-r from-primary to-orange-500 text-white shadow-md' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-600' }}">
                            🍽️ Semua
                        </a>
                        <a href="{{ route('admin.menu.index', ['kategori' => 'Makanan']) }}" 
                           class="px-4 py-2 rounded-full text-sm font-semibold transition-all {{ request('kategori') == 'Makanan' ? 'bg-gradient-to-r from-primary to-orange-500 text-white shadow-md' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-600' }}">
                            🍔 Makanan
                        </a>
                        <a href="{{ route('admin.menu.index', ['kategori' => 'Minuman']) }}" 
                           class="px-4 py-2 rounded-full text-sm font-semibold transition-all {{ request('kategori') == 'Minuman' ? 'bg-gradient-to-r from-primary to-orange-500 text-white shadow-md' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-600' }}">
                            🥤 Minuman
                        </a>
                        <a href="{{ route('admin.menu.index', ['kategori' => 'Snack']) }}" 
                           class="px-4 py-2 rounded-full text-sm font-semibold transition-all {{ request('kategori') == 'Snack' ? 'bg-gradient-to-r from-primary to-orange-500 text-white shadow-md' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-600' }}">
                            🍿 Snack
                        </a>
                    </div>
                </div>

                <div class="card rounded-3xl overflow-hidden">
                    @if($menus->count() > 0)
                        <!-- Desktop View -->
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50 dark:bg-gray-700/50">
                                    <tr class="text-left text-gray-500 dark:text-gray-400 text-sm">
                                        <th class="px-6 py-4 font-semibold">Foto</th>
                                        <th class="px-6 py-4 font-semibold">Nama Menu</th>
                                        <th class="px-6 py-4 font-semibold">Kategori</th>
                                        <th class="px-6 py-4 font-semibold">Harga</th>
                                        <th class="px-6 py-4 font-semibold">Status</th>
                                        <th class="px-6 py-4 font-semibold">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-700 dark:text-gray-300 divide-y divide-gray-100 dark:divide-gray-700">
                                    @foreach($menus as $menu)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                            <td class="px-6 py-4">
                                                <div class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-700 shadow">
                                                    @if($menu->foto)
                                                        <img src="{{ asset('storage/' . $menu->foto) }}" 
                                                            class="w-full h-full object-cover" alt="{{ $menu->nama_menu }}">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center text-2xl">
                                                            @if($menu->kategori == 'Makanan') 🍔
                                                            @elseif($menu->kategori == 'Minuman') 🥤
                                                            @else 🍿
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 font-bold">{{ $menu->nama_menu }}</td>
                                            <td class="px-6 py-4">
                                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                                    @if($menu->kategori == 'Makanan') bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400
                                                    @elseif($menu->kategori == 'Minuman') bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400
                                                    @else bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400
                                                    @endif">
                                                    @if($menu->kategori == 'Makanan') 🍔
                                                    @elseif($menu->kategori == 'Minuman') 🥤
                                                    @else 🍿
                                                    @endif
                                                    {{ $menu->kategori }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 font-semibold text-primary">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                                            <td class="px-6 py-4">
                                                <form action="{{ route('admin.menu.toggle-status', $menu->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-3 py-1 rounded-full text-sm font-semibold transition-all hover:scale-105 {{ $menu->status == 'tersedia' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400' }}">
                                                        @if($menu->status == 'tersedia')
                                                            ✅ Tersedia
                                                        @else
                                                            ❌ Habis
                                                        @endif
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-2">
                                                    <a href="{{ route('admin.menu.edit', $menu->id) }}" 
                                                        class="w-10 h-10 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 rounded-xl flex items-center justify-center hover:scale-110 transition-transform">
                                                        ✏️
                                                    </a>
                                                    <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" class="inline" 
                                                        onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="w-10 h-10 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-xl flex items-center justify-center hover:scale-110 transition-transform">
                                                            🗑️
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Mobile View -->
                        <div class="md:hidden divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($menus as $menu)
                                <div class="p-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-700 shadow flex-shrink-0">
                                            @if($menu->foto)
                                                <img src="{{ asset('storage/' . $menu->foto) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-2xl">
                                                    @if($menu->kategori == 'Makanan') 🍔
                                                    @elseif($menu->kategori == 'Minuman') 🥤
                                                    @else 🍿
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="font-bold text-gray-800 dark:text-white">{{ $menu->nama_menu }}</h4>
                                            <p class="text-primary font-bold">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                                            <div class="flex flex-wrap gap-1 mt-1">
                                                <span class="text-xs px-2 py-1 rounded-full
                                                    @if($menu->kategori == 'Makanan') bg-orange-100 text-orange-700
                                                    @elseif($menu->kategori == 'Minuman') bg-blue-100 text-blue-700
                                                    @else bg-purple-100 text-purple-700
                                                    @endif">
                                                    @if($menu->kategori == 'Makanan') 🍔
                                                    @elseif($menu->kategori == 'Minuman') 🥤
                                                    @else 🍿
                                                    @endif
                                                    {{ $menu->kategori }}
                                                </span>
                                                <span class="text-xs px-2 py-1 rounded-full {{ $menu->status == 'tersedia' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                    {{ $menu->status == 'tersedia' ? '✅ Tersedia' : '❌ Habis' }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex flex-col gap-2">
                                            <a href="{{ route('admin.menu.edit', $menu->id) }}" class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">✏️</a>
                                            <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">🗑️</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($menus->hasPages())
                            <div class="p-4 border-t border-gray-100 dark:border-gray-700">
                                {{ $menus->links() }}
                            </div>
                        @endif
                    @else
                        <div class="p-12 text-center">
                            <div class="w-24 h-24 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                                <span class="text-5xl">🍽️</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">Belum ada menu</h3>
                            <p class="text-gray-500 dark:text-gray-400 mb-6">Tambahkan menu pertama Anda</p>
                            <a href="{{ route('admin.menu.create') }}" class="btn-primary px-6 py-3 rounded-2xl inline-flex items-center gap-2">
                                ➕ Tambah Menu
                            </a>
                        </div>
                    @endif
                </div>
            </main>
        </div>
    </div>
</div>
@endsection