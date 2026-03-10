<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" 
      x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))"
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FoodBell') 🔔 - Pre-Order Kantin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-cream dark:bg-dark-bg transition-colors duration-300">
    <!-- Notification Sound -->
    <audio id="notificationSound" preload="auto">
        <source src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" type="audio/mpeg">
    </audio>

    <!-- Confetti Container -->
    <div id="confetti-container" class="fixed inset-0 pointer-events-none z-[100]"></div>

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-white/80 dark:bg-dark-card/80 backdrop-blur-lg border-b border-primary/10 dark:border-primary/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-2 group">
                    <span class="text-3xl group-hover:animate-shake">🔔</span>
                    <span class="text-2xl font-black bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                        FoodBell
                    </span>
                </a>

                <!-- Right Side -->
                <div class="flex items-center gap-3">
                    <!-- Dark Mode Toggle -->
                    <button @click="darkMode = !darkMode" 
                            class="p-2 rounded-xl bg-cream dark:bg-dark-bg hover:scale-110 transition-transform duration-200">
                        <span x-show="!darkMode" class="text-xl">🌙</span>
                        <span x-show="darkMode" x-cloak class="text-xl">☀️</span>
                    </button>

                   

                    @auth
                        <!-- User Menu -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" 
                                    class="flex items-center gap-2 px-3 py-1.5 bg-gradient-to-r from-primary to-primary-dark text-white rounded-2xl font-semibold hover:shadow-lg hover:scale-105 transition-all duration-200">
                                
                                {{-- Profile Photo --}}
                                @if(Auth::user()->foto)
                                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" 
                                         alt="{{ Auth::user()->name }}" 
                                         class="w-8 h-8 rounded-full object-cover border-2 border-white/50">
                                @else
                                    <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-sm font-bold">
                                        {{ Auth::user()->initials }}
                                    </div>
                                @endif
                                
                                <span class="hidden sm:block">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="open" x-cloak @click.away="open = false"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 class="absolute right-0 mt-2 w-56 bg-white dark:bg-dark-card rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden">
                                
                                {{-- User Info with Photo --}}
                                <div class="px-4 py-3 bg-cream dark:bg-dark-bg border-b border-gray-100 dark:border-gray-700 flex items-center gap-3">
                                    @if(Auth::user()->foto)
                                        <img src="{{ asset('storage/' . Auth::user()->foto) }}" 
                                             alt="{{ Auth::user()->name }}" 
                                             class="w-10 h-10 rounded-full object-cover">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-orange-500 flex items-center justify-center text-white font-bold">
                                            {{ Auth::user()->initials }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800 dark:text-dark-text">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-gray-500">{{ Auth::user()->nis_nip }}</p>
                                    </div>
                                </div>
                                
                                {{-- Profile Link --}}
                                <a href="{{ route('profile') }}" class="block px-4 py-3 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 font-medium flex items-center gap-2">
                                    <span>👤</span> Profile Saya
                                </a>
                                
                                @if(Auth::user()->isUser())
                                <div class="px-4 py-3 bg-gradient-to-r from-primary/10 to-secondary/10 dark:from-primary/20 dark:to-secondary/20">
                                    <p class="text-xs text-gray-500 dark:text-gray-400">💰 Saldo</p>
                                    <p class="text-lg font-bold text-primary">Rp {{ number_format(Auth::user()->saldo, 0, ',', '.') }}</p>
                                </div>
                                @endif
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full px-4 py-3 text-left text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 font-medium flex items-center gap-2">
                                        <span>🚪</span> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else


                        <a href="{{ route('login') }}" class="px-5 py-2.5 bg-gradient-to-r from-primary to-primary-dark text-white rounded-2xl font-bold hover:shadow-lg hover:scale-105 transition-all duration-200 flex items-center gap-2">
                            <span>🚀</span> Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="fixed top-20 right-4 z-50 max-w-md">
            <div class="bg-gradient-to-r from-success to-emerald-400 text-white px-6 py-4 rounded-2xl shadow-xl flex items-center gap-3">
                <span class="text-2xl">🎉</span>
                <p class="font-semibold">{{ session('success') }}</p>
                <button @click="show = false" class="ml-auto hover:scale-110 transition-transform">✕</button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="fixed top-20 right-4 z-50 max-w-md">
            <div class="bg-gradient-to-r from-danger to-red-400 text-white px-6 py-4 rounded-2xl shadow-xl flex items-center gap-3">
                <span class="text-2xl">😅</span>
                <p class="font-semibold">{{ session('error') }}</p>
                <button @click="show = false" class="ml-auto hover:scale-110 transition-transform">✕</button>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-12 py-6 bg-white dark:bg-dark-card border-t border-gray-100 dark:border-gray-700">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-gray-500 dark:text-gray-400 font-medium">
                Made with 🧡 by <span class="text-primary font-bold">FoodBell Team</span> © {{ date('Y') }}
            </p>
        </div>
    </footer>

    <script>
        // Confetti Function
        function createConfetti() {
            const container = document.getElementById('confetti-container');
            const colors = ['#FF8A00', '#FF6B6B', '#4ECDC4', '#2ECC71', '#F39C12', '#9B59B6'];
            const emojis = ['🎉', '🎊', '🔔', '🍔', '🍟', '🥤', '⭐', '💫'];
            
            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'absolute animate-confetti';
                confetti.style.left = Math.random() * 100 + 'vw';
                confetti.style.animationDelay = Math.random() * 2 + 's';
                confetti.style.fontSize = (Math.random() * 20 + 15) + 'px';
                confetti.innerHTML = emojis[Math.floor(Math.random() * emojis.length)];
                container.appendChild(confetti);
                
                setTimeout(() => confetti.remove(), 5000);
            }
        }

        // Play notification sound
        function playNotificationSound() {
            const audio = document.getElementById('notificationSound');
            if (audio) {
                audio.currentTime = 0;
                audio.volume = 0.5;
                audio.play().catch(e => console.log('Audio play failed:', e));
            }
        }

        // Trigger confetti on success (if URL has success parameter Or session)
        @if(session('success') && str_contains(session('success'), 'Pesanan berhasil'))
            document.addEventListener('DOMContentLoaded', () => {
                createConfetti();
                playNotificationSound();
            });
        @endif
    </script>
    @stack('scripts')
</body>
</html>
