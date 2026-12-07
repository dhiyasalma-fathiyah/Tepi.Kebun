<?php

use App\Http\Controllers\Account;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentProofController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/team', [PageController::class, 'team'])->name('team');

Route::get('/produk', [CatalogController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [CatalogController::class, 'show'])->name('products.show');

// Form Hubungi Kami + FAQ
Route::get('/contact-us', [ContactController::class, 'index'])->name('contact');
Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| Autentikasi (satu pintu untuk admin & customer)
|--------------------------------------------------------------------------
| Setelah login, sistem membaca role akun lalu mengarahkan ke
| dashboard admin atau area customer.
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Bukti pembayaran (file private): hanya pemilik pesanan / admin (dicek di controller).
Route::get('/bukti-bayar/{order}', [PaymentProofController::class, 'show'])
    ->middleware('auth')->name('orders.proof');

/*
|--------------------------------------------------------------------------
| Area customer — `auth` + `role:customer`
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])->group(function () {
    // Form pemesanan hanya untuk customer yang sudah login.
    Route::get('/pesan', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/pesan', [OrderController::class, 'store'])->name('orders.store');

    Route::prefix('akun')->name('account.')->group(function () {
        Route::get('/', [Account\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/pesanan', [Account\OrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/{order}', [Account\OrderController::class, 'show'])->name('orders.show');
        Route::post('/pesanan/{order}/bukti', [Account\OrderController::class, 'uploadProof'])->name('orders.proof');
        Route::post('/pesanan/{order}/batal', [Account\OrderController::class, 'cancel'])->name('orders.cancel');

        Route::get('/profil', [Account\ProfileController::class, 'edit'])->name('profile');
        Route::put('/profil', [Account\ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profil/password', [Account\ProfileController::class, 'password'])->name('profile.password');
    });
});

/*
|--------------------------------------------------------------------------
| Area admin — dilindungi route middleware `auth` + `role:admin`
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('products', Admin\ProductController::class)->except('show');
        Route::post('products/{id}/restore', [Admin\ProductController::class, 'restore'])->name('products.restore');

        Route::resource('categories', Admin\CategoryController::class)->except(['show', 'create']);

        Route::resource('orders', Admin\OrderController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::post('orders/{id}/restore', [Admin\OrderController::class, 'restore'])->name('orders.restore');

        Route::resource('contacts', Admin\ContactMessageController::class)
            ->parameters(['contacts' => 'contact'])
            ->only(['index', 'show', 'update', 'destroy']);
        Route::post('contacts/{id}/restore', [Admin\ContactMessageController::class, 'restore'])->name('contacts.restore');

        Route::resource('customers', Admin\CustomerController::class)->only(['index', 'show']);
        Route::put('orders/{order}/payment', [Admin\OrderController::class, 'payment'])->name('orders.payment');

        Route::resource('team', Admin\TeamMemberController::class)->except('show');
        Route::post('team/{id}/restore', [Admin\TeamMemberController::class, 'restore'])->name('team.restore');
    });
