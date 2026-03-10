{{-- filepath: c:\laragon\www\FoodBell\resources\views\user\topup.blade.php --}}
@extends('layouts.app')

@section('title', 'Isi Saldo')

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
                        <a href="{{ route('user.topup') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-primary to-orange-500 text-white font-semibold shadow-lg">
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
                    <h1 class="text-3xl font-bold text-gray-800 dark:text-white">💰 Isi Saldo</h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Top-up saldo menggunakan e-wallet favoritmu</p>
                </div>

                <div class="max-w-2xl">
                    {{-- Saldo Card --}}
                    <div class="bg-gradient-to-br from-primary via-orange-500 to-yellow-500 rounded-3xl p-6 text-white shadow-2xl relative overflow-hidden mb-6">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2"></div>
                        <div class="relative text-center">
                            <p class="text-white/80 text-sm mb-1">Saldo Anda Saat Ini</p>
                            <h2 class="text-4xl font-bold">Rp {{ number_format($user->saldo, 0, ',', '.') }}</h2>
                        </div>
                    </div>

                    {{-- Alert Messages --}}
                    @if(session('success'))
                        <div class="bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-600 text-green-700 dark:text-green-400 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
                            <span>✅</span> {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-100 dark:bg-red-900/30 border border-red-400 dark:border-red-600 text-red-700 dark:text-red-400 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
                            <span>❌</span> {{ session('error') }}
                        </div>
                    @endif

                    {{-- Form Top-up --}}
                    <div class="card rounded-3xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h5 class="text-lg font-bold text-gray-800 dark:text-white flex items-center gap-2">
                                <span>💳</span> Form Top-up
                            </h5>
                        </div>
                        <div class="p-6">
                            <form action="{{ route('user.topup.process') }}" method="POST" id="topupForm">
                                @csrf
                                
                                {{-- Nominal --}}
                                <div class="mb-6">
                                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Pilih Nominal</label>
                                    <div class="grid grid-cols-3 gap-3 mb-4">
                                        @foreach([10000, 20000, 50000, 100000, 200000, 500000] as $nominal)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="jumlah_radio" value="{{ $nominal }}" class="hidden peer nominal-radio">
                                            <div class="py-4 px-4 text-center border-2 border-gray-200 dark:border-gray-600 rounded-2xl peer-checked:border-primary peer-checked:bg-gradient-to-br peer-checked:from-orange-50 peer-checked:to-yellow-50 dark:peer-checked:bg-orange-900/20 hover:border-orange-300 hover:shadow-md transition-all duration-200">
                                                <span class="font-bold text-lg text-gray-700 dark:text-gray-300">{{ number_format($nominal / 1000) }}<span class="text-sm font-normal">rb</span></span>
                                            </div>
                                        </label>
                                        @endforeach
                                    </div>
                                    
                                    {{-- Custom Amount Input --}}
                                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-2xl p-4">
                                        <label class="block text-sm text-gray-600 dark:text-gray-400 mb-2">Atau masukkan nominal lain</label>
                                        <div class="flex items-center gap-3">
                                            <span class="text-gray-500 dark:text-gray-400 font-bold text-lg">Rp</span>
                                            <input type="text" 
                                                   name="jumlah" 
                                                   id="nominal-input" 
                                                   class="flex-1 bg-white dark:bg-gray-800 border-2 border-gray-200 dark:border-gray-600 rounded-xl px-4 py-3 text-lg font-semibold text-gray-800 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary transition-all placeholder:text-gray-400 placeholder:font-normal" 
                                                   placeholder="Contoh: 75000"
                                                   value="{{ old('jumlah') }}"
                                                   oninput="formatNumber(this)">
                                        </div>
                                        <div class="flex items-center justify-between mt-2">
                                            <p class="text-xs text-gray-500 dark:text-gray-400">Min: Rp 10.000 • Max: Rp 1.000.000</p>
                                            <p class="text-xs text-primary font-medium" id="formatted-amount"></p>
                                        </div>
                                    </div>
                                    @error('jumlah')
                                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Metode Pembayaran dengan Logo --}}
                                <div class="mb-6">
                                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Metode Pembayaran</label>
                                    <div class="grid grid-cols-2 gap-4">
                                        {{-- GoPay --}}
                                        <label class="cursor-pointer">
                                            <input type="radio" name="metode" value="gopay" class="hidden peer" {{ old('metode') == 'gopay' ? 'checked' : '' }}>
                                            <div class="py-5 px-4 border-2 border-gray-200 dark:border-gray-600 rounded-2xl peer-checked:border-green-500 peer-checked:bg-green-50 dark:peer-checked:bg-green-900/20 hover:border-green-300 hover:shadow-md transition-all duration-200 flex flex-col items-center gap-3">
                                                <img src="https://upload.wikimedia.org/wikipedia/commons/8/86/Gopay_logo.svg" 
     alt="GoPay" 
     class="h-8 object-contain">
                                                    <path d="M10.3 8.4C5.1 8.4 0.9 12.6 0.9 17.8C0.9 23 5.1 27.2 10.3 27.2C15.5 27.2 19.7 23 19.7 17.8C19.7 12.6 15.5 8.4 10.3 8.4ZM10.3 22.8C7.5 22.8 5.3 20.5 5.3 17.8C5.3 15.1 7.6 12.8 10.3 12.8C13 12.8 15.3 15.1 15.3 17.8C15.3 20.5 13.1 22.8 10.3 22.8Z" fill="#00AED6"/>
                                                    <path d="M30.6 8.4C25.4 8.4 21.2 12.6 21.2 17.8C21.2 23 25.4 27.2 30.6 27.2C33.5 27.2 36.1 25.9 37.8 23.8V26.8H42.1V8.8H37.8V11.8C36.1 9.7 33.5 8.4 30.6 8.4ZM30.9 22.8C28.1 22.8 25.9 20.5 25.9 17.8C25.9 15.1 28.2 12.8 30.9 12.8C33.6 12.8 35.9 15.1 35.9 17.8C35.9 20.5 33.7 22.8 30.9 22.8Z" fill="#00AED6"/>
                                                    <path d="M58.8 8.4C55.9 8.4 53.3 9.7 51.6 11.8V8.8H47.3V31.2H51.6V23.8C53.3 25.9 55.9 27.2 58.8 27.2C64 27.2 68.2 23 68.2 17.8C68.2 12.6 64 8.4 58.8 8.4ZM58.5 22.8C55.7 22.8 53.5 20.5 53.5 17.8C53.5 15.1 55.8 12.8 58.5 12.8C61.2 12.8 63.5 15.1 63.5 17.8C63.5 20.5 61.3 22.8 58.5 22.8Z" fill="#00AED6"/>
                                                    <path d="M76.1 8.8H71.5L65.8 26.8H70.4L71.5 23.4H76.1L77.2 26.8H81.8L76.1 8.8ZM72.5 19.6L73.8 15.3L75.1 19.6H72.5Z" fill="#00AED6"/>
                                                    <circle cx="10.3" cy="17.8" r="3" fill="#00AED6"/>
                                                </svg>
                                                <span class="font-semibold text-gray-700 dark:text-gray-300">GoPay</span>
                                            </div>
                                        </label>

                                        {{-- OVO --}}
                                        <label class="cursor-pointer">
                                            <input type="radio" name="metode" value="ovo" class="hidden peer" {{ old('metode') == 'ovo' ? 'checked' : '' }}>
                                            <div class="py-5 px-4 border-2 border-gray-200 dark:border-gray-600 rounded-2xl peer-checked:border-purple-500 peer-checked:bg-purple-50 dark:peer-checked:bg-purple-900/20 hover:border-purple-300 hover:shadow-md transition-all duration-200 flex flex-col items-center gap-3">
                                                <div class="h-10 flex items-center justify-center">
    <img src="{{ asset('images/ovo.png') }}" 
         alt="OVO" 
         class="h-8 object-contain">
</div>

                                                <span class="font-semibold text-gray-700 dark:text-gray-300">OVO</span>
                                            </div>
                                        </label>

                                        {{-- DANA --}}
                                        <label class="cursor-pointer">
                                            <input type="radio" name="metode" value="dana" class="hidden peer" {{ old('metode') == 'dana' ? 'checked' : '' }}>
                                            <div class="py-5 px-4 border-2 border-gray-200 dark:border-gray-600 rounded-2xl peer-checked:border-blue-500 peer-checked:bg-blue-50 dark:peer-checked:bg-blue-900/20 hover:border-blue-300 hover:shadow-md transition-all duration-200 flex flex-col items-center gap-3">
                                                <img src="https://upload.wikimedia.org/wikipedia/commons/7/72/Logo_dana_blue.svg" 
     alt="DANA" 
     class="h-8 object-contain">
                                                    <path d="M12.8 5.6C6.4 5.6 1.2 10.8 1.2 17.2C1.2 23.6 6.4 28.8 12.8 28.8H17.6V24H12.8C9 24 6 21 6 17.2C6 13.4 9 10.4 12.8 10.4H17.6V5.6H12.8Z" fill="#108EE9"/>
                                                    <path d="M32 5.6L24 28.8H29.2L30.8 24H38.4L40 28.8H45.2L37.2 5.6H32ZM32.4 19.2L34.4 12.8L36.4 19.2H32.4Z" fill="#108EE9"/>
                                                    <path d="M58.4 5.6L50.4 17.6V5.6H45.6V28.8H50.4V21.6L52 19.2L58.4 28.8H64.4L55.2 15.6L63.6 5.6H58.4Z" fill="#108EE9"/>
                                                    <path d="M76 5.6H66.4V28.8H71.2V20H76C79.6 20 82.4 17.2 82.4 13.6V12C82.4 8.4 79.6 5.6 76 5.6ZM77.6 13.6C77.6 14.8 76.8 15.6 75.6 15.6H71.2V10.4H75.6C76.8 10.4 77.6 11.2 77.6 12.4V13.6Z" fill="#108EE9"/>
                                                </svg>
                                                <span class="font-semibold text-gray-700 dark:text-gray-300">DANA</span>
                                            </div>
                                        </label>

                                        {{-- ShopeePay --}}
<label class="cursor-pointer">
    <input type="radio" 
           name="metode" 
           value="shopeepay" 
           class="hidden peer" 
           {{ old('metode') == 'shopeepay' ? 'checked' : '' }}>

    <div class="py-5 px-4 border-2 border-gray-200 dark:border-gray-600 
                rounded-2xl 
                peer-checked:border-orange-500 
                peer-checked:bg-orange-50 
                dark:peer-checked:bg-orange-900/20 
                hover:border-orange-300 
                hover:shadow-md 
                transition-all duration-200 
                flex flex-col items-center gap-3">

        <div class="h-10 flex items-center justify-center">
            <img src="{{ asset('images/sp.png') }}" 
                 alt="ShopeePay" 
                 class="h-8 object-contain">
        </div>

        <span class="font-semibold text-gray-700 dark:text-gray-300">
            ShopeePay
        </span>
    </div>
</label>

                                <button type="submit" class="w-full bg-gradient-to-r from-primary to-orange-500 hover:from-orange-600 hover:to-orange-700 text-white py-4 px-6 rounded-2xl font-bold text-lg flex items-center justify-center gap-2 shadow-lg hover:shadow-xl transition-all transform hover:scale-[1.02]">
                                    <span>💰</span> Top-up Sekarang
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Riwayat Top-up Terbaru --}}
                    @if($topupHistory->count() > 0)
                    <div class="card rounded-3xl overflow-hidden mt-6">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                            <h6 class="font-bold text-gray-800 dark:text-white flex items-center gap-2">
                                <span>📜</span> Riwayat Top-up Terbaru
                            </h6>
                            <a href="{{ route('user.topup.history') }}" class="text-primary hover:text-orange-600 text-sm font-semibold">Lihat Semua →</a>
                        </div>
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($topupHistory as $topup)
                            <div class="px-6 py-4 flex justify-between items-center hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center 
                                        @if($topup->metode == 'gopay') bg-cyan-100 dark:bg-cyan-900/30
                                        @elseif($topup->metode == 'ovo') bg-purple-100 dark:bg-purple-900/30
                                        @elseif($topup->metode == 'dana') bg-blue-100 dark:bg-blue-900/30
                                        @else bg-orange-100 dark:bg-orange-900/30
                                        @endif">
                                        @if($topup->metode == 'gopay')
                                            <svg class="h-5" viewBox="0 0 77 32" fill="none"><circle cx="10" cy="16" r="8" fill="#00AED6"/></svg>
                                        @elseif($topup->metode == 'ovo')
                                            <span class="text-xs font-black text-purple-600">OVO</span>
                                        @elseif($topup->metode == 'dana')
                                            <span class="text-xs font-bold text-blue-500">DANA</span>
                                        @else
                                            <svg class="h-5" viewBox="0 0 32 32" fill="none"><circle cx="16" cy="16" r="12" fill="#EE4D2D"/></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-800 dark:text-white uppercase text-sm">{{ $topup->metode }}</div>
                                        <div class="text-gray-500 dark:text-gray-400 text-xs">{{ $topup->created_at->format('d M Y, H:i') }}</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold text-green-500">
                                        +Rp {{ number_format($topup->jumlah, 0, ',', '.') }}
                                    </div>
                                    <span class="inline-block px-2 py-0.5 text-xs rounded-full font-semibold bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400">
                                        ✓ Sukses
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </main>
        </div>
    </div>
</div>

<script>
    // Format number with thousand separator
    function formatNumber(input) {
        let value = input.value.replace(/\D/g, '');
        input.value = value;
        
        // Update formatted display
        if (value) {
            const formatted = new Intl.NumberFormat('id-ID').format(value);
            document.getElementById('formatted-amount').textContent = 'Rp ' + formatted;
        } else {
            document.getElementById('formatted-amount').textContent = '';
        }
    }

    // Sync radio buttons with input field
    document.querySelectorAll('.nominal-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            const input = document.getElementById('nominal-input');
            input.value = this.value;
            formatNumber(input);
        });
    });

    // Clear radio selection when typing in input
    document.getElementById('nominal-input').addEventListener('input', function() {
        document.querySelectorAll('.nominal-radio').forEach(radio => {
            radio.checked = false;
        });
    });

    // Add visual feedback for payment method selection
    document.querySelectorAll('input[name="metode"]').forEach(radio => {
        radio.addEventListener('change', function() {
            // Remove all selected states
            document.querySelectorAll('input[name="metode"]').forEach(r => {
                r.closest('label').querySelector('div').classList.remove('ring-4', 'ring-opacity-50');
            });
            
            // Add ring to selected
            const container = this.closest('label').querySelector('div');
            if (this.value === 'gopay') {
                container.classList.add('ring-4', 'ring-green-300', 'ring-opacity-50');
            } else if (this.value === 'ovo') {
                container.classList.add('ring-4', 'ring-purple-300', 'ring-opacity-50');
            } else if (this.value === 'dana') {
                container.classList.add('ring-4', 'ring-blue-300', 'ring-opacity-50');
            } else if (this.value === 'shopeepay') {
                container.classList.add('ring-4', 'ring-orange-300', 'ring-opacity-50');
            }
        });
    });
</script>

<style>
    /* Checkmark for selected items */
    input[type="radio"]:checked + div::before {
        content: '✓';
        position: absolute;
        top: 8px;
        right: 8px;
        width: 24px;
        height: 24px;
        background: linear-gradient(135deg, #f97316, #ea580c);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: bold;
        animation: popIn 0.2s ease-out;
    }

    /* GoPay specific checkmark */
    input[name="metode"][value="gopay"]:checked + div::before {
        background: linear-gradient(135deg, #00AED6, #0097b2);
    }

    /* OVO specific checkmark */
    input[name="metode"][value="ovo"]:checked + div::before {
        background: linear-gradient(135deg, #4c1d95, #7c3aed);
    }

    /* DANA specific checkmark */
    input[name="metode"][value="dana"]:checked + div::before {
        background: linear-gradient(135deg, #108EE9, #0066cc);
    }

    /* ShopeePay specific checkmark */
    input[name="metode"][value="shopeepay"]:checked + div::before {
        background: linear-gradient(135deg, #EE4D2D, #d63c1f);
    }

    /* Make parent label relative for checkmark positioning */
    label.cursor-pointer > div {
        position: relative;
    }

    /* Pop animation */
    @keyframes popIn {
        0% {
            transform: scale(0);
            opacity: 0;
        }
        50% {
            transform: scale(1.2);
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    /* Pulse animation on selected */
    input[type="radio"]:checked + div {
        animation: pulse 0.3s ease-out;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(0.98);
        }
        100% {
            transform: scale(1);
        }
    }
</style>
@endsection