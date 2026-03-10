
@extends('layouts.app')

@section('title', 'Profile Saya')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-cream via-white to-orange-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="container mx-auto px-4 py-6">
        <div class="max-w-2xl mx-auto">
            
            {{-- Header --}}
            <div class="mb-6">
                <a href="{{ route('user.dashboard') }}" class="inline-flex items-center text-gray-600 dark:text-gray-400 hover:text-primary transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>
            </div>

            {{-- Profile Card --}}
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden">
                
                {{-- Banner --}}
                <div class="h-32 bg-gradient-to-r from-primary to-orange-500"></div>
                
                {{-- Profile Content --}}
                <div class="relative px-6 pb-6">
                    
                    {{-- Foto Profile --}}
                    <div class="relative -mt-16 mb-4 flex justify-center">
                        <div class="relative">
                            @if($user->foto)
                                <img src="{{ $user->foto_url }}" 
                                     alt="{{ $user->name }}" 
                                     class="w-32 h-32 rounded-full border-4 border-white dark:border-gray-800 shadow-lg object-cover">
                            @else
                                <div class="w-32 h-32 rounded-full border-4 border-white dark:border-gray-800 shadow-lg bg-gradient-to-br from-primary to-orange-500 flex items-center justify-center">
                                    <span class="text-4xl font-bold text-white">{{ $user->initials }}</span>
                                </div>
                            @endif
                            
                            {{-- Edit Button --}}
                            <button onclick="document.getElementById('foto-input').click()" 
                                    class="absolute bottom-0 right-0 w-10 h-10 bg-white dark:bg-gray-700 rounded-full shadow-lg flex items-center justify-center hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                                <svg class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Form Upload (Hidden) --}}
                    <form id="foto-form" action="{{ route('profile.foto.update') }}" method="POST" enctype="multipart/form-data" class="hidden">
                        @csrf
                        <input type="file" id="foto-input" name="foto" accept="image/jpeg,image/png,image/jpg" onchange="previewAndSubmit(this)">
                    </form>

                    {{-- User Info --}}
                    <div class="text-center mb-6">
                        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $user->name }}</h1>
                        <p class="text-gray-500 dark:text-gray-400">{{ $user->nis_nip }}</p>
                        <span class="inline-block mt-2 px-3 py-1 bg-orange-100 dark:bg-orange-900/30 text-primary text-sm font-medium rounded-full">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>

                    

                    {{-- Actions --}}
                    @if($user->foto)
                    <div class="flex justify-center">
                        <form action="{{ route('profile.foto.delete') }}" method="POST" onsubmit="return confirm('Hapus foto profile?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-600 text-sm font-medium flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Hapus Foto
                            </button>
                        </form>
                    </div>
                    @endif

                </div>
            </div>

            {{-- Alert Messages --}}
            @if(session('success'))
            <div class="mt-4 p-4 bg-green-100 dark:bg-green-900/30 border border-green-300 dark:border-green-700 rounded-xl text-green-700 dark:text-green-400">
                {{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="mt-4 p-4 bg-red-100 dark:bg-red-900/30 border border-red-300 dark:border-red-700 rounded-xl text-red-700 dark:text-red-400">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
            @endif

        </div>
    </div>
</div>

{{-- Preview Modal --}}
<div id="preview-modal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 max-w-xs mx-4">
        <h3 class="text-base font-semibold text-gray-800 dark:text-white mb-3 text-center">
            Preview Foto
        </h3>

        <img id="preview-image" 
             src="" 
             alt="Preview" 
             class="w-32 h-32 rounded-full object-cover mx-auto mb-3">

        <div class="flex gap-2">
            <button onclick="cancelUpload()" 
                class="flex-1 px-3 py-1.5 text-sm border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                Batal
            </button>

            <button onclick="submitUpload()" 
                class="flex-1 px-3 py-1.5 text-sm bg-primary hover:bg-orange-600 text-white rounded-lg font-medium transition-colors">
                Simpan
            </button>
        </div>
    </div>
</div>

<script>
    function previewAndSubmit(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            
            // Validate file size (max 2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file maksimal 2MB');
                input.value = '';
                return;
            }

            // Show preview
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-image').src = e.target.result;
                document.getElementById('preview-modal').classList.remove('hidden');
                document.getElementById('preview-modal').classList.add('flex');
            }
            reader.readAsDataURL(file);
        }
    }

    function cancelUpload() {
        document.getElementById('foto-input').value = '';
        document.getElementById('preview-modal').classList.add('hidden');
        document.getElementById('preview-modal').classList.remove('flex');
    }

    function submitUpload() {
        document.getElementById('foto-form').submit();
    }
</script>
@endsection