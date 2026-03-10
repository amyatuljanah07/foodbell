<?php

namespace App\Http\Controllers;

use App\Models\Canteen;
use App\Models\Order;
use App\Models\RevenueSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ManagerController extends Controller
{
    // ===================== DASHBOARD =====================
    public function dashboard()
    {
        $today = today()->toDateString();
        $bulanIni = today()->format('Y-m');

        $totalPendapatanHarian = Order::where('status', 'Selesai')
            ->whereDate('tanggal', $today)->sum('total_harga');

        $totalPendapatanBulanan = Order::where('status', 'Selesai')
            ->whereYear('tanggal', today()->year)
            ->whereMonth('tanggal', today()->month)->sum('total_harga');

        $totalTransaksi = Order::count();
        $totalSaldoSiswa = User::where('role', 'user')->sum('saldo');
        $totalKantin = Canteen::count();
        $totalUser = User::where('role', 'user')->count();

        $canteens = Canteen::withCount('orders')
            ->with(['orders' => function ($q) {
                $q->where('status', 'Selesai');
            }])->get();

        // Grafik pendapatan 7 hari terakhir per kantin
        $grafikData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i)->toDateString();
            $grafikData[] = [
                'tanggal' => today()->subDays($i)->format('d M'),
                'total' => (float) Order::where('status', 'Selesai')
                    ->whereDate('tanggal', $date)->sum('total_harga'),
            ];
        }

        // Pendapatan per kantin bulan ini
        $pendapatanPerKantin = Canteen::get()->map(function ($c) {
            return [
                'nama' => $c->nama_kantin,
                'total' => $c->totalPendapatan(null, today()->format('Y-m')),
            ];
        });

        $revenueSetting = RevenueSetting::getSetting();

        $totalSekolah = $totalPendapatanBulanan * ($revenueSetting->persentase_sekolah / 100);
        $totalPenjual = $totalPendapatanBulanan * ($revenueSetting->persentase_penjual / 100);

        return view('manager.dashboard', compact(
            'totalPendapatanHarian',
            'totalPendapatanBulanan',
            'totalTransaksi',
            'totalSaldoSiswa',
            'totalKantin',
            'totalUser',
            'canteens',
            'grafikData',
            'pendapatanPerKantin',
            'revenueSetting',
            'totalSekolah',
            'totalPenjual'
        ));
    }

    // ===================== MANAJEMEN KANTIN =====================
    public function canteenIndex()
    {
        $canteens = Canteen::withCount(['orders', 'admins'])->paginate(10);
        return view('manager.canteen.index', compact('canteens'));
    }

    public function canteenCreate()
    {
        return view('manager.canteen.create');
    }

    public function canteenStore(Request $request)
    {
        $request->validate([
            'nama_kantin' => 'required|string|max:100',
            'lokasi'      => 'nullable|string|max:255',
            'status'      => 'required|in:aktif,nonaktif',
        ]);

        Canteen::create($request->only('nama_kantin', 'lokasi', 'status'));
        return redirect()->route('manager.canteen.index')->with('success', 'Kantin berhasil ditambahkan!');
    }

    public function canteenEdit(Canteen $canteen)
    {
        return view('manager.canteen.edit', compact('canteen'));
    }

    public function canteenUpdate(Request $request, Canteen $canteen)
    {
        $request->validate([
            'nama_kantin' => 'required|string|max:100',
            'lokasi'      => 'nullable|string|max:255',
            'status'      => 'required|in:aktif,nonaktif',
        ]);

        $canteen->update($request->only('nama_kantin', 'lokasi', 'status'));
        return redirect()->route('manager.canteen.index')->with('success', 'Kantin berhasil diperbarui!');
    }

    public function canteenToggle(Canteen $canteen)
    {
        $canteen->update(['status' => $canteen->status === 'aktif' ? 'nonaktif' : 'aktif']);
        return back()->with('success', 'Status kantin diperbarui!');
    }

    public function canteenShow(Canteen $canteen)
    {
        $totalPendapatan = $canteen->totalPendapatan();
        $totalPesanan = $canteen->totalPesanan();

        // Menu terlaris dari kantin ini
        $menuTerlaris = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->join('menus', 'order_details.menu_id', '=', 'menus.id')
            ->where('orders.canteen_id', $canteen->id)
            ->where('orders.status', 'Selesai')
            ->select('menus.nama_menu', DB::raw('SUM(order_details.jumlah) as total_terjual'))
            ->groupBy('menus.id', 'menus.nama_menu')
            ->orderByDesc('total_terjual')
            ->limit(5)->get();

        $orders = $canteen->orders()->with('user')->latest()->paginate(10);

        return view('manager.canteen.show', compact('canteen', 'totalPendapatan', 'totalPesanan', 'menuTerlaris', 'orders'));
    }

    // ===================== MANAJEMEN ADMIN KANTIN =====================
    public function adminIndex()
    {
        $admins = User::where('role', 'admin')->with('canteen')->paginate(15);
        $canteens = Canteen::where('status', 'aktif')->get();
        return view('manager.admin.index', compact('admins', 'canteens'));
    }

    public function adminStore(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'nis_nip'    => 'required|string|unique:users,nis_nip',
            'password'   => 'required|min:6',
            'canteen_id' => 'nullable|exists:canteens,id',
        ]);

        User::create([
            'name'       => $request->name,
            'nis_nip'    => $request->nis_nip,
            'role'       => 'admin',
            'saldo'      => 0,
            'password'   => Hash::make($request->password),
            'canteen_id' => $request->canteen_id,
        ]);

        return redirect()->route('manager.admin.index')->with('success', 'Admin kantin berhasil ditambahkan!');
    }

    public function adminResetPassword(Request $request, User $user)
    {
        $request->validate(['password' => 'required|min:6']);
        $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password admin berhasil direset!');
    }

    public function adminAssignCanteen(Request $request, User $user)
    {
        $request->validate(['canteen_id' => 'nullable|exists:canteens,id']);
        $user->update(['canteen_id' => $request->canteen_id]);
        return back()->with('success', 'Kantin admin berhasil diperbarui!');
    }

    public function adminToggle(User $user)
    {
        // Toggle antara admin dan admin_inactive menggunakan saldo sebagai flag,
        // atau kita bisa gunakan kolom status terpisah. Kita pakai pendekatan soft:
        // role 'admin' = aktif, role 'admin_inactive' = nonaktif
        $newRole = $user->role === 'admin' ? 'admin_inactive' : 'admin';
        $user->update(['role' => $newRole]);
        return back()->with('success', 'Status admin diperbarui!');
    }

    // ===================== MONITORING KEUANGAN =====================
    public function keuangan(Request $request)
    {
        $tanggal   = $request->get('tanggal');
        $canteenId = $request->get('canteen_id');
        $bulan     = $request->get('bulan', today()->format('Y-m'));

        $query = Order::where('status', 'Selesai');

        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        } else {
            $query->whereYear('tanggal', substr($bulan, 0, 4))
                  ->whereMonth('tanggal', substr($bulan, 5, 2));
        }

        if ($canteenId) {
            $query->where('canteen_id', $canteenId);
        }

        $totalPendapatan = $query->sum('total_harga');
        $totalTransaksi  = $query->count();

        $riwayat = Order::with(['user', 'canteen'])
            ->when($tanggal, fn($q) => $q->whereDate('tanggal', $tanggal))
            ->when(!$tanggal, fn($q) => $q->whereYear('tanggal', substr($bulan, 0, 4))
                                          ->whereMonth('tanggal', substr($bulan, 5, 2)))
            ->when($canteenId, fn($q) => $q->where('canteen_id', $canteenId))
            ->latest()->paginate(20);

        $canteens = Canteen::all();
        $totalSaldoSiswa = User::where('role', 'user')->sum('saldo');

        // Grafik harian dalam bulan ini
        $grafikHarian = [];
        $daysInMonth = today()->daysInMonth;
        $year  = substr($bulan, 0, 4);
        $month = substr($bulan, 5, 2);
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = sprintf('%s-%s-%02d', $year, $month, $d);
            $grafikHarian[] = [
                'tanggal' => $d,
                'total' => (float) Order::where('status', 'Selesai')
                    ->whereDate('tanggal', $date)
                    ->when($canteenId, fn($q) => $q->where('canteen_id', $canteenId))
                    ->sum('total_harga'),
            ];
        }

        // Pendapatan per kantin pada periode ini
        $pendapatanKantin = Canteen::get()->map(function ($c) use ($bulan, $tanggal, $canteenId) {
            $q = $c->orders()->where('status', 'Selesai');
            if ($tanggal) {
                $q->whereDate('tanggal', $tanggal);
            } else {
                $q->whereYear('tanggal', substr($bulan, 0, 4))
                  ->whereMonth('tanggal', substr($bulan, 5, 2));
            }
            return ['nama' => $c->nama_kantin, 'total' => (float) $q->sum('total_harga')];
        });

        $revenueSetting = RevenueSetting::getSetting();
        $bagianSekolah  = $totalPendapatan * ($revenueSetting->persentase_sekolah / 100);
        $bagianPenjual  = $totalPendapatan * ($revenueSetting->persentase_penjual / 100);

        return view('manager.keuangan', compact(
            'totalPendapatan', 'totalTransaksi', 'totalSaldoSiswa',
            'riwayat', 'canteens', 'grafikHarian',
            'pendapatanKantin', 'revenueSetting', 'bagianSekolah', 'bagianPenjual',
            'tanggal', 'bulan', 'canteenId'
        ));
    }

    // ===================== REVENUE SETTING =====================
    public function revenueUpdate(Request $request)
    {
        $request->validate([
            'persentase_sekolah' => 'required|numeric|min:0|max:100',
            'persentase_penjual' => 'required|numeric|min:0|max:100',
        ]);

        $setting = RevenueSetting::getSetting();
        $setting->update([
            'persentase_sekolah' => $request->persentase_sekolah,
            'persentase_penjual' => $request->persentase_penjual,
        ]);

        return back()->with('success', 'Pengaturan pembagian hasil berhasil diperbarui!');
    }
}
