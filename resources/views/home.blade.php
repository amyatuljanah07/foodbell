@extends('layouts.app')

@section('title', 'Selamat Datang')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-cream via-white to-orange-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <!-- Hero Section -->
    <div class="container mx-auto px-4 py-12 lg:py-20">
        <div class="text-center max-w-4xl mx-auto">
            <!-- Logo Animation -->
            <div class="mb-8">
                <span class="text-8xl animate-bounce-slow inline-block">🔔</span>
                <h1 class="text-5xl lg:text-6xl font-bold mt-4 bg-gradient-to-r from-primary via-orange-500 to-yellow-500 bg-clip-text text-transparent">
                    FoodBell
                </h1>
                <p class="text-xl text-gray-600 dark:text-gray-300 mt-3">
                    ✨ Sistem Pre-Order Kantin Sekolah ✨
                </p>
            </div>

            <!-- Main Card -->
            <div class="card rounded-3xl shadow-2xl p-8 lg:p-12 backdrop-blur-sm">
                <!-- Features -->
                <div class="grid md:grid-cols-3 gap-8 mb-10">
                    <div class="text-center group">
                        <div class="w-20 h-20 mx-auto bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform shadow-lg">
                            <span class="text-4xl">⏰</span>
                        </div>
                        <h3 class="font-bold text-lg text-gray-800 dark:text-white">Hemat Waktu</h3>
                        <p class="text-gray-500 dark:text-gray-400 text-sm mt-2">Pesan makanan sebelum istirahat, tidak perlu antre lagi!</p>
                    </div>
                    <div class="text-center group">
                        <div class="w-20 h-20 mx-auto bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform shadow-lg">
                            <span class="text-4xl">💰</span>
                        </div>
                        <h3 class="font-bold text-lg text-gray-800 dark:text-white">Pembayaran Mudah</h3>
                        <p class="text-gray-500 dark:text-gray-400 text-sm mt-2">Bayar dengan saldo virtual, praktis dan aman!</p>
                    </div>
                    <div class="text-center group">
                        <div class="w-20 h-20 mx-auto bg-gradient-to-br from-primary to-yellow-500 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform shadow-lg">
                            <span class="text-4xl">🔔</span>
                        </div>
                        <h3 class="font-bold text-lg text-gray-800 dark:text-white">Notifikasi Real-time</h3>
                        <p class="text-gray-500 dark:text-gray-400 text-sm mt-2">Dapatkan notifikasi saat pesanan siap diambil!</p>
                    </div>
                </div>

                <div class="border-t border-gray-200 dark:border-gray-700 my-8"></div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    @guest
                        <a href="{{ route('login') }}" class="btn-primary px-8 py-4 text-lg rounded-2xl inline-flex items-center justify-center gap-2 shadow-lg hover:shadow-xl transform hover:scale-105 transition-all">
                            🚀 Login Sekarang
                        </a>
                        <a href="{{ route('register') }}" class="bg-white dark:bg-gray-700 text-primary dark:text-orange-400 border-2 border-primary dark:border-orange-400 px-8 py-4 text-lg rounded-2xl font-semibold inline-flex items-center justify-center gap-2 hover:bg-orange-50 dark:hover:bg-gray-600 transform hover:scale-105 transition-all">
                            📝 Daftar Gratis
                        </a>
                    @else
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn-primary px-8 py-4 text-lg rounded-2xl inline-flex items-center justify-center gap-2 shadow-lg hover:shadow-xl transform hover:scale-105 transition-all">
                                ⚙️ Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('user.dashboard') }}" class="btn-primary px-8 py-4 text-lg rounded-2xl inline-flex items-center justify-center gap-2 shadow-lg hover:shadow-xl transform hover:scale-105 transition-all">
                                🏠 Ke Dashboard
                            </a>
                        @endif
                    @endguest
                </div>
            </div>

            <!-- How to Use -->
            <div class="mt-16">
                <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-8">
                    📚 Cara Penggunaan
                </h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6">
                    <div class="card rounded-2xl p-6 hover:shadow-xl transition-all group hover:-translate-y-2">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary to-orange-600 rounded-full flex items-center justify-center text-white font-bold text-xl mx-auto mb-4 group-hover:scale-110 transition-transform">
                            1
                        </div>
                        <h4 class="font-bold text-gray-800 dark:text-white">Login 🔐</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Masuk dengan NIS/NIP</p>
                    </div>
                    <div class="card rounded-2xl p-6 hover:shadow-xl transition-all group hover:-translate-y-2">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary to-orange-600 rounded-full flex items-center justify-center text-white font-bold text-xl mx-auto mb-4 group-hover:scale-110 transition-transform">
                            2
                        </div>
                        <h4 class="font-bold text-gray-800 dark:text-white">Pilih Menu 🍔</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Pilih makanan & minuman</p>
                    </div>
                    <div class="card rounded-2xl p-6 hover:shadow-xl transition-all group hover:-translate-y-2">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary to-orange-600 rounded-full flex items-center justify-center text-white font-bold text-xl mx-auto mb-4 group-hover:scale-110 transition-transform">
                            3
                        </div>
                        <h4 class="font-bold text-gray-800 dark:text-white">Bayar 💳</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Bayar dengan saldo</p>
                    </div>
                    <div class="card rounded-2xl p-6 hover:shadow-xl transition-all group hover:-translate-y-2">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary to-orange-600 rounded-full flex items-center justify-center text-white font-bold text-xl mx-auto mb-4 group-hover:scale-110 transition-transform">
                            4
                        </div>
                        <h4 class="font-bold text-gray-800 dark:text-white">Ambil 🎉</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Ambil saat istirahat</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-8 text-gray-500 dark:text-gray-400">
        <p>© {{ date('Y') }} FoodBell - Pre-Order Kantin Sekolah 🔔</p>
        <p class="text-sm mt-2">Made with ❤️ for Students</p>
    </footer>
</div>
@endsection
