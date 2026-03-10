@extends('layouts.app')
@section('title', 'Tambah Kantin')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-red-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="container mx-auto px-4 py-6">
        <div class="flex flex-col lg:flex-row gap-6">
            @include('manager.partials.sidebar')
            <main class="flex-1">
                <div class="mb-6">
                    <a href="{{ route('manager.canteen.index') }}" class="text-sm text-gray-500 hover:text-orange-500">← Kembali</a>
                    <h1 class="text-2xl font-black text-gray-800 dark:text-white mt-2">➕ Tambah Kantin</h1>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm max-w-lg">
                    <form action="{{ route('manager.canteen.store') }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Kantin *</label>
                                <input type="text" name="nama_kantin" value="{{ old('nama_kantin') }}" required
                                       class="w-full px-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-orange-400 focus:border-transparent @error('nama_kantin') border-red-400 @enderror">
                                @error('nama_kantin')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Lokasi</label>
                                <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                                       placeholder="cth: Gedung A Lt.1"
                                       class="w-full px-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-orange-400 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status *</label>
                                <select name="status" class="w-full px-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-orange-400 focus:border-transparent">
                                    <option value="aktif" selected>Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>
                            </div>
                            <button type="submit" class="w-full py-3 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl font-bold hover:shadow-lg transition-all">
                                Simpan Kantin
                            </button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>
</div>
@endsection
