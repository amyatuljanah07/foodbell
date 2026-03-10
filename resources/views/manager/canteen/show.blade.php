@extends('layouts.app')
@section('title', 'Detail Kantin - ' . $canteen->nama_kantin)

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-red-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="container mx-auto px-4 py-6">
        <div class="flex flex-col lg:flex-row gap-6">
            @include('manager.partials.sidebar')
            <main class="flex-1">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <a href="{{ route('manager.canteen.index') }}" class="text-sm text-gray-500 hover:text-orange-500">← Kembali</a>
                        <h1 class="text-2xl font-black text-gray-800 dark:text-white mt-1">🏪 {{ $canteen->nama_kantin }}</h1>
                        <p class="text-sm text-gray-500">{{ $canteen->lokasi ?? 'Lokasi belum diset' }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-sm font-medium
                        {{ $canteen->status === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ ucfirst($canteen->status) }}
                    </span>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-sm text-center">
                        <p class="text-2xl font-black text-orange-500">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-500 mt-1">Total Pendapatan</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-sm text-center">
                        <p class="text-2xl font-black text-blue-500">{{ $totalPesanan }}</p>
                        <p class="text-xs text-gray-500 mt-1">Total Pesanan</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-sm text-center">
                        <p class="text-2xl font-black text-purple-500">{{ $canteen->admins()->count() }}</p>
                        <p class="text-xs text-gray-500 mt-1">Admin</p>
                    </div>
                </div>

                <div class="grid lg:grid-cols-2 gap-6 mb-6">
                    <!-- Menu Terlaris -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm">
                        <h2 class="text-base font-bold text-gray-800 dark:text-white mb-4">⭐ Menu Terlaris</h2>
                        @forelse($menuTerlaris as $i => $menu)
                        <div class="flex items-center justify-between py-2 border-b border-gray-50 dark:border-gray-700 last:border-0">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-orange-100 text-orange-600 text-xs flex items-center justify-center font-bold">{{ $i+1 }}</span>
                                <span class="text-sm text-gray-700 dark:text-gray-300">{{ $menu->nama_menu }}</span>
                            </div>
                            <span class="text-sm font-bold text-orange-500">{{ $menu->total_terjual }}x</span>
                        </div>
                        @empty
                        <p class="text-sm text-gray-400 text-center py-4">Belum ada data penjualan</p>
                        @endforelse
                    </div>

                    <!-- Admin Kantin -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm">
                        <h2 class="text-base font-bold text-gray-800 dark:text-white mb-4">👨‍💼 Admin Kantin Ini</h2>
                        @forelse($canteen->admins as $admin)
                        <div class="flex items-center justify-between py-2 border-b border-gray-50 dark:border-gray-700 last:border-0">
                            <div>
                                <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $admin->name }}</p>
                                <p class="text-xs text-gray-500">{{ $admin->nis_nip }}</p>
                            </div>
                            <span class="text-xs px-2 py-0.5 bg-green-100 text-green-700 rounded-full">Aktif</span>
                        </div>
                        @empty
                        <p class="text-sm text-gray-400 text-center py-4">Belum ada admin</p>
                        @endforelse
                    </div>
                </div>

                <!-- Riwayat Pesanan -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm">
                    <h2 class="text-base font-bold text-gray-800 dark:text-white mb-4">📋 Riwayat Pesanan</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-700">
                                    <th class="pb-3 font-semibold">Kode</th>
                                    <th class="pb-3 font-semibold">Pelanggan</th>
                                    <th class="pb-3 font-semibold">Total</th>
                                    <th class="pb-3 font-semibold">Status</th>
                                    <th class="pb-3 font-semibold">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                                @forelse($orders as $order)
                                <tr>
                                    <td class="py-2.5 font-mono text-xs text-gray-600 dark:text-gray-400">{{ $order->kode_pesanan }}</td>
                                    <td class="py-2.5 text-gray-700 dark:text-gray-300">{{ $order->user->name ?? '-' }}</td>
                                    <td class="py-2.5 font-semibold text-orange-500">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                    <td class="py-2.5">
                                        <span class="px-2 py-0.5 rounded-full text-xs
                                            {{ $order->status === 'Selesai' ? 'bg-green-100 text-green-700' : ($order->status === 'Sedang Disiapkan' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700') }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 text-gray-500 text-xs">{{ $order->tanggal->format('d M Y') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="py-6 text-center text-gray-400">Belum ada pesanan</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $orders->links() }}</div>
                </div>
            </main>
        </div>
    </div>
</div>
@endsection
