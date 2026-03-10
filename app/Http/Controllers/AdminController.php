<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $today = today();
        
        // Today's statistics
        $todayOrders = Order::whereDate('tanggal', $today)->count();
        $todayRevenue = Order::whereDate('tanggal', $today)->sum('total_harga');
        $todayCompletedOrders = Order::whereDate('tanggal', $today)->where('status', 'Selesai')->count();
        
        // Best selling menu today
        $bestSellingMenu = OrderDetail::whereHas('order', function ($query) use ($today) {
            $query->whereDate('tanggal', $today);
        })
        ->selectRaw('menu_id, SUM(jumlah) as total_sold')
        ->groupBy('menu_id')
        ->orderByDesc('total_sold')
        ->with('menu')
        ->first();

        // Last 7 days revenue for chart
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $revenue = Order::whereDate('tanggal', $date)->sum('total_harga');
            $chartData[] = [
                'date' => $date->format('d/m'),
                'revenue' => (float) $revenue,
            ];
        }

        // Pending orders count
        $pendingOrders = Order::whereIn('status', ['Sedang Disiapkan', 'Siap Diambil'])->count();
        
        return view('admin.dashboard', compact(
            'todayOrders', 
            'todayRevenue', 
            'todayCompletedOrders',
            'bestSellingMenu',
            'chartData',
            'pendingOrders'
        ));
    }

    // Menu Management
    public function menuIndex(Request $request)
{
    $query = Menu::query();
    
    if ($request->has('kategori') && $request->kategori) {
        $query->where('kategori', $request->kategori);
    }
    
    $menus = $query->orderBy('created_at', 'desc')->paginate(10);
    
    return view('admin.menu.index', compact('menus'));
}

    public function menuCreate()
    {
        
        return view('admin.menu.create');
    }

    public function menuStore(Request $request)
{
    $request->validate([
        'nama_menu' => 'required|string|max:255',
        'kategori' => 'required|in:Makanan,Minuman,Snack',
        'harga' => 'required|numeric|min:0',
        'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'status' => 'required|in:tersedia,habis',
    ]);

    $data = $request->only(['nama_menu', 'kategori', 'harga', 'status']);

    if ($request->hasFile('foto')) {
        $data['foto'] = $request->file('foto')->store('menus', 'public');
    }

    Menu::create($data);

    return redirect()->route('admin.menu.index')
        ->with('success', 'Menu berhasil ditambahkan!');
}

    public function menuEdit($id)
    {
        $menu = Menu::findOrFail($id);
        return view('admin.menu.edit', compact('menu'));
    }

    public function menuUpdate(Request $request, $id)
{
    $menu = Menu::findOrFail($id);

    $request->validate([
        'nama_menu' => 'required|string|max:255',
        'kategori' => 'required|in:Makanan,Minuman,Snack',
        'harga' => 'required|numeric|min:0',
        'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'status' => 'required|in:tersedia,habis',
    ]);

    $data = $request->only(['nama_menu', 'kategori', 'harga', 'status']);

    if ($request->hasFile('foto')) {
        if ($menu->foto && Storage::disk('public')->exists($menu->foto)) {
            Storage::disk('public')->delete($menu->foto);
        }

        $data['foto'] = $request->file('foto')->store('menus', 'public');
    }

    $menu->update($data);

    return redirect()->route('admin.menu.index')
        ->with('success', 'Menu berhasil diupdate!');
}

    public function menuDestroy($id)
    {
        $menu = Menu::findOrFail($id);
        
        // Delete photo
        if ($menu->foto && Storage::disk('public')->exists($menu->foto)) {
            Storage::disk('public')->delete($menu->foto);
        }

        $menu->delete();

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus!');
    }

    public function menuToggleStatus($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->status = $menu->status === 'tersedia' ? 'habis' : 'tersedia';
        $menu->save();

        return back()->with('success', 'Status menu berhasil diubah!');
    }

    // Order Queue Management
    public function orderQueue(Request $request)
    {
        $waktu = $request->get('waktu', 'Istirahat 1');
        
        $orders = Order::with(['user', 'orderDetails.menu'])
            ->whereDate('tanggal', today())
            ->where('waktu_pengambilan', $waktu)
            ->whereIn('status', ['Sedang Disiapkan', 'Siap Diambil'])
            ->orderBy('created_at', 'asc')
            ->paginate(15);

        return view('admin.orders.queue', compact('orders', 'waktu'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Sedang Disiapkan,Siap Diambil,Selesai',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Status pesanan berhasil diupdate!');
    }

    public function orderDetail($id)
    {
        $order = Order::with(['user', 'orderDetails.menu'])->findOrFail($id);
        return view('admin.orders.detail', compact('order'));
    }

    // Daily Report
    public function report(Request $request)
    {
        $startDate = $request->get('start_date', today()->format('Y-m-d'));
        $endDate = $request->get('end_date', today()->format('Y-m-d'));

        $orders = Order::with('orderDetails.menu')
            ->whereDate('tanggal', '>=', $startDate)
            ->whereDate('tanggal', '<=', $endDate)
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalRevenue = $orders->sum('total_harga');
        $totalOrders = $orders->count();

        // Menu sales summary
        $menuSales = OrderDetail::whereHas('order', function ($query) use ($startDate, $endDate) {
            $query->whereDate('tanggal', '>=', $startDate)
                  ->whereDate('tanggal', '<=', $endDate);
        })
        ->selectRaw('menu_id, SUM(jumlah) as total_sold, SUM(subtotal) as total_revenue')
        ->groupBy('menu_id')
        ->orderByDesc('total_sold')
        ->with('menu')
        ->get();

        return view('admin.report', compact(
            'orders', 
            'totalRevenue', 
            'totalOrders', 
            'menuSales',
            'startDate',
            'endDate'
        ));
    }

    // User Management (for top-up saldo)
    public function userIndex()
    {
        $users = User::where('role', 'user')->orderBy('name')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function topupSaldo(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1000',
        ], [
            'amount.required' => 'Jumlah top up wajib diisi',
            'amount.numeric' => 'Jumlah harus berupa angka',
            'amount.min' => 'Minimal top up Rp 1.000',
        ]);

        $user = User::findOrFail($id);
        $user->saldo += $request->amount;
        $user->save();

        return back()->with('success', 'Saldo ' . $user->name . ' berhasil ditambah Rp ' . number_format($request->amount, 0, ',', '.'));
    }

    public function orders(Request $request)
{
    $query = Order::with(['user', 'orderItems.menu']);
    
    // Search by order code
    if ($request->has('search') && $request->search) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('kode_pesanan', 'like', '%' . $search . '%')
              ->orWhereHas('user', function($q2) use ($search) {
                  $q2->where('nama', 'like', '%' . $search . '%')
                     ->orWhere('nis_nip', 'like', '%' . $search . '%');
              });
        });
    }
    
    // Filter by status
    if ($request->has('status') && $request->status) {
        $query->where('status', $request->status);
    }
    
    // Filter by date
    if ($request->has('tanggal') && $request->tanggal) {
        $query->whereDate('tanggal', $request->tanggal);
    }
    
    $orders = $query->orderBy('created_at', 'desc')->paginate(15);
    
    return view('admin.orders', compact('orders'));
}

// API untuk live search
public function searchOrder(Request $request)
{
    $search = $request->q;
    
    if (strlen($search) < 2) {
        return response()->json([]);
    }
    
    $orders = Order::with(['user', 'orderItems.menu'])
        ->where('kode_pesanan', 'like', '%' . $search . '%')
        ->orWhereHas('user', function($q) use ($search) {
            $q->where('nama', 'like', '%' . $search . '%')
              ->orWhere('nis_nip', 'like', '%' . $search . '%');
        })
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
    
    return response()->json($orders->map(function($order) {
        return [
            'id' => $order->id,
            'kode_pesanan' => $order->kode_pesanan,
            'user_nama' => $order->user->nama,
            'user_nis' => $order->user->nis_nip,
            'total' => $order->total_harga,
            'status' => $order->status,
            'tanggal' => $order->created_at->format('d/m/Y H:i'),
            'items' => $order->orderItems->map(function($item) {
                return $item->menu->nama . ' x' . $item->quantity;
            })->join(', ')
        ];
    }));
}
}
