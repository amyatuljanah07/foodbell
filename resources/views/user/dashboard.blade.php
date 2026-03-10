
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-cream via-white to-orange-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="container mx-auto px-4 py-6">
        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Sidebar -->
            <aside class="lg:w-64 flex-shrink-0">
                <div class="card rounded-2xl p-4 sticky top-24">
                    <div class="text-center mb-6 pb-6 border-b border-gray-200 dark:border-gray-700">
                        {{-- Profile Photo --}}
                        <a href="{{ route('profile') }}" class="block relative group">
                            @if($user->foto)
                                <img src="{{ asset('storage/' . $user->foto) }}" 
                                     alt="{{ $user->name }}" 
                                     class="w-20 h-20 rounded-full mx-auto mb-3 shadow-lg object-cover border-4 border-primary/20 group-hover:border-primary transition-colors">
                            @else
                                <div class="w-20 h-20 bg-gradient-to-br from-primary to-orange-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg group-hover:scale-105 transition-transform">
                                    <span class="text-2xl font-bold text-white">{{ $user->initials }}</span>
                                </div>
                            @endif
                            {{-- Edit overlay --}}
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <span class="bg-black/50 text-white text-xs px-2 py-1 rounded-full mt-16">
                                    ✏️ Edit
                                </span>
                            </div>
                        </a>
                      <h3 class="font-bold text-gray-800 dark:text-white">{{ $user->name }}</h3>

<div class="flex items-center justify-center gap-2 text-sm mt-1">

    <span class="text-gray-500 dark:text-gray-400">
        {{ $user->nis_nip }}
    </span>

    @if($user->tipe_user == 'siswa')
        <span class="px-2 py-0.5 text-xs font-semibold bg-green-100 text-green-700 rounded-full">
            🎓 Siswa
        </span>
    @elseif($user->tipe_user == 'guru')
        <span class="px-2 py-0.5 text-xs font-semibold bg-blue-100 text-blue-700 rounded-full">
            👨‍🏫 Guru
        </span>
    @endif

</div>
                        
                    </div>
                    <nav class="space-y-2">
                        <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-primary to-orange-500 text-white font-semibold shadow-lg">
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
                        <a href="{{ route('user.history') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
                            <span>📋</span> Riwayat
                        </a>
                        <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
                            <span>⚙️</span> Pengaturan Profil
                        </a>
                    </nav>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1">
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                        🏠 Dashboard
                    </h1>
                    <div class="flex flex-wrap items-center gap-3 mt-2">
                        <p class="text-gray-600 dark:text-gray-400">Selamat datang kembali, {{ explode(' ', $user->name)[0] }}! 👋</p>
                        @if($user->tipe_user === 'siswa')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300 ring-1 ring-green-200 dark:ring-green-700">
                                👨‍🎓 Siswa
                            </span>
                        @elseif($user->tipe_user === 'guru')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300 ring-1 ring-blue-200 dark:ring-blue-700">
                                👨‍🏫 Guru
                            </span>
                        @endif
                    </div>
                </div>

        

                <!-- Saldo Card -->
                <div class="grid md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-gradient-to-br from-primary via-orange-500 to-yellow-500 rounded-3xl p-6 text-white shadow-2xl relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2"></div>
                        <div class="relative">
                            <p class="text-white/80 text-sm mb-1">💰 Saldo Anda</p>
                            <h2 class="text-4xl font-bold mb-4">Rp {{ number_format($user->saldo, 0, ',', '.') }}</h2>
                            <a href="{{ route('user.order.create') }}" class="inline-flex items-center gap-2 bg-white/20 hover:bg-white/30 px-4 py-2 rounded-xl text-sm font-semibold transition-colors">
                                🛒 Belanja Sekarang
                            </a>
                        </div>
                    </div>

                    <div class="card rounded-3xl p-6 flex flex-col justify-center">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-14 h-14 bg-green-100 dark:bg-green-900/30 rounded-2xl flex items-center justify-center">
                                <span class="text-2xl">📊</span>
                            </div>
                            <div>
                                <p class="text-gray-500 dark:text-gray-400 text-sm">Total Pesanan Hari Ini</p>
                                <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $activeOrders->count() }}</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="px-3 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 rounded-full text-sm">
                                🕐 Diproses: {{ $activeOrders->where('status', 'Sedang Disiapkan')->count() }}
                            </span>
                            <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-full text-sm">
                                ✅ Siap: {{ $activeOrders->where('status', 'Siap Diambil')->count() }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Active Orders -->
                @if($activeOrders->count() > 0)
                    <div class="card rounded-3xl p-6 mb-8">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                            <span>⏰</span> Pesanan Aktif Hari Ini
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="text-left text-gray-500 dark:text-gray-400 text-sm border-b border-gray-200 dark:border-gray-700">
                                        <th class="pb-3 font-semibold">Kode</th>
                                        <th class="pb-3 font-semibold">Menu</th>
                                        <th class="pb-3 font-semibold">Waktu Ambil</th>
                                        <th class="pb-3 font-semibold">Total</th>
                                        <th class="pb-3 font-semibold">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-700 dark:text-gray-300">
                                    @foreach($activeOrders as $order)
                                        <tr class="border-b border-gray-100 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                            <td class="py-4 font-bold text-primary">{{ $order->kode_pesanan }}</td>
                                            <td class="py-4">
                                                @foreach($order->orderDetails as $detail)
                                                    <span class="inline-block">{{ $detail->menu->nama_menu }} <span class="text-gray-400">({{ $detail->jumlah }})</span></span><br>
                                                @endforeach
                                            </td>
                                            <td class="py-4">{{ $order->waktu_pengambilan }}</td>
                                            <td class="py-4 font-semibold">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                            <td class="py-4">
                                                @if($order->status == 'Sedang Disiapkan')
                                                    <span class="px-3 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 rounded-full text-sm font-semibold inline-flex items-center gap-1">
                                                        🕐 Sedang Disiapkan
                                                    </span>
                                                @else
                                                    <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-full text-sm font-semibold inline-flex items-center gap-1 animate-pulse-ring">
                                                        ✅ Siap Diambil
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <!-- Today's Menu -->
                <div class="card rounded-3xl p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white flex items-center gap-2">
                            <span>🍔</span> Menu Tersedia Hari Ini
                        </h3>
                        <a href="{{ route('user.order.create') }}" class="mt-3 sm:mt-0 btn-primary px-4 py-2 rounded-xl inline-flex items-center gap-2 text-sm">
                            🛒 Pesan Sekarang
                        </a>
                    </div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @forelse($menus as $menu)
                            <div class="group bg-white dark:bg-gray-700 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-100 dark:border-gray-600">
                                <div class="aspect-[4/3] overflow-hidden bg-gray-100 dark:bg-gray-600 relative">
                                    @if($menu->foto)
                                        <img src="{{ asset('storage/' . $menu->foto) }}" alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-4xl">
                                            @if($menu->kategori == 'Makanan') 🍔
                                            @elseif($menu->kategori == 'Minuman') 🥤
                                            @else 🍿
                                            @endif
                                        </div>
                                    @endif
                                    @if($menu->is_top_menu ?? false)
                                        <span class="absolute top-2 left-2 bg-gradient-to-r from-yellow-400 to-orange-500 text-white text-xs px-2 py-1 rounded-full font-bold shadow-lg">
                                            ⭐ TOP
                                        </span>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <h4 class="font-bold text-gray-800 dark:text-white truncate">{{ $menu->nama_menu }}</h4>
                                    <p class="text-primary font-bold mt-1">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-12">
                                <span class="text-6xl">😢</span>
                                <p class="text-gray-500 dark:text-gray-400 mt-4">Belum ada menu tersedia hari ini.</p>
                            </div>
                        @endforelse
                    </div>
                    
                    @if($menus->hasPages())
                        <div class="mt-6">
                            {{ $menus->links() }}
                        </div>
                    @endif
                </div>
            </main>
        </div>
    </div>
</div>
@endsection
