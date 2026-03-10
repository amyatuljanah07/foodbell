@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-[calc(100vh-8rem)] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <!-- Fun Header -->
        <div class="text-center mb-8">
            <div class="inline-block animate-bounce-slow">
                <span class="text-7xl">🔔</span>
            </div>
            <h1 class="text-3xl font-black mt-4 bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                Selamat Datang! 👋
            </h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2 font-medium">
                Pre-Order Kantin Sekolah 🍔🍟🥤
            </p>
        </div>

        <!-- Login Card -->
        <div class="bg-white dark:bg-dark-card rounded-3xl shadow-xl p-8 border border-gray-100 dark:border-gray-700">
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-2xl">
                    <div class="flex items-center gap-2 text-red-600 dark:text-red-400 font-semibold mb-2">
                        <span>😅</span> Oops!
                    </div>
                    <ul class="text-sm text-red-500 dark:text-red-400 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                
                <!-- NIS/NIP Field -->
                <div>
                    <label for="nis_nip" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                        🆔 NIS/NIP
                    </label>
                    <input type="text" id="nis_nip" name="nis_nip" value="{{ old('nis_nip') }}"
                           class="w-full px-5 py-4 bg-cream dark:bg-dark-bg border-2 border-gray-200 dark:border-gray-600 rounded-2xl font-medium text-gray-800 dark:text-dark-text placeholder-gray-400 focus:border-primary focus:ring-4 focus:ring-primary/20 outline-none transition-all duration-200"
                           placeholder="Masukkan NIS atau NIP kamu" required autofocus>
                </div>

                <!-- Password Field -->
                <div x-data="{ show: false }">
                    <label for="password" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                        🔒 Password
                    </label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" id="password" name="password"
                               class="w-full px-5 py-4 bg-cream dark:bg-dark-bg border-2 border-gray-200 dark:border-gray-600 rounded-2xl font-medium text-gray-800 dark:text-dark-text placeholder-gray-400 focus:border-primary focus:ring-4 focus:ring-primary/20 outline-none transition-all duration-200 pr-14"
                               placeholder="Masukkan password" required>
                        <button type="button" @click="show = !show" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-xl hover:scale-110 transition-transform">
                            <span x-show="!show">👁️</span>
                            <span x-show="show" x-cloak>🙈</span>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center gap-2">
                    <input type="checkbox" id="remember" name="remember" 
                           class="w-5 h-5 rounded-lg border-2 border-gray-300 text-primary focus:ring-primary/20 cursor-pointer">
                    <label for="remember" class="text-gray-600 dark:text-gray-400 font-medium cursor-pointer">
                        Ingat saya 💾
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full py-4 bg-gradient-to-r from-primary to-primary-dark text-white text-lg font-bold rounded-2xl hover:shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2">
                    <span>🚀</span> Masuk Sekarang!
                </button>
            </form>

            <!-- Divider -->
            <div class="flex items-center gap-4 my-6">
                <div class="flex-1 h-px bg-gray-200 dark:bg-gray-600"></div>
                <span class="text-gray-400 text-sm font-medium">atau</span>
                <div class="flex-1 h-px bg-gray-200 dark:bg-gray-600"></div>
            </div>

            <!-- Register Link -->
            <p class="text-center text-gray-600 dark:text-gray-400 font-medium">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-primary hover:text-primary-dark font-bold hover:underline transition-colors">
                    Daftar sekarang! ✨
                </a>
            </p>
        </div>

        <!-- Fun Footer -->
        <div class="text-center mt-6">
            <p class="text-gray-400 text-sm">
                🍽️ Pesan dulu, makan tanpa antre! 🎉
            </p>
        </div>
    </div>
</div>
@endsection
