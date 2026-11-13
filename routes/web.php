<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Controller Pelanggan yang baru dipecah
use App\Http\Controllers\Pelanggan\KatalogController;
use App\Http\Controllers\Pelanggan\KeranjangController;
use App\Http\Controllers\Pelanggan\CheckoutController;
use App\Http\Controllers\Pelanggan\PesananPelangganController;
use App\Http\Controllers\Pelanggan\XenditWebhookController;

// Controller Admin
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\GlobalSearchController;

// ==========================================
// 1. AREA PUBLIK (Tidak Perlu Login)
// ==========================================
Route::get('/', [KatalogController::class, 'index'])->name('shop.index');
Route::get('/katalog', [KatalogController::class, 'katalog'])->name('shop.katalog'); // DIPINDAH KE SINI AGAR PUBLIK
Route::get('/produk/{id}', [KatalogController::class, 'show'])->name('shop.show');

// Xendit Webhook (Wajib di luar middleware auth agar bisa diakses oleh server Xendit)
Route::post('/xendit/webhook', [XenditWebhookController::class, 'handle']);

// Pengatur Lalu Lintas Dashboard (Redirect Login Berdasarkan Role)
Route::get('/dashboard', function () {
    $user = auth()->user();

    // Cek apakah relasi role memiliki id == 1 atau slug == 'admin'
    if (optional($user->role)->id == 1 || optional($user->role)->slug == 'admin' || optional($user->role)->name == 'Admin') {
        return redirect()->route('admin.dashboard');
    }

    // Jika bukan, arahkan ke beranda pelanggan
    return redirect()->route('shop.index');
})->middleware(['auth', 'verified'])->name('dashboard');


// ==========================================
// 2. AREA CUSTOMER (Wajib Login & Role Customer)
// ==========================================
Route::middleware(['auth', 'role:customer'])->group(function () {

    // Fitur Keranjang
    Route::get('/cart', [KeranjangController::class, 'cart'])->name('shop.cart');
    Route::post('/cart/add/{id}', [KeranjangController::class, 'addToCart'])->name('shop.add');
    Route::post('/cart/update/{id}', [KeranjangController::class, 'updateCart'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [KeranjangController::class, 'removeFromCart'])->name('cart.remove');

    // Fitur Checkout & Pembayaran
    Route::get('/checkout', [CheckoutController::class, 'checkoutForm'])->name('shop.checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'processCheckout'])->name('shop.process');

    // Fitur Riwayat Pesanan Customer & Pembatalan Pesanan
    Route::get('/riwayat-pesanan', [PesananPelangganController::class, 'riwayatPesanan'])->name('shop.riwayat');
    Route::patch('/shop/cancel/{id}', [PesananPelangganController::class, 'cancelOrder'])->name('shop.cancel');

    Route::view('/cara-pemesanan', 'pages.cara-pemesanan')->name('cara.pemesanan');
    Route::view('/kebijakan-pengiriman', 'pages.kebijakan-pengiriman')->name('kebijakan.pengiriman');
    Route::view('/syarat-ketentuan', 'pages.syarat-ketentuan')->name('syarat.ketentuan');
});


// ==========================================
// 3. AREA ADMIN (Wajib Login & Role Admin)
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kategori', KategoriController::class);

    Route::get('/profil', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profil', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/search', [GlobalSearchController::class, 'index'])->name('search');
    // Route Resource Produk Utama
    Route::resource('produk', ProdukController::class);

    // Route Khusus Hapus Foto Galeri Satuan (Aman di dalam grup admin)
    Route::delete('/produk/galeri/{id}', [ProdukController::class, 'destroyGaleri'])->name('produk.galeri.destroy');

    // Manajemen Pesanan
    Route::get('pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{pesanan}/cetak', [PesananController::class, 'cetakResi'])->name('pesanan.cetak');
    Route::get('pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::patch('pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])->name('pesanan.updateStatus');

    // Route untuk Data Pelanggan menggunakan PelangganController
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan');

    // Manajemen Laporan Penjualan & Stok
    Route::get('/laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [\App\Http\Controllers\Admin\LaporanController::class, 'exportPdf'])->name('laporan.pdf');

    // Perhatikan: cukup /api/cek-pesanan saja karena prefix 'admin' sudah otomatis ditambahkan grup di atasnya
    Route::get('/api/cek-pesanan', [\App\Http\Controllers\Admin\PesananController::class, 'cekPesananBaru'])
        ->name('api.cek-pesanan');
});

// Menampilkan halaman form input kurir saat QR di-scan
Route::get('/scan-kurir/{nomor_pesanan}', [\App\Http\Controllers\Admin\PesananController::class, 'formScanKurir'])
    ->name('pesanan.scan');

// Memproses penyimpanan nama kurir dan ubah status
Route::post('/scan-kurir/{nomor_pesanan}', [\App\Http\Controllers\Admin\PesananController::class, 'prosesScanKurir'])
    ->name('pesanan.scan.proses');


// ==========================================
// 4. AREA PROFILE (Wajib Login)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';