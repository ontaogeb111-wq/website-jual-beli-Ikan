<?php

use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\PembeliController as AdminPembeliController;
use App\Http\Controllers\Admin\PengaturanController as AdminPengaturanController;
use App\Http\Controllers\Admin\PeternakController as AdminPeternakController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Peternak\DashboardController as PeternakDashboardController;
use App\Http\Controllers\Peternak\ProdukController;
use App\Http\Controllers\Peternak\PesananController as PeternakPesananController;
use App\Http\Controllers\Pembeli\CheckoutController;
use App\Http\Controllers\Pembeli\KatalogController;
use App\Http\Controllers\Pembeli\KeranjangController;
use App\Http\Controllers\Pembeli\PesananController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Setelah login, Breeze mengarahkan ke /dashboard. Di sini kita sebar sesuai peran.
Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin'    => redirect()->route('admin.dashboard'),
        'peternak' => redirect()->route('peternak.dashboard'),
        default    => redirect()->route('pembeli.katalog'),
    };
})->middleware('auth')->name('dashboard');

// --- Pembeli
Route::middleware(['auth', 'role:pembeli'])->group(function () {
    Route::get('/katalog', [KatalogController::class, 'index'])->name('pembeli.katalog');
    Route::get('/katalog/{produk}', [KatalogController::class, 'show'])->name('pembeli.produk.show');

    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('pembeli.keranjang.index');
    Route::post('/keranjang', [KeranjangController::class, 'store'])->name('pembeli.keranjang.store');
    Route::patch('/keranjang/{produk}', [KeranjangController::class, 'update'])->name('pembeli.keranjang.update');
    Route::delete('/keranjang/{produk}', [KeranjangController::class, 'destroy'])->name('pembeli.keranjang.destroy');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('pembeli.checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('pembeli.checkout.store');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pembeli.pesanan.index');
    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pembeli.pesanan.show');
});

// --- Peternak
Route::middleware(['auth', 'role:peternak'])->prefix('peternak')->group(function () {
    Route::get('/dashboard', [PeternakDashboardController::class, 'index'])->name('peternak.dashboard');
    Route::get('/pesanan', [PeternakPesananController::class, 'index'])->name('peternak.pesanan.index');
    Route::patch('/pesanan/{pesanan}/status', [PeternakPesananController::class, 'updateStatus'])->name('peternak.pesanan.status');
    Route::resource('produk', ProdukController::class)
        ->except('show')
        ->names('peternak.produk');
});

// --- Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/produk', [AdminProdukController::class, 'index'])->name('admin.produk.index');
    Route::patch('/produk/{produk}/status', [AdminProdukController::class, 'updateStatus'])->name('admin.produk.status');
    Route::delete('/produk/{produk}', [AdminProdukController::class, 'destroy'])->name('admin.produk.destroy');
    Route::get('/kategori', [AdminKategoriController::class, 'index'])->name('admin.kategori.index');
    Route::post('/kategori', [AdminKategoriController::class, 'store'])->name('admin.kategori.store');
    Route::patch('/kategori/{kategori}', [AdminKategoriController::class, 'update'])->name('admin.kategori.update');
    Route::delete('/kategori/{kategori}', [AdminKategoriController::class, 'destroy'])->name('admin.kategori.destroy');
    Route::resource('peternak', AdminPeternakController::class)->except('show')->names('admin.peternak');
    Route::patch('/peternak/{peternak}/aktif', [AdminPeternakController::class, 'toggleAktif'])->name('admin.peternak.aktif');

    Route::get('/pembeli', [AdminPembeliController::class, 'index'])->name('admin.pembeli.index');
    Route::patch('/pembeli/{user}/aktif', [AdminPembeliController::class, 'toggleAktif'])->name('admin.pembeli.aktif');
    Route::delete('/pembeli/{user}', [AdminPembeliController::class, 'destroy'])->name('admin.pembeli.destroy');

    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('admin.laporan');

    Route::get('/pengaturan', [AdminPengaturanController::class, 'edit'])->name('admin.pengaturan.edit');
    Route::patch('/pengaturan', [AdminPengaturanController::class, 'update'])->name('admin.pengaturan.update');
});

// --- Profil (bawaan Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
