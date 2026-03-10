<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Topup;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $menus = Menu::where('status', 'tersedia')->paginate(8);
        $activeOrders = Order::with('orderDetails.menu')
            ->where('user_id', $user->id)
            ->whereIn('status', ['Sedang Disiapkan', 'Siap Diambil'])
            ->whereDate('tanggal', today())
            ->get();
        
        return view('user.dashboard', compact('user', 'menus', 'activeOrders'));
    }

    public function menu()
    {
        $menus = Menu::paginate(12);
        return view('user.menu', compact('menus'));
    }

    public function showOrder()
    {
        $menus = Menu::where('status', 'tersedia')->get();
        $user = Auth::user();
        return view('user.order', compact('menus', 'user'));
    }

    public function storeOrder(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'waktu_pengambilan' => 'required|in:Istirahat 1,Istirahat 2',
        ], [
            'items.required' => 'Pilih minimal 1 menu',
            'items.min' => 'Pilih minimal 1 menu',
            'waktu_pengambilan.required' => 'Pilih waktu pengambilan',
        ]);

        $user = Auth::user();
        $totalHarga = 0;
        $orderItems = [];

        // Calculate total and verify menus
        foreach ($request->items as $item) {
            $menu = Menu::find($item['menu_id']);
            if (!$menu || $menu->status !== 'tersedia') {
                return back()->with('error', 'Menu ' . ($menu->nama_menu ?? 'tidak ditemukan') . ' tidak tersedia.')->withInput();
            }
            
            $subtotal = $menu->harga * $item['jumlah'];
            $totalHarga += $subtotal;
            $orderItems[] = [
                'menu_id' => $menu->id,
                'jumlah' => $item['jumlah'],
                'subtotal' => $subtotal,
            ];
        }

        // Check balance
        if ($user->saldo < $totalHarga) {
            return back()->with('error', 'Saldo tidak cukup! Saldo Anda: Rp ' . number_format($user->saldo, 0, ',', '.') . ', Total pesanan: Rp ' . number_format($totalHarga, 0, ',', '.'))->withInput();
        }

        // Create order using transaction
        try {
            DB::transaction(function () use ($user, $totalHarga, $orderItems, $request) {
                // Deduct balance
                $user->saldo -= $totalHarga;
                $user->save();

                // Create order
                $order = Order::create([
                    'user_id' => $user->id,
                    'waktu_pengambilan' => $request->waktu_pengambilan,
                    'total_harga' => $totalHarga,
                    'status' => 'Sedang Disiapkan',
                    'tanggal' => today(),
                ]);

                // Create order details
                foreach ($orderItems as $item) {
                    OrderDetail::create([
                        'order_id' => $order->id,
                        'menu_id' => $item['menu_id'],
                        'jumlah' => $item['jumlah'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }
            });

            return redirect()->route('user.orders')->with('success', 'Pesanan berhasil dibuat! Silakan tunggu pesanan Anda disiapkan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.')->withInput();
        }
    }

    public function orders()
    {
        $user = Auth::user();
        $activeOrders = Order::with('orderDetails.menu')
            ->where('user_id', $user->id)
            ->whereIn('status', ['Sedang Disiapkan', 'Siap Diambil'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.orders', compact('activeOrders'));
    }

    public function history()
    {
        $user = Auth::user();
        $orders = Order::with('orderDetails.menu')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.history', compact('orders'));
    }

    public function orderDetail($id)
    {
        $order = Order::with('orderDetails.menu')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('user.order-detail', compact('order'));
    }
    public function topupForm()
{
    $user = Auth::user();
    $topupHistory = Topup::where('user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->take(10)
        ->get();
    
    return view('user.topup', compact('user', 'topupHistory'));
}

public function topupProcess(Request $request)
{
    $request->validate([
        'jumlah' => 'required|numeric|min:10000|max:1000000',
        'metode' => 'required|in:gopay,ovo,dana,shopeepay',
    ], [
        'jumlah.required' => 'Masukkan jumlah top-up',
        'jumlah.min' => 'Minimal top-up Rp 10.000',
        'jumlah.max' => 'Maksimal top-up Rp 1.000.000',
        'metode.required' => 'Pilih metode pembayaran',
    ]);

    $user = Auth::user();

    // Langsung buat top-up dan tambah saldo (simulasi sukses)
    DB::transaction(function () use ($request, $user) {
        // Buat record top-up dengan status success
        Topup::create([
            'user_id' => $user->id,
            'jumlah' => $request->jumlah,
            'metode' => $request->metode,
            'status' => 'success',
        ]);

        // Tambah saldo user
        $user->saldo += $request->jumlah;
        $user->save();
    });

    return redirect()->route('user.topup')
        ->with('success', 'Top-up berhasil! Saldo Anda bertambah Rp ' . number_format($request->jumlah, 0, ',', '.'));
}

public function topupHistory()
{
    $user = Auth::user();
    $topups = Topup::where('user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->paginate(15);

    return view('user.topup-history', compact('topups'));
}

}
