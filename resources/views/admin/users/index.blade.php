@extends('layouts.app')

@section('title', 'Kelola User')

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
                        👥 Kelola User
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Kelola data siswa/guru dan top up saldo</p>
                </div>

                <div class="card rounded-3xl overflow-hidden">
                    @if($users->count() > 0)
                        <!-- Desktop View -->
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50 dark:bg-gray-700/50">
                                    <tr class="text-left text-gray-500 dark:text-gray-400 text-sm">
                                        <th class="px-6 py-4 font-semibold">User</th>
                                        <th class="px-6 py-4 font-semibold">NIS/NIP</th>
                                        <th class="px-6 py-4 font-semibold">Saldo</th>
                                        <th class="px-6 py-4 font-semibold">Top Up Saldo</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-700 dark:text-gray-300 divide-y divide-gray-100 dark:divide-gray-700">
                                    @foreach($users as $user)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-10 h-10 bg-gradient-to-br from-primary to-orange-500 rounded-full flex items-center justify-center text-white font-bold">
                                                        {{ strtoupper(substr($user->nama, 0, 1)) }}
                                                    </div>
                                                    <span class="font-bold">{{ $user->nama }}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400">{{ $user->nis_nip }}</td>
                                            <td class="px-6 py-4">
                                                <span class="font-bold text-primary">Rp {{ number_format($user->saldo, 0, ',', '.') }}</span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <form action="{{ route('admin.users.topup', $user->id) }}" method="POST" class="flex gap-2">
                                                    @csrf
                                                    <div class="flex">
                                                        <span class="px-3 py-2 bg-gray-100 dark:bg-gray-600 text-gray-500 dark:text-gray-400 rounded-l-xl text-sm border-2 border-r-0 border-gray-200 dark:border-gray-600">Rp</span>
                                                        <input type="number" name="amount" placeholder="Jumlah" min="1000" required
                                                            class="w-28 px-3 py-2 rounded-r-xl text-sm border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:border-primary outline-none">
                                                    </div>
                                                    <button type="submit" class="px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl font-semibold hover:scale-105 transition-transform text-sm">
                                                        💰 Top Up
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Mobile View -->
                        <div class="md:hidden divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($users as $user)
                                <div class="p-4">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-12 h-12 bg-gradient-to-br from-primary to-orange-500 rounded-full flex items-center justify-center text-white font-bold text-lg">
                                            {{ strtoupper(substr($user->nama, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-800 dark:text-white">{{ $user->nama }}</p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $user->nis_nip }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="text-gray-500 dark:text-gray-400">Saldo:</span>
                                        <span class="font-bold text-primary text-lg">Rp {{ number_format($user->saldo, 0, ',', '.') }}</span>
                                    </div>
                                    <form action="{{ route('admin.users.topup', $user->id) }}" method="POST" class="flex gap-2">
                                        @csrf
                                        <div class="flex flex-1">
                                            <span class="px-3 py-2 bg-gray-100 dark:bg-gray-600 text-gray-500 rounded-l-xl text-sm border-2 border-r-0 border-gray-200 dark:border-gray-600">Rp</span>
                                            <input type="number" name="amount" placeholder="Jumlah" min="1000" required
                                                class="flex-1 px-3 py-2 rounded-r-xl text-sm border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 focus:border-primary outline-none">
                                        </div>
                                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl font-semibold text-sm">
                                            💰 Top Up
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>

                        @if($users->hasPages())
                            <div class="p-4 border-t border-gray-100 dark:border-gray-700">
                                {{ $users->links() }}
                            </div>
                        @endif
                    @else
                        <div class="p-12 text-center">
                            <div class="w-24 h-24 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                                <span class="text-5xl">👥</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">Belum ada user terdaftar</h3>
                            <p class="text-gray-500 dark:text-gray-400">User yang mendaftar akan muncul di sini</p>
                        </div>
                    @endif
                </div>
            </main>
        </div>
    </div>
</div>
@endsection
