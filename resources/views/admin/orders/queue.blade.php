{{-- filepath: c:\laragon\www\FoodBell\resources\views\admin\orders\queue.blade.php --}}
@extends('layouts.app')

@section('title', 'Antrean Pesanan')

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
                        <a href="{{ route('admin.orders.queue') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-primary to-orange-500 text-white font-semibold shadow-lg">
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
                        📋 Antrean Pesanan Hari Ini
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Kelola pesanan yang masuk</p>
                </div>

                <!-- Filter Tabs -->
                <div class="flex gap-3 mb-6">
                    <a href="{{ route('admin.orders.queue', ['waktu' => 'Istirahat 1']) }}" 
                        class="px-6 py-3 rounded-xl font-semibold transition-all {{ $waktu == 'Istirahat 1' ? 'bg-gradient-to-r from-primary to-orange-500 text-white shadow-lg' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-orange-50 dark:hover:bg-gray-700' }}">
                        ☀️ Istirahat 1
                    </a>
                    <a href="{{ route('admin.orders.queue', ['waktu' => 'Istirahat 2']) }}" 
                        class="px-6 py-3 rounded-xl font-semibold transition-all {{ $waktu == 'Istirahat 2' ? 'bg-gradient-to-r from-primary to-orange-500 text-white shadow-lg' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-orange-50 dark:hover:bg-gray-700' }}">
                        🌤️ Istirahat 2
                    </a>
                </div>

               <!-- Live Search Box -->
<div class="card rounded-2xl p-4 mb-6 relative z-50">
    <div class="flex items-center gap-3 mb-3">
        <span class="text-xl">🔍</span>
        <h3 class="font-bold text-gray-800 dark:text-white">Cari Pesanan</h3>
        <span class="text-xs text-gray-400 dark:text-gray-500 bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded hidden md:inline">
            Ctrl+K
        </span>
    </div>

    <div class="relative">
        <input type="text"
               id="searchOrder"
               class="w-full pl-12 pr-20 py-4 text-lg border-2 border-gray-200 dark:border-gray-600 
                      rounded-2xl focus:ring-2 focus:ring-primary focus:border-primary 
                      dark:bg-gray-700 dark:text-white transition-all"
               placeholder="Ketik kode pesanan (FB-XXXXX), nama siswa, atau NIS..."
               autocomplete="off">
                        <!-- Loading Spinner -->
                        <div id="searchLoading" class="hidden absolute right-4 top-1/2 -translate-y-1/2">
                            <svg class="animate-spin h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                        </div>
                        <!-- Clear Button -->
                        <button type="button" id="clearSearch" class="hidden absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Search Results Dropdown -->
                    <div id="searchResults" class="hidden absolute left-4 right-4 top-full mt-2 bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 overflow-hidden z-50 max-h-[60vh] overflow-y-auto">
                        <!-- Results will be populated here -->
                    </div>
                </div>

                
                @if($orders->count() > 0)
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4" id="ordersGrid">
                        @foreach($orders as $order)
                            <div class="card rounded-2xl overflow-hidden order-card {{ $order->status == 'Siap Diambil' ? 'ring-4 ring-green-400 ring-offset-2' : '' }} hover:shadow-xl transition-all"
                                 data-kode="{{ $order->kode_pesanan }}"
                                 data-nama="{{ $order->user->name ?? '' }}"
                                 data-nis="{{ $order->user->nis_nip ?? '' }}"
                                 data-status="{{ $order->status }}"
                                 id="order-{{ $order->kode_pesanan }}">
                                <!-- Card Header -->
                                <div class="bg-gradient-to-r {{ $order->status == 'Siap Diambil' ? 'from-green-500 to-emerald-600' : ($order->status == 'Selesai' ? 'from-gray-500 to-gray-600' : 'from-yellow-500 to-orange-500') }} p-4 text-white">
                                    <div class="flex justify-between items-center">
                                        <span class="font-bold font-mono">{{ $order->kode_pesanan }}</span>
                                        <span class="px-2 py-1 bg-white/20 rounded-full text-xs font-semibold">
                                            @if($order->status == 'Sedang Disiapkan')
                                                🕐 Disiapkan
                                            @elseif($order->status == 'Siap Diambil')
                                                ✅ Siap
                                            @else
                                                ✔️ Selesai
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <!-- Card Body -->
                                <div class="p-4">
                                    <!-- Customer Info -->
                                    <div class="mb-4 pb-4 border-b border-gray-100 dark:border-gray-700">
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Pemesan</p>
                                        <p class="font-bold text-gray-800 dark:text-white">👤 {{ $order->user->name ?? 'Unknown' }}</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $order->user->nis_nip ?? '-' }}</p>
                                    </div>

                                    <!-- Order Details -->
                                    <div class="mb-4">
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Detail Pesanan</p>
                                        <ul class="space-y-1">
                                            @foreach($order->orderDetails as $detail)
                                                <li class="flex items-center justify-between text-sm">
                                                    <span class="text-gray-700 dark:text-gray-300">{{ $detail->menu->nama_menu ?? 'Menu' }}</span>
                                                    <span class="px-2 py-0.5 bg-gray-100 dark:bg-gray-700 rounded text-xs font-semibold">×{{ $detail->jumlah }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <!-- Total -->
                                    <div class="flex justify-between items-center py-3 border-t border-gray-100 dark:border-gray-700">
                                        <span class="text-gray-500 dark:text-gray-400 text-sm">Total</span>
                                        <span class="text-lg font-bold text-primary">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                    </div>

                                    <!-- Update Status -->
                                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="mt-3">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="waktu" value="{{ $waktu }}">
                                        <div class="flex gap-2">
                                            <select name="status" class="flex-1 px-3 py-2 rounded-xl text-sm border-2 border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:border-primary outline-none">
                                                <option value="Sedang Disiapkan" {{ $order->status == 'Sedang Disiapkan' ? 'selected' : '' }}>🕐 Sedang Disiapkan</option>
                                                <option value="Siap Diambil" {{ $order->status == 'Siap Diambil' ? 'selected' : '' }}>✅ Siap Diambil</option>
                                                <option value="Selesai" {{ $order->status == 'Selesai' ? 'selected' : '' }}>✔️ Selesai</option>
                                            </select>
                                            <button type="submit" class="px-4 py-2 bg-gradient-to-r from-primary to-orange-500 text-white rounded-xl font-semibold hover:scale-105 transition-transform">
                                                ✓
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Card Footer -->
                                <div class="bg-gray-50 dark:bg-gray-700/50 px-4 py-2 text-xs text-gray-500 dark:text-gray-400">
                                    🕐 {{ $order->created_at->format('H:i') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    @if($orders->hasPages())
                        <div class="mt-6">
                            {{ $orders->appends(['waktu' => $waktu, 'search' => request('search')])->links() }}
                        </div>
                    @endif
                @else
                    <div class="card rounded-3xl p-12 text-center">
                        <div class="w-24 h-24 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-5xl">📭</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">
                            @if(request('search'))
                                Tidak ditemukan pesanan dengan "{{ request('search') }}"
                            @else
                                Tidak ada pesanan untuk {{ $waktu }}
                            @endif
                        </h3>
                        <p class="text-gray-500 dark:text-gray-400">
                            @if(request('search'))
                                <a href="{{ route('admin.orders.queue', ['waktu' => $waktu]) }}" class="text-primary hover:underline">← Kembali ke semua pesanan</a>
                            @else
                                Pesanan yang masuk akan muncul di sini
                            @endif
                        </p>
                    </div>
                @endif
            </main>
        </div>
    </div>
</div>

<script>
let searchTimeout;
const searchInput = document.getElementById('searchOrder');
const searchResults = document.getElementById('searchResults');
const searchLoading = document.getElementById('searchLoading');
const clearSearchBtn = document.getElementById('clearSearch');
const orderCards = document.querySelectorAll('.order-card');

// Live Search
searchInput.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    const query = this.value.trim().toLowerCase();
    
    // Toggle buttons
    if (query.length > 0) {
        clearSearchBtn.classList.remove('hidden');
        searchLoading.classList.add('hidden');
    } else {
        clearSearchBtn.classList.add('hidden');
        searchResults.classList.add('hidden');
        resetHighlight();
        return;
    }
    
    searchLoading.classList.remove('hidden');
    clearSearchBtn.classList.add('hidden');
    
    searchTimeout = setTimeout(() => {
        // Search locally in existing cards
        let found = [];
        
        orderCards.forEach(card => {
            const kode = (card.dataset.kode || '').toLowerCase();
            const nama = (card.dataset.nama || '').toLowerCase();
            const nis = (card.dataset.nis || '').toLowerCase();
            const status = card.dataset.status || '';
            
            if (kode.includes(query) || nama.includes(query) || nis.includes(query)) {
                found.push({
                    kode: card.dataset.kode,
                    nama: card.dataset.nama,
                    nis: card.dataset.nis,
                    status: status
                });
            }
        });
        
        searchLoading.classList.add('hidden');
        clearSearchBtn.classList.remove('hidden');
        
        if (found.length === 0) {
            searchResults.innerHTML = `
                <div class="p-6 text-center text-gray-500 dark:text-gray-400">
                    <span class="text-4xl block mb-2">🔍</span>
                    <p class="font-semibold">Tidak ditemukan</p>
                    <p class="text-sm mt-1">Pesanan dengan "<strong>${searchInput.value}</strong>" tidak ada</p>
                </div>
            `;
        } else {
            searchResults.innerHTML = `
                <div class="p-3 bg-gradient-to-r from-orange-50 to-yellow-50 dark:from-gray-700 dark:to-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">🎯 Ditemukan <span class="text-primary">${found.length}</span> pesanan</span>
                </div>
                ${found.map(item => `
                    <div class="p-4 hover:bg-orange-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700 last:border-0 transition-colors cursor-pointer flex items-center justify-between group" onclick="scrollToOrder('${item.kode}')">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-mono font-bold text-primary bg-orange-100 dark:bg-orange-900/30 px-2 py-0.5 rounded">${item.kode}</span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold ${getStatusClass(item.status)}">
                                    ${getStatusIcon(item.status)} ${item.status}
                                </span>
                            </div>
                            <div class="text-sm text-gray-800 dark:text-white font-medium">👤 ${item.nama || 'Unknown'}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">NIS: ${item.nis || '-'}</div>
                        </div>
                        <div class="text-primary opacity-0 group-hover:opacity-100 transition-opacity">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </div>
                    </div>
                `).join('')}
            `;
        }
        
        searchResults.classList.remove('hidden');
    }, 200);
});

// Clear search
clearSearchBtn.addEventListener('click', function() {
    searchInput.value = '';
    searchResults.classList.add('hidden');
    clearSearchBtn.classList.add('hidden');
    resetHighlight();
    searchInput.focus();
});

// Scroll to and highlight order card
function scrollToOrder(kode) {
    resetHighlight();
    
    const targetCard = document.getElementById('order-' + kode);
    if (targetCard) {
        // Add highlight
        targetCard.classList.add('ring-4', 'ring-primary', 'ring-offset-2', 'scale-105', 'z-10');
        targetCard.style.transition = 'all 0.3s ease';
        
        // Scroll into view
        targetCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
        
        // Pulse animation
        targetCard.animate([
            { transform: 'scale(1.05)' },
            { transform: 'scale(1.08)' },
            { transform: 'scale(1.05)' }
        ], {
            duration: 300,
            iterations: 3
        });
        
        // Remove highlight after 5 seconds
        setTimeout(() => {
            targetCard.classList.remove('ring-4', 'ring-primary', 'ring-offset-2', 'scale-105', 'z-10');
        }, 5000);
    }
    
    // Close dropdown and update input
    searchResults.classList.add('hidden');
    searchInput.value = kode;
}

// Reset all highlights
function resetHighlight() {
    orderCards.forEach(card => {
        card.classList.remove('ring-4', 'ring-primary', 'ring-offset-2', 'scale-105', 'z-10');
    });
}

// Get status badge class
function getStatusClass(status) {
    const classes = {
        'Sedang Disiapkan': 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400',
        'Siap Diambil': 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
        'Selesai': 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300'
    };
    return classes[status] || 'bg-gray-100 text-gray-700';
}

// Get status icon
function getStatusIcon(status) {
    const icons = {
        'Sedang Disiapkan': '🕐',
        'Siap Diambil': '✅',
        'Selesai': '✔️'
    };
    return icons[status] || '📦';
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
        searchResults.classList.add('hidden');
    }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl+K to focus search
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        searchInput.focus();
        searchInput.select();
    }
    // Escape to close
    if (e.key === 'Escape') {
        searchResults.classList.add('hidden');
        searchInput.blur();
        resetHighlight();
    }
});

// Focus animation
searchInput.addEventListener('focus', function() {
    this.parentElement.classList.add('ring-2', 'ring-primary/30');
});
searchInput.addEventListener('blur', function() {
    this.parentElement.classList.remove('ring-2', 'ring-primary/30');
});
</script>

<style>
.order-card {
    transition: all 0.3s ease;
}
</style>
@endsection