@extends('layouts.app')

@section('title', 'Manager Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-red-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="container mx-auto px-4 py-6">
        <div class="flex flex-col lg:flex-row gap-6">

            @include('manager.partials.sidebar')

            <!-- Main Content -->
            <main class="flex-1">
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                        📊 Dashboard Manager
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">
                        Selamat datang, {{ Auth::user()->name }}! 👋
                    </p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-sm border border-orange-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Pendapatan Hari Ini</p>
                        <p class="text-xl font-black text-orange-500">Rp {{ number_format($totalPendapatanHarian, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-400 mt-1">📅 {{ today()->format('d M Y') }}</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-sm border border-orange-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Pendapatan Bulan Ini</p>
                        <p class="text-xl font-black text-green-500">Rp {{ number_format($totalPendapatanBulanan, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-400 mt-1">📆 {{ today()->format('M Y') }}</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-sm border border-orange-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Total Transaksi</p>
                        <p class="text-xl font-black text-blue-500">{{ number_format($totalTransaksi) }}</p>
                        <p class="text-xs text-gray-400 mt-1">🧾 Semua waktu</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-sm border border-orange-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Total Saldo Siswa</p>
                        <p class="text-xl font-black text-purple-500">Rp {{ number_format($totalSaldoSiswa, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-400 mt-1">👥 {{ $totalUser }} pengguna</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-sm border border-orange-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Jumlah Kantin</p>
                        <p class="text-xl font-black text-yellow-500">{{ $totalKantin }}</p>
                        <p class="text-xs text-gray-400 mt-1">🏪 Terdaftar</p>
                    </div>
                    <div class="bg-gradient-to-br from-orange-500 to-red-500 rounded-2xl p-4 shadow-sm text-white">
                        <p class="text-xs text-white/80 mb-1">Bagian Sekolah (Bln Ini)</p>
                        <p class="text-xl font-black">Rp {{ number_format($totalSekolah, 0, ',', '.') }}</p>
                        <p class="text-xs text-white/60 mt-1">{{ $revenueSetting->persentase_sekolah }}% dari pendapatan</p>
                    </div>
                </div>

                <!-- Grafik 7 Hari Terakhir -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm mb-6">
                    <h2 class="text-lg font-bold text-gray-800 dark:text-white mb-4">📈 Pendapatan 7 Hari Terakhir</h2>
                    <canvas id="grafikPendapatan" height="100"></canvas>
                </div>

                <!-- Pendapatan Per Kantin -->
                <div class="grid lg:grid-cols-2 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm">
                        <h2 class="text-lg font-bold text-gray-800 dark:text-white mb-4">🏪 Pendapatan Per Kantin <span class="text-sm font-normal text-gray-500">(Bulan Ini)</span></h2>
                        <div class="space-y-3">
                            @forelse($pendapatanPerKantin as $item)
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-700 dark:text-gray-300">{{ $item['nama'] }}</span>
                                <span class="text-sm font-bold text-orange-500">Rp {{ number_format($item['total'], 0, ',', '.') }}</span>
                            </div>
                            @empty
                            <p class="text-sm text-gray-400 text-center py-4">Belum ada data kantin</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Revenue Sharing Setting -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm">
                        <h2 class="text-lg font-bold text-gray-800 dark:text-white mb-4">⚙️ Pengaturan Pembagian Hasil</h2>
                        <form action="{{ route('manager.revenue.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        🏫 Persentase Sekolah (%)
                                    </label>
                                    <input type="number" name="persentase_sekolah" step="0.01" min="0" max="100"
                                           value="{{ $revenueSetting->persentase_sekolah }}"
                                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-orange-400 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        🏪 Persentase Penjual (%)
                                    </label>
                                    <input type="number" name="persentase_penjual" step="0.01" min="0" max="100"
                                           value="{{ $revenueSetting->persentase_penjual }}"
                                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-orange-400 focus:border-transparent">
                                </div>
                                <button type="submit"
                                        class="w-full py-2.5 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl font-semibold hover:shadow-lg transition-all">
                                    Simpan Pengaturan
                                </button>
                            </div>
                        </form>

                        <!-- Summary -->
                        <div class="mt-4 p-3 bg-orange-50 dark:bg-gray-700 rounded-xl">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Bulan ini:</p>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-700 dark:text-gray-300">🏫 Bagian Sekolah</span>
                                <span class="font-bold text-orange-500">Rp {{ number_format($totalSekolah, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm mt-1">
                                <span class="text-gray-700 dark:text-gray-300">🏪 Bagian Penjual</span>
                                <span class="font-bold text-green-500">Rp {{ number_format($totalPenjual, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Ringkasan Kantin -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-gray-800 dark:text-white">📋 Ringkasan Semua Kantin</h2>
                        <a href="{{ route('manager.canteen.index') }}" class="text-sm text-orange-500 hover:underline">Kelola →</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-700">
                                    <th class="pb-3 font-semibold">Kantin</th>
                                    <th class="pb-3 font-semibold">Lokasi</th>
                                    <th class="pb-3 font-semibold">Status</th>
                                    <th class="pb-3 font-semibold">Total Pesanan</th>
                                    <th class="pb-3 font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                                @forelse($canteens as $canteen)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                                    <td class="py-3 font-medium text-gray-800 dark:text-white">{{ $canteen->nama_kantin }}</td>
                                    <td class="py-3 text-gray-600 dark:text-gray-400">{{ $canteen->lokasi ?? '-' }}</td>
                                    <td class="py-3">
                                        <span class="px-2 py-1 rounded-full text-xs font-medium
                                            {{ $canteen->status === 'aktif' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' }}">
                                            {{ ucfirst($canteen->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-gray-700 dark:text-gray-300">{{ $canteen->orders_count }}</td>
                                    <td class="py-3">
                                        <a href="{{ route('manager.canteen.show', $canteen) }}" class="text-orange-500 hover:underline text-xs">Detail →</a>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="py-8 text-center text-gray-400">Belum ada kantin</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const grafikData = @json($grafikData);
    const ctx = document.getElementById('grafikPendapatan').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: grafikData.map(d => d.tanggal),
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: grafikData.map(d => d.total),
                backgroundColor: 'rgba(249, 115, 22, 0.2)',
                borderColor: 'rgba(249, 115, 22, 1)',
                borderWidth: 2,
                borderRadius: 8,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => 'Rp ' + ctx.raw.toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') }
                }
            }
        }
    });
</script>
@endpush
@endsection
