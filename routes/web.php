<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\QRController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\QRCodeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\TableController as AdminTableController;

use Carbon\Carbon;

// Auth Routes
Auth::routes();

// Home Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Register & Login Success Pages
Route::get('/register/success', function () {
    return view('auth.register_success');
})->name('register.success');

Route::get('/login/success', function () {
    return view('auth.login_success');
})->middleware('auth')->name('login.success');

// Profile Route
Route::get('/profile', function () {
    return view('profile.index');
})->name('profile.index')->middleware('auth');

// --- Order Routes (แก้ไขใหม่ ให้ดึงจาก Database จริง) ---
Route::middleware(['auth'])->group(function () {
    // 1. หน้าแสดงรายการคำสั่งซื้อของฉัน (ใช้ Controller แล้ว)
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.my-orders');

    // 2. หน้า Checkout และ บันทึกข้อมูล
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

    // 3. หน้ายืนยัน / ใบเสร็จ / รายละเอียด
    Route::get('/orders/{order}/confirmation', [OrderController::class, 'confirmation'])->name('orders.confirmation');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Address Routes
    Route::get('/profile/address', [ProfileController::class, 'address'])->name('profile.address');
    Route::put('/profile/address', [ProfileController::class, 'updateAddress'])->name('profile.updateAddress');

    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
});

// Menu Routes
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{slug}', [MenuController::class, 'show'])->name('menu.show');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// QR Code & Dine-in Routes
Route::get('/qr/{qrCode}', [QRController::class, 'scan'])->name('qr.scan');
Route::get('/dine-in', [QRController::class, 'dineIn'])->name('qr.dine-in');
Route::post('/dine-in/select-table', [QRController::class, 'selectTable'])->name('qr.select-table');
Route::post('/dine-in/clear', [QRController::class, 'clearTable'])->name('qr.clear-table');

// Payment Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/payments/{order}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{order}/upload-slip', [PaymentController::class, 'uploadSlip'])->name('payments.upload-slip');
    Route::post('/payments/{order}/confirm', [PaymentController::class, 'confirmPayment'])->name('payments.confirm');
    Route::get('/payments/{order}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
});

// Admin Routes (QR Code Management)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // QR Codes
    Route::get('/qrcodes', [QRCodeController::class, 'index'])->name('qrcodes.index');
    Route::get('/qrcodes/{table}/generate', [QRCodeController::class, 'generate'])->name('qrcodes.generate');
    Route::get('/qrcodes/{table}/download', [QRCodeController::class, 'download'])->name('qrcodes.download');
    Route::get('/qrcodes/print', [QRCodeController::class, 'print'])->name('qrcodes.print');

    // Menu Management
    Route::resource('menu', AdminMenuController::class);

    // Order Management
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::post('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');

    // Table Management
    Route::post('/tables/{id}/status', [App\Http\Controllers\Admin\TableController::class, 'updateStatus'])->name('admin.tables.status');
    Route::get('/tables', [AdminTableController::class, 'index'])->name('tables.index');
    Route::post('/tables/{table}/status', [AdminTableController::class, 'updateStatus'])->name('tables.update-status');
});

// Authenticated Routes
// Route::middleware('auth')->group(function () {
//     Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.my-orders');
// });
