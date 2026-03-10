# FoodBell - Sistem Pre-Order Kantin Sekolah

Sistem aplikasi berbasis web untuk pre-order makanan di kantin sekolah, mengurangi antrean saat jam istirahat.

## Teknologi yang Digunakan

- Laravel 12
- PHP 8.2+
- MySQL
- Bootstrap 5
- Chart.js (untuk dashboard admin)

## Fitur Utama

### User (Siswa/Guru)
- Login menggunakan NIS/NIP
- Melihat saldo virtual
- Melihat menu tersedia
- Pre-order makanan dengan pilihan waktu pengambilan (Istirahat 1/2)
- Pembayaran otomatis menggunakan saldo
- Melihat status pesanan real-time
- Riwayat pesanan

### Admin (Penjual Kantin)
- Dashboard dengan statistik harian
- Chart pendapatan 7 hari terakhir
- Manajemen menu (CRUD + upload foto)
- Toggle status menu (Tersedia/Habis)
- Antrean pesanan berdasarkan waktu istirahat
- Update status pesanan
- Laporan penjualan dengan filter tanggal
- Top-up saldo user

## Struktur Database

### Users
- id, name, nis_nip, role (admin/user), saldo, password

### Menus
- id, nama_menu, harga, foto, status (tersedia/habis)

### Orders
- id, user_id, kode_pesanan (auto-generate), waktu_pengambilan, total_harga, status, tanggal

### Order_Details
- id, order_id, menu_id, jumlah, subtotal

## Instalasi

### 1. Clone/Download Project

### 2. Install Dependencies
```bash
composer install
```

### 3. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env`:
```
DB_DATABASE=foodbell
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Buat Database
```bash
mysql -uroot -e "CREATE DATABASE foodbell;"
```

### 5. Jalankan Migration & Seeder
```bash
php artisan migrate:fresh --seed
```

### 6. Buat Storage Link
```bash
php artisan storage:link
```

### 7. Jalankan Server
```bash
php artisan serve
```

Akses: http://localhost:8000

## Akun Demo

### Admin
- NIS/NIP: `admin123`
- Password: `password`

### User (Siswa)
- NIS/NIP: `12345` (Budi Santoso) - Saldo: Rp 50.000
- NIS/NIP: `12346` (Siti Rahayu) - Saldo: Rp 75.000
- NIS/NIP: `12347` (Ahmad Hidayat) - Saldo: Rp 30.000

### User (Guru)
- NIS/NIP: `NIP001` (Dewi Lestari) - Saldo: Rp 100.000
- NIS/NIP: `NIP002` (Pak Joko) - Saldo: Rp 150.000

Password semua user: `password`

## Struktur Folder

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── UserController.php
│   │   └── AdminController.php
│   └── Middleware/
│       ├── AdminMiddleware.php
│       └── UserMiddleware.php
├── Models/
│   ├── User.php
│   ├── Menu.php
│   ├── Order.php
│   └── OrderDetail.php
database/
├── migrations/
│   ├── create_users_table.php
│   ├── create_menus_table.php
│   ├── create_orders_table.php
│   └── create_order_details_table.php
└── seeders/
    └── DatabaseSeeder.php
resources/views/
├── layouts/
│   └── app.blade.php
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
├── user/
│   ├── dashboard.blade.php
│   ├── order.blade.php
│   ├── orders.blade.php
│   └── history.blade.php
├── admin/
│   ├── dashboard.blade.php
│   ├── menu/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── orders/
│   │   └── queue.blade.php
│   ├── report.blade.php
│   └── users/
│       └── index.blade.php
└── home.blade.php
routes/
└── web.php
```

## Fitur Tambahan

- Auto generate kode pesanan unik (FB-XXXXXX)
- Filter laporan berdasarkan tanggal
- Pagination pada menu & pesanan
- Dashboard dengan chart sederhana (Chart.js)
- Validasi form dengan pesan error Indonesia
- Flash message sukses/gagal
- Relasi Eloquent
- Middleware untuk role-based access

## License

MIT License
