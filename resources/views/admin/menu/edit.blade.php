@extends('layouts.app')

@section('title', 'Edit Menu')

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
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
                            <span>👥</span> Kelola User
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
                            ✏️ Edit Menu
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">Edit menu: {{ $menu->nama_menu }}</p>
                    </div>
                    <a href="{{ route('admin.menu.index') }}" class="mt-4 sm:mt-0 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-4 py-2 rounded-xl inline-flex items-center gap-2 hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                        ← Kembali
                    </a>
                </div>

                <div class="card rounded-3xl p-6">
                    @if($errors->any())
                        <div class="bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 p-4 rounded-2xl mb-6">
                            <p class="font-bold mb-2">⚠️ Terjadi kesalahan:</p>
                            <ul class="list-disc list-inside text-sm">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="nama_menu" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    🏷️ Nama Menu <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="nama_menu" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" required
                                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                                    placeholder="Contoh: Nasi Goreng Spesial">
                            </div>
                            <div>
                                <label for="harga" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    💰 Harga <span class="text-red-500">*</span>
                                </label>
                                <div class="flex">
                                    <span class="px-4 py-3 bg-gray-100 dark:bg-gray-600 text-gray-500 dark:text-gray-400 rounded-l-xl border-2 border-r-0 border-gray-200 dark:border-gray-600">Rp</span>
                                    <input type="number" id="harga" name="harga" value="{{ old('harga', $menu->harga) }}" min="0" required
                                        class="w-full px-4 py-3 rounded-r-xl border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all"
                                        placeholder="15000">
                                </div>
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6 mt-6">
                            <div>
                                <label for="foto" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    📸 Foto Menu
                                </label>
                                @if($menu->foto)
                                    <div class="mb-4 flex items-center gap-4">
                                        <div class="w-24 h-24 rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-700 shadow">
                                            <img src="{{ asset('storage/' . $menu->foto) }}" class="w-full h-full object-cover">
                                        </div>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Foto saat ini</span>
                                    </div>
                                @endif
                                <input type="file" id="foto" name="foto" accept="image/*"
                                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:border-primary outline-none transition-all file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary file:text-white file:font-semibold">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Kosongkan jika tidak ingin mengubah foto. Format: JPG, PNG, GIF. Maksimal 2MB</p>
                            </div>
                            <div>
                                <label for="status" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    📋 Status <span class="text-red-500">*</span>
                                </label>
                                <select id="status" name="status" required
                                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                                    <option value="tersedia" {{ old('status', $menu->status) == 'tersedia' ? 'selected' : '' }}>✅ Tersedia</option>
                                    <option value="habis" {{ old('status', $menu->status) == 'habis' ? 'selected' : '' }}>❌ Habis</option>
                                </select>
                            </div>
                            <div>
                                <label for="kategori" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    🏷️ Kategori <span class="text-red-500">*</span>
                                </label>
                                <select id="kategori" name="kategori" required
                                    class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all">
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="Makanan" {{ old('kategori', $menu->kategori) == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                    <option value="Minuman" {{ old('kategori', $menu->kategori) == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                    <option value="Snack" {{ old('kategori', $menu->kategori) == 'Snack' ? 'selected' : '' }}>Snack</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex gap-4 mt-8">
                            <button type="submit" class="btn-primary px-6 py-3 rounded-xl inline-flex items-center gap-2 hover:scale-105 transition-transform">
                                💾 Update Menu
                            </button>
                            <a href="{{ route('admin.menu.index') }}" class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-6 py-3 rounded-xl inline-flex items-center gap-2 hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                                ❌ Batal
                            </a>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>
</div>
@endsection
