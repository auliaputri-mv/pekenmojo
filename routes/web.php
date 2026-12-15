<?php

use Illuminate\Support\Facades\Route;

// ==========================================
// USER CONTROLLERS
// ==========================================

use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\ProdukController;
use App\Http\Controllers\User\UmkmController;
use App\Http\Controllers\User\AkunController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\KeranjangController;
use App\Http\Controllers\User\FavoritController;
use App\Http\Controllers\User\RatingController;
use App\Http\Controllers\SearchController;

// ==========================================
// AUTH CONTROLLERS
// ==========================================

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\GoogleRegisterController;
use App\Http\Controllers\Auth\GoogleController;

// ==========================================
// ADMIN CONTROLLERS
// ==========================================

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\KelolaakunController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SubkategoriController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\UmkmController as AdminUmkmController;


// ==========================================
// HALAMAN UMUM
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/search', [SearchController::class, 'index'])
    ->name('search');

Route::get('/loading', function () {
    return view('loading');
})->name('loading');


// ==========================================
// KATALOG PRODUK
// ==========================================

Route::get('/kategori/{kategoriSlug}', [ProdukController::class, 'kategori'])
    ->name('kategori.show');

Route::get('/kategori/{kategoriSlug}/{subkategoriSlug}', [ProdukController::class, 'subkategori'])
    ->name('kategori.subkategori');

Route::get('/produk/detail/{slug}', [ProdukController::class, 'show'])
    ->name('produk.detail');

Route::get('/produk', [ProdukController::class, 'index'])
    ->name('produk.index');


// ==========================================
// HALAMAN TOKO / UMKM
// ==========================================

Route::get('/umkm', [UmkmController::class, 'index'])
    ->name('umkm.index');

Route::get('/umkm/{slug}', [UmkmController::class, 'show'])
    ->name('umkm.show');


// ==========================================
// LOGIN & REGISTRASI USER
// ==========================================

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login/check-email', [LoginController::class, 'checkEmail'])
    ->name('login.check-email');

Route::get('/login/password', [LoginController::class, 'showPasswordForm'])
    ->name('login.password');

Route::post('/login/password', [LoginController::class, 'processPassword'])
    ->name('login.password.submit');

Route::get('/register/complete', [RegisterController::class, 'showCompleteForm'])
    ->name('register.complete');

Route::post('/register/complete', [RegisterController::class, 'completeRegistration'])
    ->name('register.complete.store');

Route::get('/lupa-password', function () {
    return view('users.auth.forgotpw');
})->name('password.request');

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// LOGIN GOOGLE
// ==========================================

Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])
    ->name('google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('google.callback');

Route::get('/register/google', [GoogleRegisterController::class, 'show'])
    ->name('google.register.form');

Route::post('/register/google', [GoogleRegisterController::class, 'store'])
    ->name('google.register.store');


// ==========================================
// LOGIN ADMIN
// ==========================================

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/login', [AdminLoginController::class, 'showLoginForm'])
            ->name('login');

        Route::post('/login', [AdminLoginController::class, 'login'])
            ->name('login.submit');

        Route::post('/logout', [AdminLoginController::class, 'logout'])
            ->middleware(['auth', 'admin'])
            ->name('logout');
    });


// ==========================================
// ADMIN PANEL
// ==========================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // KELOLA AKUN USER
        Route::resource('users', KelolaakunController::class);

        // KELOLA TRANSAKSI
        Route::get('/transaksi', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/transaksi/{id}', [AdminOrderController::class, 'show'])
            ->name('orders.show');

        Route::patch('/transaksi/{id}/status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');

        // KELOLA KATALOG
        Route::resource('subkategoris', SubkategoriController::class);

        Route::resource('produks', AdminProdukController::class);

        Route::resource('umkms', AdminUmkmController::class);
    });


// ==========================================
// ROUTE USER (WAJIB LOGIN)
// ==========================================

Route::middleware('auth')->group(function () {

    // AKUN
    Route::get('/akun', [AkunController::class, 'index'])
        ->name('akun.index');

    Route::get('/akun/edit', [AkunController::class, 'edit'])
        ->name('akun.edit');

    Route::put('/akun/update', [AkunController::class, 'update'])
        ->name('akun.update');


    // FAVORIT
    Route::get('/akun/favorit', [FavoritController::class, 'index'])
        ->name('akun.favorit.index');

    Route::post('/favorit-produk/{id}', [FavoritController::class, 'toggle'])
        ->name('favorit.produk.toggle');


    // RATING
    Route::get('/akun/rating', [RatingController::class, 'index'])
        ->name('akun.rating.index');

    Route::post('/akun/rating/{id}', [RatingController::class, 'store'])
        ->name('akun.rating.store');

    Route::delete('/akun/rating/{id}', [RatingController::class, 'destroy'])
        ->name('akun.rating.destroy');


    // KERANJANG
    Route::get('/keranjang', [KeranjangController::class, 'index'])
        ->name('keranjang.index');

    Route::post('/keranjang', [KeranjangController::class, 'store'])
        ->name('keranjang.store');

    Route::patch('/keranjang/{id}', [KeranjangController::class, 'update'])
        ->name('keranjang.update');

    Route::delete('/keranjang/{id}', [KeranjangController::class, 'destroy'])
        ->name('keranjang.destroy');


    // CHECKOUT PRODUK LANGSUNG
    Route::get('/order/{slug}', [OrderController::class, 'create'])
        ->name('order.create');

    Route::post('/order/{slug}', [OrderController::class, 'store'])
        ->name('order.store');


    // CHECKOUT KERANJANG
    Route::get('/keranjang/checkout', [OrderController::class, 'checkoutCart'])
        ->name('keranjang.checkout');

    Route::post('/keranjang/checkout', [OrderController::class, 'storeCart'])
        ->name('keranjang.checkout.store');


    // PESANAN SAYA
    Route::get('/pesanan-saya', [OrderController::class, 'myOrders'])
        ->name('pesanan.index');

    Route::get('/pesanan/{id}/berhasil', [OrderController::class, 'index'])
        ->name('order.success');

    Route::get('/pesanan/{id}/detail', [OrderController::class, 'detailPesanan'])
        ->name('pesanan.detail');


    // PEMBAYARAN QRIS
    Route::get('/pesanan/{id}/pembayaran', [OrderController::class, 'payment'])
        ->name('order.payment');

    Route::post('/pesanan/{id}/bukti-pembayaran', [OrderController::class, 'uploadBukti'])
        ->name('order.bukti.store');

    Route::post('/pesanan/{id}/konfirmasi-pembayaran', [OrderController::class, 'konfirmasiPembayaran'])
        ->name('order.konfirmasiPembayaran');
});
