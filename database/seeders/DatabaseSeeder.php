<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Canteen;
use App\Models\RevenueSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Manager User
        User::create([
            'name'     => 'FoodBell Manager',
            'nis_nip'  => 'manager001',
            'role'     => 'manager',
            'saldo'    => 0,
            'password' => Hash::make('password'),
        ]);

        // Create Canteens
        $canteen1 = Canteen::create(['nama_kantin' => 'Kantin Barokah', 'lokasi' => 'Gedung A Lt.1', 'status' => 'aktif']);
        $canteen2 = Canteen::create(['nama_kantin' => 'Kantin Sehati',  'lokasi' => 'Gedung B Lt.1', 'status' => 'aktif']);

        // Revenue Setting default
        RevenueSetting::create(['persentase_sekolah' => 10.00, 'persentase_penjual' => 90.00]);

        // Create Admin User
        User::create([
            'name'       => 'Admin Kantin',
            'nis_nip'    => 'admin123',
            'role'       => 'admin',
            'saldo'      => 0,
            'canteen_id' => $canteen1->id,
            'password'   => Hash::make('password'),
        ]);

        // Create Sample Users (Siswa/Guru)
        $users = [
            [
                'name' => 'Budi Santoso',
                'nis_nip' => '12345',
                'role' => 'user',
                'tipe_user' => 'siswa',
                'saldo' => 50000,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Siti Rahayu',
                'nis_nip' => '12346',
                'role' => 'user',
                'tipe_user' => 'siswa',
                'saldo' => 75000,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Ahmad Hidayat',
                'nis_nip' => '12347',
                'role' => 'user',
                'tipe_user' => 'siswa',
                'saldo' => 30000,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Dewi Lestari',
                'nis_nip' => 'NIP001',
                'role' => 'user',
                'tipe_user' => 'guru',
                'saldo' => 100000,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Pak Joko',
                'nis_nip' => 'NIP002',
                'role' => 'user',
                'tipe_user' => 'guru',
                'saldo' => 150000,
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        // Create Sample Menus
        $menus = [
            [
                'nama_menu' => 'Nasi Goreng Spesial',
                'kategori' => 'Makanan',
                'harga' => 15000,
                'status' => 'tersedia',
            ],
            [
                'nama_menu' => 'Mie Goreng',
                'kategori' => 'Makanan',
                'harga' => 12000,
                'status' => 'tersedia',
            ],
            [
                'nama_menu' => 'Nasi Ayam Geprek',
                'kategori' => 'Makanan',
                'harga' => 18000,
                'status' => 'tersedia',
            ],
            [
                'nama_menu' => 'Bakso Urat',
                'kategori' => 'Makanan',
                'harga' => 15000,
                'status' => 'tersedia',
            ],
            [
                'nama_menu' => 'Soto Ayam',
                'kategori' => 'Makanan',
                'harga' => 13000,
                'status' => 'tersedia',
            ],
            [
                'nama_menu' => 'Es Teh Manis',
                'kategori' => 'Minuman',
                'harga' => 5000,
                'status' => 'tersedia',
            ],
            [
                'nama_menu' => 'Es Jeruk',
                'kategori' => 'Minuman',
                'harga' => 6000,
                'status' => 'tersedia',
            ],
            [
                'nama_menu' => 'Jus Alpukat',
                'kategori' => 'Minuman',
                'harga' => 10000,
                'status' => 'tersedia',
            ],
            [
                'nama_menu' => 'Roti Bakar Cokelat',
                'kategori' => 'Snack',
                'harga' => 8000,
                'status' => 'tersedia',
            ],
            [
                'nama_menu' => 'Pisang Goreng',
                'kategori' => 'Snack',
                'harga' => 5000,
                'status' => 'habis',
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }

        // Create Sample Orders
        $sampleOrders = [
            [
                'user_id' => 2, // Budi
                'waktu_pengambilan' => 'Istirahat 1',
                'total_harga' => 20000,
                'status' => 'Sedang Disiapkan',
                'tanggal' => today(),
                'items' => [
                    ['menu_id' => 1, 'jumlah' => 1, 'subtotal' => 15000],
                    ['menu_id' => 6, 'jumlah' => 1, 'subtotal' => 5000],
                ]
            ],
            [
                'user_id' => 3, // Siti
                'waktu_pengambilan' => 'Istirahat 1',
                'total_harga' => 24000,
                'status' => 'Siap Diambil',
                'tanggal' => today(),
                'items' => [
                    ['menu_id' => 3, 'jumlah' => 1, 'subtotal' => 18000],
                    ['menu_id' => 7, 'jumlah' => 1, 'subtotal' => 6000],
                ]
            ],
            [
                'user_id' => 4, // Ahmad
                'waktu_pengambilan' => 'Istirahat 2',
                'total_harga' => 28000,
                'status' => 'Sedang Disiapkan',
                'tanggal' => today(),
                'items' => [
                    ['menu_id' => 4, 'jumlah' => 1, 'subtotal' => 15000],
                    ['menu_id' => 5, 'jumlah' => 1, 'subtotal' => 13000],
                ]
            ],
            [
                'user_id' => 5, // Dewi
                'waktu_pengambilan' => 'Istirahat 1',
                'total_harga' => 33000,
                'status' => 'Selesai',
                'tanggal' => today()->subDay(),
                'items' => [
                    ['menu_id' => 3, 'jumlah' => 1, 'subtotal' => 18000],
                    ['menu_id' => 8, 'jumlah' => 1, 'subtotal' => 10000],
                    ['menu_id' => 6, 'jumlah' => 1, 'subtotal' => 5000],
                ]
            ],
        ];

        foreach ($sampleOrders as $orderData) {
            $items = $orderData['items'];
            unset($orderData['items']);
            
            $order = Order::create($orderData);
            
            foreach ($items as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $item['subtotal'],
                ]);
            }
        }
    }
}
