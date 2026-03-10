@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="min-h-[calc(100vh-8rem)] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <!-- Fun Header -->
        <div class="text-center mb-8">
            <div class="inline-block animate-float">
                <span class="text-6xl">🎉</span>
            </div>
            <h1 class="text-3xl font-black mt-4 bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                Gabung Sekarang! 🚀
            </h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2 font-medium">
                Daftar dan nikmati kemudahan pesan makanan 🍕
            </p>
        </div>

        <!-- Register Card -->
        <div class="bg-white dark:bg-dark-card rounded-3xl shadow-xl p-8 border border-gray-100 dark:border-gray-700">
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-2xl">
                    <div class="flex items-center gap-2 text-red-600 dark:text-red-400 font-semibold mb-2">
                        <span>😅</span> Oops, ada yang salah!
                    </div>
                    <ul class="text-sm text-red-500 dark:text-red-400 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                
                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                        👤 Nama Lengkap
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           class="w-full px-5 py-3.5 bg-cream dark:bg-dark-bg border-2 border-gray-200 dark:border-gray-600 rounded-2xl font-medium text-gray-800 dark:text-dark-text placeholder-gray-400 focus:border-primary focus:ring-4 focus:ring-primary/20 outline-none transition-all duration-200"
                           placeholder="Nama lengkap kamu" required>
                </div>

                <!-- NIS/NIP Field -->
                <div>
                    <label for="nis_nip" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                        🆔 NIS/NIP
                    </label>
                    <input type="text" id="nis_nip" name="nis_nip" value="{{ old('nis_nip') }}"
                           class="w-full px-5 py-3.5 bg-cream dark:bg-dark-bg border-2 border-gray-200 dark:border-gray-600 rounded-2xl font-medium text-gray-800 dark:text-dark-text placeholder-gray-400 focus:border-primary focus:ring-4 focus:ring-primary/20 outline-none transition-all duration-200"
                           placeholder="NIS untuk siswa, NIP untuk guru" required>
                    <p class="text-xs text-gray-400 mt-1 pl-2">📝 NIS untuk siswa, NIP untuk guru</p>
                </div>

                <!-- Password Field -->
                <div x-data="{ show: false }">
                    <label for="password" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                        🔒 Password
                    </label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" id="password" name="password"
                               class="w-full px-5 py-3.5 bg-cream dark:bg-dark-bg border-2 border-gray-200 dark:border-gray-600 rounded-2xl font-medium text-gray-800 dark:text-dark-text placeholder-gray-400 focus:border-primary focus:ring-4 focus:ring-primary/20 outline-none transition-all duration-200 pr-14"
                               placeholder="Minimal 6 karakter" required>
                        <button type="button" @click="show = !show" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-lg hover:scale-110 transition-transform">
                            <span x-show="!show">👁️</span>
                            <span x-show="show" x-cloak>🙈</span>
                        </button>
                    </div>
                </div>

                <!-- Confirm Password Field -->
                <div x-data="{ show: false }">
                    <label for="password_confirmation" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                        🔐 Ulangi Password
                    </label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" id="password_confirmation" name="password_confirmation"
                               class="w-full px-5 py-3.5 bg-cream dark:bg-dark-bg border-2 border-gray-200 dark:border-gray-600 rounded-2xl font-medium text-gray-800 dark:text-dark-text placeholder-gray-400 focus:border-primary focus:ring-4 focus:ring-primary/20 outline-none transition-all duration-200 pr-14"
                               placeholder="Ketik ulang password" required>
                        <button type="button" @click="show = !show" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-lg hover:scale-110 transition-transform">
                            <span x-show="!show">👁️</span>
                            <span x-show="show" x-cloak>🙈</span>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full py-4 mt-2 bg-gradient-to-r from-primary to-secondary text-white text-lg font-bold rounded-2xl hover:shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2">
                    <span>✨</span> Daftar Sekarang!
                </button>
            </form>

            <!-- Divider -->
            <div class="flex items-center gap-4 my-6">
                <div class="flex-1 h-px bg-gray-200 dark:bg-gray-600"></div>
                <span class="text-gray-400 text-sm font-medium">atau</span>
                <div class="flex-1 h-px bg-gray-200 dark:bg-gray-600"></div>
            </div>

            <!-- Login Link -->
            <p class="text-center text-gray-600 dark:text-gray-400 font-medium">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-primary hover:text-primary-dark font-bold hover:underline transition-colors">
                    Login di sini! 🚀
                </a>
            </p>
        </div>
    </div>
</div>
@endsection

