<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ManagerController;

// Home
Route::get('/', function () {
    return view('home');
});

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// User Routes
Route::prefix('user')->middleware(['auth', 'user'])->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/menu', [UserController::class, 'menu'])->name('menu');
    Route::get('/order', [UserController::class, 'showOrder'])->name('order.create');
    Route::post('/order', [UserController::class, 'storeOrder'])->name('order.store');
    Route::get('/orders', [UserController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [UserController::class, 'orderDetail'])->name('orders.detail');
    Route::get('/history', [UserController::class, 'history'])->name('history');
    
    // Topup Routes - perbaiki nama route (hilangkan 'user.' karena sudah ada prefix)
   Route::get('/topup', [UserController::class, 'topupForm'])->name('topup');
    Route::post('/topup', [UserController::class, 'topupProcess'])->name('topup.process');
    Route::get('/topup/history', [UserController::class, 'topupHistory'])->name('topup.history');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/search', [AdminController::class, 'searchOrder'])->name('orders.search');
    });
    // Menu Management
    Route::get('/menu', [AdminController::class, 'menuIndex'])->name('menu.index');
    Route::get('/menu/create', [AdminController::class, 'menuCreate'])->name('menu.create');
    Route::post('/menu', [AdminController::class, 'menuStore'])->name('menu.store');
    Route::get('/menu/{id}/edit', [AdminController::class, 'menuEdit'])->name('menu.edit');
    Route::put('/menu/{id}', [AdminController::class, 'menuUpdate'])->name('menu.update');
    Route::delete('/menu/{id}', [AdminController::class, 'menuDestroy'])->name('menu.destroy');
    Route::patch('/menu/{id}/toggle-status', [AdminController::class, 'menuToggleStatus'])->name('menu.toggle-status');
    
    // Order Management
    Route::get('/orders/queue', [AdminController::class, 'orderQueue'])->name('orders.queue');
    Route::patch('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update-status');
    Route::get('/orders/{id}', [AdminController::class, 'orderDetail'])->name('orders.detail');
    
    // Report
    Route::get('/report', [AdminController::class, 'report'])->name('report');
    
    // User Management
    Route::get('/users', [AdminController::class, 'userIndex'])->name('users.index');
    Route::post('/users/{id}/topup', [AdminController::class, 'topupSaldo'])->name('users.topup');
});



Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/foto', [ProfileController::class, 'updateFoto'])->name('profile.foto.update');
    Route::delete('/profile/foto', [ProfileController::class, 'deleteFoto'])->name('profile.foto.delete');
});

// Manager Routes
Route::prefix('manager')->middleware(['auth', 'manager'])->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerController::class, 'dashboard'])->name('dashboard');

    // Manajemen Kantin
    Route::get('/canteen', [ManagerController::class, 'canteenIndex'])->name('canteen.index');
    Route::get('/canteen/create', [ManagerController::class, 'canteenCreate'])->name('canteen.create');
    Route::post('/canteen', [ManagerController::class, 'canteenStore'])->name('canteen.store');
    Route::get('/canteen/{canteen}', [ManagerController::class, 'canteenShow'])->name('canteen.show');
    Route::get('/canteen/{canteen}/edit', [ManagerController::class, 'canteenEdit'])->name('canteen.edit');
    Route::put('/canteen/{canteen}', [ManagerController::class, 'canteenUpdate'])->name('canteen.update');
    Route::patch('/canteen/{canteen}/toggle', [ManagerController::class, 'canteenToggle'])->name('canteen.toggle');

    // Manajemen Admin Kantin
    Route::get('/admin', [ManagerController::class, 'adminIndex'])->name('admin.index');
    Route::post('/admin', [ManagerController::class, 'adminStore'])->name('admin.store');
    Route::patch('/admin/{user}/reset-password', [ManagerController::class, 'adminResetPassword'])->name('admin.reset-password');
    Route::patch('/admin/{user}/assign', [ManagerController::class, 'adminAssignCanteen'])->name('admin.assign');
    Route::patch('/admin/{user}/toggle', [ManagerController::class, 'adminToggle'])->name('admin.toggle');

    // Monitoring Keuangan
    Route::get('/keuangan', [ManagerController::class, 'keuangan'])->name('keuangan');

    // Revenue Setting
    Route::put('/revenue', [ManagerController::class, 'revenueUpdate'])->name('revenue.update');
});
