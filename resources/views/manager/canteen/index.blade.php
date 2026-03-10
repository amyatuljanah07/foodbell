@extends('layouts.app')
@section('title', 'Manajemen Kantin')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-red-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="container mx-auto px-4 py-6">
        <div class="flex flex-col lg:flex-row gap-6">
            @include('manager.partials.sidebar')

            <main class="flex-1">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-2xl font-black text-gray-800 dark:text-white">🏪 Manajemen Kantin</h1>
                        <p class="text-gray-500 text-sm mt-1">Kelola semua kantin yang terdaftar</p>
                    </div>
                    <a href="{{ route('manager.canteen.create') }}"
                       class="px-4 py-2 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl font-semibold text-sm hover:shadow-lg transition-all">
                        + Tambah Kantin
                    </a>
                </div>

                @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 dark:bg-green-900/30 border border-green-300 dark:border-green-700 rounded-xl text-green-700 dark:text-green-400 text-sm">
                    {{ session('success') }}
                </div>
                @endif

                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-orange-50 dark:bg-gray-700">
                                <tr class="text-left text-gray-600 dark:text-gray-300">
                                    <th class="px-4 py-3 font-semibold">Nama Kantin</th>
                                    <th class="px-4 py-3 font-semibold">Lokasi</th>
                                    <th class="px-4 py-3 font-semibold">Admin</th>
                                    <th class="px-4 py-3 font-semibold">Total Pesanan</th>
                                    <th class="px-4 py-3 font-semibold">Status</th>
                                    <th class="px-4 py-3 font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @forelse($canteens as $canteen)
                                <tr class="hover:bg-orange-50/50 dark:hover:bg-gray-750 transition-colors">
                                    <td class="px-4 py-3 font-semibold text-gray-800 dark:text-white">{{ $canteen->nama_kantin }}</td>
                                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $canteen->lokasi ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-0.5 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-full text-xs">
                                            {{ $canteen->admins_count }} admin
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $canteen->orders_count }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 rounded-full text-xs font-medium
                                            {{ $canteen->status === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ ucfirst($canteen->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('manager.canteen.show', $canteen) }}" class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors">Detail</a>
                                            <a href="{{ route('manager.canteen.edit', $canteen) }}" class="text-xs px-2 py-1 bg-orange-100 text-orange-700 rounded-lg hover:bg-orange-200 transition-colors">Edit</a>
                                            <form action="{{ route('manager.canteen.toggle', $canteen) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-xs px-2 py-1 rounded-lg transition-colors
                                                    {{ $canteen->status === 'aktif' ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                                    {{ $canteen->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada kantin terdaftar</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-700">
                        {{ $canteens->links() }}
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>
@endsection
