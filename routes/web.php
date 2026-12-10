<?php

use App\Http\Controllers\AdminCatalogController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminInventoryController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — JelangPulang
|--------------------------------------------------------------------------
*/

// Modul A: Publik & Landing Page
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');
Route::post('/kontak', [HomeController::class, 'sendContact'])->name('contact.send');

// Modul B: Katalog & Self-Order User
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');

Route::prefix('keranjang')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/tambah', [CartController::class, 'add'])->name('add');
    Route::post('/update', [CartController::class, 'update'])->name('update');
    Route::post('/hapus', [CartController::class, 'remove'])->name('remove');
});

Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('index');
    Route::post('/', [CheckoutController::class, 'store'])->name('store');
});

Route::prefix('pesanan')->name('order.')->group(function () {
    Route::get('/riwayat', [OrderController::class, 'history'])->name('history')->middleware('auth');
    Route::get('/{order_no}', [OrderController::class, 'status'])->name('status');
    Route::get('/{order_no}/bayar', [OrderController::class, 'payment'])->name('payment');
    Route::post('/{order_no}/bayar', [OrderController::class, 'uploadProof'])->name('upload_proof');
});

// Endpoint Polling Status Realtime (FR-B08)
Route::get('/api/pesanan/{order_no}/status', [OrderController::class, 'apiStatus'])->name('order.api_status');

// Autentikasi Pengguna
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('guest')->group(function () {
    Route::get('/daftar/verifikasi-otp', [AuthController::class, 'showVerifyOtp'])->name('register.verify');
    Route::post('/daftar/verifikasi-otp', [AuthController::class, 'verifyOtp'])
        ->middleware('throttle:10,1')
        ->name('register.verify.submit');
    Route::post('/daftar/kirim-ulang-otp', [AuthController::class, 'resendOtp'])
        ->middleware('throttle:5,1')
        ->name('register.resend_otp');

    Route::get('/lupa-kata-sandi', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-kata-sandi', [AuthController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')
        ->name('password.email');
    Route::get('/atur-ulang-kata-sandi/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/atur-ulang-kata-sandi', [AuthController::class, 'resetPassword'])
        ->middleware('throttle:10,1')
        ->name('password.update');
});

// Dashboard & Profil Pelanggan (Auth)
Route::middleware('auth')->prefix('profil')->name('customer.profile')->group(function () {
    Route::get('/', [ProfileController::class, 'index']);
    Route::put('/', [ProfileController::class, 'updateProfile'])->name('.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('.password');
    Route::delete('/', [ProfileController::class, 'destroy'])->name('.destroy');
});

// Modul C: Kasir Operasional (FR-C01 s/d FR-C10)
Route::prefix('kasir')->name('kasir.')->middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/api/notifikasi', [KasirController::class, 'apiNotifications'])->name('api_notifications');
    Route::get('/antrean', [KasirController::class, 'antrean'])->name('antrean');
    Route::post('/antrean/{order_no}/verifikasi', [KasirController::class, 'verifikasi'])->name('antrean.verifikasi');
    Route::post('/antrean/{order_no}/batalkan', [KasirController::class, 'batalkan'])->name('antrean.batalkan');
    Route::post('/antrean/{order_no}/selesai', [KasirController::class, 'selesai'])->name('antrean.selesai');

    Route::get('/pos', [KasirController::class, 'pos'])->name('pos');
    Route::post('/pos/checkout', [KasirController::class, 'posCheckout'])->name('pos.checkout');

    Route::get('/rekap', [KasirController::class, 'rekap'])->name('rekap');
    Route::get('/pesanan/{order_no}/struk', [KasirController::class, 'struk'])->name('struk');
});

// Modul D: Back-Office Admin (FR-D01 s/d FR-D20)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/api/notifikasi', [AdminController::class, 'apiNotifications'])->name('api_notifications');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/pengaturan', [AdminController::class, 'settings'])->name('settings');
    Route::put('/pengaturan', [AdminController::class, 'updateSettings'])->name('settings.update');

    Route::get('/pengguna', [AdminController::class, 'users'])->name('users');
    Route::post('/pengguna', [AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/pengguna/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::patch('/pengguna/{user}/status', [AdminController::class, 'toggleUserStatus'])->name('users.toggle_status');
    Route::patch('/pengguna/{user}/password', [AdminController::class, 'resetUserPassword'])->name('users.reset_password');

    // Tahap 2: Kategori, Item Stok (Bahan/Kemasan/Jadi), Produk & Resep (BoM)
    Route::get('/kategori', [AdminCatalogController::class, 'categories'])->name('categories');
    Route::post('/kategori', [AdminCatalogController::class, 'storeCategory'])->name('categories.store');
    Route::put('/kategori/{category}', [AdminCatalogController::class, 'updateCategory'])->name('categories.update');
    Route::patch('/kategori/{category}/status', [AdminCatalogController::class, 'toggleCategoryStatus'])->name('categories.toggle_status');
    Route::delete('/kategori/{category}', [AdminCatalogController::class, 'destroyCategory'])->name('categories.destroy');

    Route::get('/stok', [AdminInventoryController::class, 'stockItems'])->name('stock_items');
    Route::post('/stok', [AdminInventoryController::class, 'storeStockItem'])->name('stock_items.store');
    Route::put('/stok/{stockItem}', [AdminInventoryController::class, 'updateStockItem'])->name('stock_items.update');
    Route::patch('/stok/{stockItem}/status', [AdminInventoryController::class, 'toggleStockItemStatus'])->name('stock_items.toggle_status');
    Route::delete('/stok/{stockItem}', [AdminInventoryController::class, 'destroyStockItem'])->name('stock_items.destroy');

    Route::get('/produk', [AdminCatalogController::class, 'products'])->name('products');
    Route::post('/produk', [AdminCatalogController::class, 'storeProduct'])->name('products.store');
    Route::put('/produk/{product}', [AdminCatalogController::class, 'updateProduct'])->name('products.update');
    Route::patch('/produk/{product}/status', [AdminCatalogController::class, 'toggleProductStatus'])->name('products.toggle_status');
    Route::delete('/produk/{product}', [AdminCatalogController::class, 'destroyProduct'])->name('products.destroy');

    Route::get('/produk/{product}/resep', [AdminCatalogController::class, 'recipes'])->name('products.recipes');
    Route::post('/produk/{product}/resep', [AdminCatalogController::class, 'storeRecipe'])->name('products.recipes.store');
    Route::put('/produk/{product}/resep/{recipe}', [AdminCatalogController::class, 'updateRecipe'])->name('products.recipes.update');
    Route::delete('/produk/{product}/resep/{recipe}', [AdminCatalogController::class, 'destroyRecipe'])->name('products.recipes.destroy');

    // Tahap 3: Operasional Inventaris (Restock, Opname, Mutasi) & Void / Refund Pesanan
    Route::get('/restock', [AdminInventoryController::class, 'restocks'])->name('restocks');
    Route::post('/restock', [AdminInventoryController::class, 'storeRestock'])->name('restocks.store');

    Route::get('/opname', [AdminInventoryController::class, 'opname'])->name('opname');
    Route::post('/opname', [AdminInventoryController::class, 'storeOpname'])->name('opname.store');

    Route::get('/mutasi-stok', [AdminInventoryController::class, 'stockMovements'])->name('stock_movements');

    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders');
    Route::post('/pesanan/{order}/void', [AdminOrderController::class, 'voidOrder'])->name('orders.void');
    Route::post('/pesanan/{order}/refund', [AdminOrderController::class, 'storeRefund'])->name('orders.refund');

    // Tahap 4: Laporan Penjualan, Rekap Stok Periodik & Ekspor PDF / Excel
    Route::get('/laporan-penjualan', [AdminReportController::class, 'sales'])->name('reports.sales');
    Route::get('/laporan-penjualan/ekspor/{format}', [AdminReportController::class, 'exportSales'])->name('reports.sales.export');

    Route::get('/laporan-stok', [AdminReportController::class, 'stock'])->name('reports.stock');
    Route::get('/laporan-stok/ekspor/{format}', [AdminReportController::class, 'exportStock'])->name('reports.stock.export');
});

// Fallback penyajian aset publik (bukti QRIS, foto menu, logo QRIS) saat symlink public/storage tidak tersedia di shared hosting.
Route::get('/storage/{path}', function (string $path) {
    $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
    $ext = strtolower(pathinfo($cleanPath, PATHINFO_EXTENSION));

    if ($cleanPath === '' || str_contains($cleanPath, '..') || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true)) {
        abort(404);
    }

    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    $base = realpath($disk->path(''));
    $full = $disk->exists($cleanPath) ? realpath($disk->path($cleanPath)) : false;

    abort_unless($base && $full && str_starts_with($full, $base . DIRECTORY_SEPARATOR) && is_file($full), 404);

    return response()->file($full);
})->where('path', '.*');
