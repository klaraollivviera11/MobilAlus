<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentController;
use App\Http\Controllers\UserController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Rute-rute untuk admin
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [ProductController::class, 'index'])->name('admin');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users');
    Route::prefix('admin')->group(function () {
        Route::get('/cars', [ProductController::class, 'index'])->name('admin.cars'); // Menyediakan route cars untuk admin
    });
    Route::get('/admin/rents', function () {
        // Tampilkan halaman atau data sewa admin di sini
        return view('admin.rents');
    })->name('admin.rents');
});

// Rute Autentikasi
Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [AuthController::class, 'registerSave'])->name('register.save');
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'loginAction'])->name('login.action');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [MobilController::class, 'index'])->name('home');
Route::get('/daftar-mobil', [MobilController::class, 'daftarMobil'])->name('daftar-mobil');

Route::middleware(['auth'])->group(function () {
    Route::get('/mobil', [MobilController::class, 'mobil'])->name('mobil');
    Route::get('/daftar-mobil/create_sewa/{id}', [MobilController::class, 'create_sewa'])->name('create_sewa');
    Route::post('/daftar-mobil/sewa', [MobilController::class, 'sewa'])->name('sewa');
    Route::get('/daftar-mobil/create_konfirmasi', [MobilController::class, 'create_konfirmasi'])->name('create_konfirmasi');
    Route::post('/daftar-mobil/konfirmasi', [MobilController::class, 'konfirmasi'])->name('konfirmasi');
    Route::get('/terima-kasih', [MobilController::class, 'thankYou'])->name('thankYou');
});

// Rute untuk profil pengguna
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    // Rute untuk membatalkan rental
    Route::put('/rent/cancel/{id}', [RentController::class, 'cancel'])->name('rent.cancel');
});

// Rute-rute untuk admin
Route::middleware(['auth'])->group(function () {
    // Menampilkan daftar sewa
    Route::get('/admin/rents', [RentController::class, 'index'])->name('admin.rents');
    // Menampilkan halaman edit sewa
    Route::get('/admin/rents/{id}/edit', [RentController::class, 'edit'])->name('admin.rents.edit');
    // Menyimpan perubahan pada data sewa yang diedit
    Route::put('/admin/rents/{id}', [RentController::class, 'update'])->name('admin.rents.update');
});

// Rute untuk QRIS
Route::middleware(['auth'])->group(function () {
    Route::get('/qris/{id}', [MobilController::class, 'qris'])->name('qris');
    Route::post('/upload-bukti-pembayaran/{id}', [MobilController::class, 'uploadBuktiPembayaran'])->name('upload_bukti_pembayaran');
});