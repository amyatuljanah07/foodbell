@extends('layouts.app')
@section('title', 'Manajemen Admin Kantin')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-red-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="container mx-auto px-4 py-6">
        <div class="flex flex-col lg:flex-row gap-6">
            @include('manager.partials.sidebar')
            <main class="flex-1">
                <div class="mb-6">
                    <h1 class="text-2xl font-black text-gray-800 dark:text-white">👨‍💼 Manajemen Admin Kantin</h1>
                    <p class="text-gray-500 text-sm mt-1">Kelola akun admin untuk setiap kantin</p>
                </div>

                @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 dark:bg-green-900/30 border border-green-300 rounded-xl text-green-700 dark:text-green-400 text-sm">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                <div class="mb-4 p-3 bg-red-100 border border-red-300 rounded-xl text-red-700 text-sm">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
                @endif

                <div class="grid lg:grid-cols-3 gap-6">
                    <!-- Form Tambah Admin -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm h-fit">
                        <h2 class="text-base font-bold text-gray-800 dark:text-white mb-4">➕ Tambah Admin Baru</h2>
                        <form action="{{ route('manager.admin.store') }}" method="POST">
                            @csrf
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Nama Lengkap *</label>
                                    <input type="text" name="name" required class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-orange-400 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">NIS/NIP *</label>
                                    <input type="text" name="nis_nip" required class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-orange-400 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Password *</label>
                                    <input type="password" name="password" required class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-orange-400 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Assign ke Kantin</label>
                                    <select name="canteen_id" class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-orange-400 focus:border-transparent">
                                        <option value="">-- Pilih Kantin --</option>
                                        @foreach($canteens as $canteen)
                                        <option value="{{ $canteen->id }}">{{ $canteen->nama_kantin }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl font-bold text-sm hover:shadow-lg transition-all">
                                    Tambah Admin
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Tabel Admin -->
                    <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-sm overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-orange-50 dark:bg-gray-700">
                                    <tr class="text-left text-gray-600 dark:text-gray-300">
                                        <th class="px-4 py-3 font-semibold">Nama</th>
                                        <th class="px-4 py-3 font-semibold">NIS/NIP</th>
                                        <th class="px-4 py-3 font-semibold">Kantin</th>
                                        <th class="px-4 py-3 font-semibold">Status</th>
                                        <th class="px-4 py-3 font-semibold">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                    @forelse($admins as $admin)
                                    <tr class="hover:bg-orange-50/50 dark:hover:bg-gray-750 transition-colors">
                                        <td class="px-4 py-3 font-medium text-gray-800 dark:text-white">{{ $admin->name }}</td>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $admin->nis_nip }}</td>
                                        <td class="px-4 py-3">
                                            @if($admin->canteen)
                                            <span class="text-xs px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full">{{ $admin->canteen->nama_kantin }}</span>
                                            @else
                                            <span class="text-xs text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                                {{ $admin->role === 'admin' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                {{ $admin->role === 'admin' ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-1 flex-wrap">
                                                <!-- Assign Kantin -->
                                                <form action="{{ route('manager.admin.assign', $admin) }}" method="POST" class="flex gap-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="canteen_id" class="text-xs px-1.5 py-1 border border-gray-300 rounded-lg bg-white dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                                        <option value="">- Lepas -</option>
                                                        @foreach($canteens as $canteen)
                                                        <option value="{{ $canteen->id }}" {{ $admin->canteen_id == $canteen->id ? 'selected' : '' }}>
                                                            {{ $canteen->nama_kantin }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit" class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors">Set</button>
                                                </form>

                                                <!-- Reset Password -->
                                                <button onclick="document.getElementById('reset-form-{{ $admin->id }}').classList.toggle('hidden')"
                                                        class="text-xs px-2 py-1 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition-colors">
                                                    Reset PW
                                                </button>

                                                <!-- Toggle Status -->
                                                <form action="{{ route('manager.admin.toggle', $admin) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-xs px-2 py-1 rounded-lg transition-colors
                                                        {{ $admin->role === 'admin' ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                                        {{ $admin->role === 'admin' ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                            </div>

                                            <!-- Reset Password Form (hidden) -->
                                            <div id="reset-form-{{ $admin->id }}" class="hidden mt-2">
                                                <form action="{{ route('manager.admin.reset-password', $admin) }}" method="POST" class="flex gap-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="password" name="password" placeholder="Password baru" required
                                                           class="text-xs px-2 py-1 border border-gray-300 rounded-lg bg-white dark:bg-gray-700 dark:border-gray-600 dark:text-white w-32">
                                                    <button type="submit" class="text-xs px-2 py-1 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors">Reset</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada admin kantin</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-700">
                            {{ $admins->links() }}
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>
@endsection
