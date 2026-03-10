@extends('layouts.app')
@section('title', 'Monitoring Keuangan')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-red-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="container mx-auto px-4 py-6">
        <div class="flex flex-col lg:flex-row gap-6">
            @include('manager.partials.sidebar')
            <main class="flex-1">
                <div class="mb-6">
                    <h1 class="text-2xl font-black text-gray-800 dark:text-white">💰 Monitoring Keuangan Global</h1>
                    <p class="text-gray-500 text-sm mt-1">Pantau seluruh transaksi keuangan FoodBell</p>
                </div>

                <!-- Filter -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-sm mb-6">
                    <form method="GET" action="{{ route('manager.keuangan') }}" class="flex flex-wrap gap-3 items-end">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Bulan</label>
                            <input type="month" name="bulan" value="{{ $bulan }}"
                                   class="px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-orange-400">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Tanggal Spesifik</label>
                            <input type="date" name="tanggal" value="{{ $tanggal }}"
                                   class="px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-orange-400">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Kantin</label>
                            <select name="canteen_id" class="px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-orange-400">
                                <option value="">Semua Kantin</option>
                                @foreach($canteens as $canteen)
                                <option value="{{ $canteen->id }}" {{ $canteenId == $canteen->id ? 'selected' : '' }}>{{ $canteen->nama_kantin }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl text-sm font-semibold hover:shadow-lg transition-all">
                            Filter
                        </button>
                        <a href="{{ route('manager.keuangan') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-xl text-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            Reset
                        </a>
                    </form>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-sm">
                        <p class="text-xs text-gray-500 mb-1">Total Pendapatan</p>
                        <p class="text-lg font-black text-orange-500">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-sm">
                        <p class="text-xs text-gray-500 mb-1">Total Transaksi</p>
                        <p class="text-lg font-black text-blue-500">{{ number_format($totalTransaksi) }}</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-sm">
                        <p class="text-xs text-gray-500 mb-1">Bagian Sekolah ({{ $revenueSetting->persentase_sekolah }}%)</p>
                        <p class="text-lg font-black text-green-500">Rp {{ number_format($bagianSekolah, 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-sm">
                        <p class="text-xs text-gray-500 mb-1">Bagian Penjual ({{ $revenueSetting->persentase_penjual }}%)</p>
                        <p class="text-lg font-black text-purple-500">Rp {{ number_format($bagianPenjual, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="grid lg:grid-cols-3 gap-6 mb-6">
                    <!-- Grafik Harian -->
                    <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm">
                        <h2 class="text-base font-bold text-gray-800 dark:text-white mb-4">📈 Grafik Pendapatan Harian</h2>
                        <canvas id="grafikHarian" height="120"></canvas>
                    </div>

                    <!-- Per Kantin -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm">
                        <h2 class="text-base font-bold text-gray-800 dark:text-white mb-4">🏪 Per Kantin</h2>
                        <div class="space-y-3">
                            @forelse($pendapatanKantin as $item)
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="text-gray-600 dark:text-gray-400">{{ $item['nama'] }}</span>
                                    <span class="font-bold text-orange-500">Rp {{ number_format($item['total'], 0, ',', '.') }}</span>
                                </div>
                                @if($totalPendapatan > 0)
                                <div class="h-1.5 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-orange-400 to-red-400 rounded-full" style="width: {{ ($item['total'] / $totalPendapatan) * 100 }}%"></div>
                                </div>
                                @endif
                            </div>
                            @empty
                            <p class="text-sm text-gray-400 text-center py-4">Belum ada data</p>
                            @endforelse
                        </div>

                        <!-- Total Saldo Siswa -->
                        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                            <p class="text-xs text-gray-500">💰 Total Saldo Siswa</p>
                            <p class="text-base font-black text-purple-500 mt-1">Rp {{ number_format($totalSaldoSiswa, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Tabel Riwayat -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm">
                    <h2 class="text-base font-bold text-gray-800 dark:text-white mb-4">📋 Riwayat Transaksi</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-700">
                                    <th class="pb-3 font-semibold">Kode</th>
                                    <th class="pb-3 font-semibold">Pelanggan</th>
                                    <th class="pb-3 font-semibold">Kantin</th>
                                    <th class="pb-3 font-semibold">Total</th>
                                    <th class="pb-3 font-semibold">Status</th>
                                    <th class="pb-3 font-semibold">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                                @forelse($riwayat as $order)
                                <tr class="hover:bg-orange-50/50 dark:hover:bg-gray-750 transition-colors">
                                    <td class="py-2.5 font-mono text-xs text-gray-600 dark:text-gray-400">{{ $order->kode_pesanan }}</td>
                                    <td class="py-2.5 text-gray-700 dark:text-gray-300">{{ $order->user->name ?? '-' }}</td>
                                    <td class="py-2.5 text-gray-600 dark:text-gray-400">{{ $order->canteen->nama_kantin ?? '-' }}</td>
                                    <td class="py-2.5 font-semibold text-orange-500">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                    <td class="py-2.5">
                                        <span class="px-2 py-0.5 rounded-full text-xs
                                            {{ $order->status === 'Selesai' ? 'bg-green-100 text-green-700' : ($order->status === 'Sedang Disiapkan' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700') }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 text-gray-500 text-xs">{{ $order->tanggal->format('d M Y') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="py-8 text-center text-gray-400">Belum ada transaksi</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $riwayat->links() }}</div>
                </div>
            </main>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const grafikHarian = @json($grafikHarian);
    const ctx = document.getElementById('grafikHarian').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: grafikHarian.map(d => d.tanggal),
            datasets: [{
                label: 'Pendapatan',
                data: grafikHarian.map(d => d.total),
                backgroundColor: 'rgba(249, 115, 22, 0.1)',
                borderColor: 'rgba(249, 115, 22, 1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgba(249, 115, 22, 1)',
                pointRadius: 3,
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
