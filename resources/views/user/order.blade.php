@extends('layouts.app')

@section('title', 'Pesan Menu')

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
                        <h3 class="font-bold text-gray-800 dark:text-white">{{ $user->nama }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $user->nis_nip }}</p>
                    </div>
                    <nav class="space-y-2">
                        <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-700 transition-colors">
                            <span>🏠</span> Dashboard
                        </a>
                        <a href="{{ route('user.order.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-primary to-orange-500 text-white font-semibold shadow-lg">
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
                    </nav>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1">
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                        🛒 Pesan Menu
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Pilih menu favorit kamu!</p>
                </div>

                <!-- Saldo Info -->
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl p-4 text-white mb-6 flex items-center gap-4 shadow-lg">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <span class="text-2xl">💰</span>
                    </div>
                    <div>
                        <p class="text-white/80 text-sm">Saldo Anda</p>
                        <p class="text-2xl font-bold">Rp {{ number_format($user->saldo, 0, ',', '.') }}</p>
                    </div>
                </div>

                <form action="{{ route('user.order.store') }}" method="POST" id="orderForm">
                    @csrf
                    
                    <!-- Menu Selection -->
                    <div class="card rounded-3xl p-6 mb-6">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-6 flex items-center gap-2">
                            <span>🍔</span> Pilih Menu
                        </h3>

                    <!-- Filter Kategori -->
                        <div class="flex flex-wrap gap-2 mb-6">
                            <button type="button" onclick="filterKategori('semua')" 
                                class="kategori-btn active px-4 py-2 rounded-full text-sm font-semibold transition-all bg-gradient-to-r from-primary to-orange-500 text-white shadow-md" 
                                data-kategori="semua">
                                🍽️ Semua
                            </button>
                            <button type="button" onclick="filterKategori('Makanan')" 
                                class="kategori-btn px-4 py-2 rounded-full text-sm font-semibold transition-all bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-600" 
                                data-kategori="Makanan">
                                🍔 Makanan
                            </button>
                            <button type="button" onclick="filterKategori('Minuman')" 
                                class="kategori-btn px-4 py-2 rounded-full text-sm font-semibold transition-all bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-600" 
                                data-kategori="Minuman">
                                🥤 Minuman
                            </button>
                            <button type="button" onclick="filterKategori('Snack')" 
                                class="kategori-btn px-4 py-2 rounded-full text-sm font-semibold transition-all bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-gray-600" 
                                data-kategori="Snack">
                                🍿 Snack
                            </button>
                        </div>
                        
                 @if($menus->count() > 0)

<div id="menu-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 items-stretch">

@foreach($menus as $menu)
<div 
class="menu-item group bg-white dark:bg-gray-700 rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 border-2 border-transparent flex flex-col h-full"
id="menu-card-{{ $menu->id }}"
data-kategori="{{ strtolower($menu->kategori) }}"
>

    <!-- FOTO MENU -->
    <div class="aspect-square overflow-hidden bg-gray-100 dark:bg-gray-600 relative">

        @if($menu->foto)
        <img 
        src="{{ asset('storage/' . $menu->foto) }}"
        alt="{{ $menu->nama_menu }}"
        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
        >
        @else

        <div class="w-full h-full flex items-center justify-center text-4xl">
            @if($menu->kategori == 'Makanan')
            🍔
            @elseif($menu->kategori == 'Minuman')
            🥤
            @else
            🍿
            @endif
        </div>

        @endif

    </div>

    <!-- ISI CARD -->
    <div class="p-3 flex flex-col flex-grow">

        <!-- NAMA MENU -->
        <h4 class="font-bold text-sm text-gray-800 dark:text-white line-clamp-2 min-h-[40px]">
            {{ $menu->nama_menu }}
        </h4>

        <!-- HARGA -->
        <p class="text-primary font-bold text-sm mt-1 mb-3">
            Rp {{ number_format($menu->harga,0,',','.') }}
        </p>

        <!-- QTY BUTTON -->
        <div class="flex items-center justify-center gap-2 mt-auto">

            <button
            type="button"
            onclick="decreaseQty({{ $menu->id }})"
            class="w-8 h-8 rounded-lg bg-gray-100 dark:bg-gray-600 hover:bg-primary hover:text-white flex items-center justify-center transition"
            >
            −
            </button>

            <input
            type="number"
            id="qty-{{ $menu->id }}"
            value="0"
            min="0"
            data-price="{{ $menu->harga }}"
            data-menu-id="{{ $menu->id }}"
            onchange="updateTotal()"
            class="qty-input w-12 h-8 text-center border rounded-lg dark:bg-gray-800 dark:border-gray-600"
            >

            <button
            type="button"
            onclick="increaseQty({{ $menu->id }})"
            class="w-8 h-8 rounded-lg bg-gray-100 dark:bg-gray-600 hover:bg-primary hover:text-white flex items-center justify-center transition"
            >
            +
            </button>

        </div>

    </div>

</div>
@endforeach

</div>

<!-- EMPTY STATE -->
<div id="empty-filter" class="hidden text-center py-12">
    <span class="text-6xl">😢</span>
    <p class="text-gray-500 mt-4">
        Tidak ada menu di kategori ini.
    </p>
</div>

@endif
                    </div>

                    @if($menus->count() > 0)
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Pickup Time -->
                            <div class="card rounded-3xl p-6">
                                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                                    <span>⏰</span> Waktu Pengambilan
                                </h3>
                                <div class="space-y-3">
                                    <label class="flex items-center gap-4 p-4 rounded-2xl bg-gray-50 dark:bg-gray-700 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-600 transition-colors group">
                                        <input type="radio" name="waktu_pengambilan" value="Istirahat 1" required
                                            class="w-5 h-5 text-primary focus:ring-primary border-gray-300 dark:border-gray-600">
                                        <div class="flex-1">
                                            <span class="font-bold text-gray-800 dark:text-white">☀️ Istirahat 1</span>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">09:30 - 10:00</p>
                                        </div>
                                    </label>
                                    <label class="flex items-center gap-4 p-4 rounded-2xl bg-gray-50 dark:bg-gray-700 cursor-pointer hover:bg-orange-50 dark:hover:bg-gray-600 transition-colors group">
                                        <input type="radio" name="waktu_pengambilan" value="Istirahat 2"
                                            class="w-5 h-5 text-primary focus:ring-primary border-gray-300 dark:border-gray-600">
                                        <div class="flex-1">
                                            <span class="font-bold text-gray-800 dark:text-white">🌤️ Istirahat 2</span>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">12:00 - 12:30</p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Order Summary -->
                            <div class="card rounded-3xl p-6">
                                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                                    <span>🧾</span> Ringkasan Pesanan
                                </h3>
                                <div id="order-summary" class="mb-4 text-gray-600 dark:text-gray-400">
                                    <p class="text-center py-4">Belum ada menu dipilih 🤔</p>
                                </div>
                                <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mb-4">
                                    <div class="flex justify-between items-center">
                                        <span class="font-bold text-gray-800 dark:text-white">Total</span>
                                        <span id="total-price" class="text-2xl font-bold text-primary">Rp 0</span>
                                    </div>
                                </div>
                                <button type="submit" id="submitBtn" disabled
                                    class="w-full py-4 rounded-2xl font-bold text-white bg-gray-300 dark:bg-gray-600 cursor-not-allowed transition-all flex items-center justify-center gap-2">
                                    ✅ Konfirmasi Pesanan
                                </button>
                            </div>
                        </div>
                    @endif

                    <!-- Hidden inputs for order items -->
                    <div id="hidden-inputs"></div>
                </form>
            </main>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const menuData = @json($menus->mapWithKeys(function($m) { return [$m->id => ['name' => $m->nama_menu, 'price' => $m->harga]]; }));
    const userSaldo = {{ $user->saldo }};

    // Debug: Cek kategori yang ada
    document.addEventListener('DOMContentLoaded', function() {
        const menuItems = document.querySelectorAll('.menu-item');
        console.log('Total menu:', menuItems.length);
        menuItems.forEach(item => {
            console.log('Menu:', item.id, 'Kategori:', item.dataset.kategori);
        });
    });

    // Filter Kategori
   function filterKategori(kategori) {
    const menuItems = document.querySelectorAll('.menu-item');
    const buttons = document.querySelectorAll('.kategori-btn');
    const emptyState = document.getElementById('empty-filter');
    const menuGrid = document.getElementById('menu-grid');

    let visibleCount = 0;

    kategori = kategori.toLowerCase();

    // Update button styles
    buttons.forEach(btn => {
        btn.classList.remove('bg-gradient-to-r','from-primary','to-orange-500','text-white','shadow-md');
        btn.classList.add('bg-gray-100','dark:bg-gray-700','text-gray-700','dark:text-gray-300');

        if (btn.dataset.kategori.toLowerCase() === kategori) {
            btn.classList.remove('bg-gray-100','dark:bg-gray-700','text-gray-700','dark:text-gray-300');
            btn.classList.add('bg-gradient-to-r','from-primary','to-orange-500','text-white','shadow-md');
        }
    });


       menuItems.forEach(item => {
        const itemKategori = item.dataset.kategori;
        
        if (kategori === 'semua' || itemKategori === kategori) {
            item.style.display = '';
            item.classList.remove('hidden');
            visibleCount++;
        } else {
            item.style.display = 'none';
            item.classList.add('hidden');
        }
    });

    console.log('Visible:', visibleCount);

    // Show/hide empty state
    if (visibleCount === 0) {
        emptyState.classList.remove('hidden');
        menuGrid.style.display = 'none';
    } else {
        emptyState.classList.add('hidden');
        menuGrid.style.display = '';
    }
}

    function increaseQty(menuId) {
        const input = document.getElementById('qty-' + menuId);
        input.value = parseInt(input.value) + 1;
        updateTotal();
    }

    function decreaseQty(menuId) {
        const input = document.getElementById('qty-' + menuId);
        if (parseInt(input.value) > 0) {
            input.value = parseInt(input.value) - 1;
            updateTotal();
        }
    }

    function updateTotal() {
        let total = 0;
        let summaryHtml = '';
        let hiddenInputsHtml = '';
        let itemCount = 0;
        let index = 0;

        document.querySelectorAll('.qty-input').forEach(input => {
            const qty = parseInt(input.value) || 0;
            const menuId = input.dataset.menuId;
            const price = parseFloat(input.dataset.price);
            const card = document.getElementById('menu-card-' + menuId);

            if (qty > 0) {
                const subtotal = qty * price;
                total += subtotal;
                itemCount++;

                summaryHtml += `<div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-700">
                    <span class="text-gray-700 dark:text-gray-300">${menuData[menuId].name} <span class="text-primary font-semibold">×${qty}</span></span>
                    <span class="font-semibold text-gray-800 dark:text-white">Rp ${subtotal.toLocaleString('id-ID')}</span>
                </div>`;

                hiddenInputsHtml += `<input type="hidden" name="items[${index}][menu_id]" value="${menuId}">`;
                hiddenInputsHtml += `<input type="hidden" name="items[${index}][jumlah]" value="${qty}">`;
                index++;

                card.classList.add('border-primary', 'shadow-xl', 'ring-2', 'ring-primary', 'ring-offset-2');
            } else {
                card.classList.remove('border-primary', 'shadow-xl', 'ring-2', 'ring-primary', 'ring-offset-2');
            }
        });

        document.getElementById('order-summary').innerHTML = summaryHtml || '<p class="text-center py-4">Belum ada menu dipilih 🤔</p>';
        document.getElementById('total-price').textContent = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('hidden-inputs').innerHTML = hiddenInputsHtml;

        const submitBtn = document.getElementById('submitBtn');
        if (itemCount > 0 && total <= userSaldo) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('bg-gray-300', 'dark:bg-gray-600', 'cursor-not-allowed');
            submitBtn.classList.add('bg-gradient-to-r', 'from-primary', 'to-orange-500', 'hover:shadow-lg', 'hover:scale-105', 'cursor-pointer');
        } else {
            submitBtn.disabled = true;
            submitBtn.classList.add('bg-gray-300', 'dark:bg-gray-600', 'cursor-not-allowed');
            submitBtn.classList.remove('bg-gradient-to-r', 'from-primary', 'to-orange-500', 'hover:shadow-lg', 'hover:scale-105', 'cursor-pointer');
        }

        const totalPriceEl = document.getElementById('total-price');
        if (total > userSaldo && itemCount > 0) {
            totalPriceEl.classList.add('text-red-500');
            totalPriceEl.classList.remove('text-primary');
        } else {
            totalPriceEl.classList.remove('text-red-500');
            totalPriceEl.classList.add('text-primary');
        }
    }
</script>
@endpush
@endsection