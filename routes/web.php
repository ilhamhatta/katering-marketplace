<?php

use App\Http\Controllers\Admin\CategoryTagController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MerchantController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\HomeMenuController;
use App\Http\Controllers\Merchant\MenuController;
use App\Http\Controllers\Merchant\MerchantController as ControlMerchantController;
use App\Http\Controllers\Merchant\ProfilController;
use Illuminate\Support\Facades\Route;


// Route::get('/', function () {
//     return view('home');
// })->name('home');

Route::controller(HomeMenuController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/menu', 'index')->name('menu');
    Route::get('/menus/{slug}', 'show')->name('menu.show');
    Route::get('/category/{slug}', 'showCategoryAll')->name('category.show.all');
    Route::get('/search', 'search')->name('search');
});

Route::get('/rekomendasi', function () {
    return view('rekomendasi');
})->name('rekomendasi');

Route::get('/signin', [LoginController::class, 'showLoginPage'])->middleware('guest')->name('login');
Route::post('/signin', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/signup', [RegisterController::class, 'showRegisterPage'])->name('register.form');
Route::post('/signup', [RegisterController::class, 'store'])->name('register.submit');

Route::get('email/verify', [VerificationController::class, 'index'])
    ->middleware('auth')
    ->name('verification.notice');

// Rute untuk mengirim ulang email verifikasi
Route::post('email/verification-notification', [VerificationController::class, 'resend'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('verification.send');

// Verifikasi email
Route::get('email/verify/{id}/{hash}', [VerificationController::class, 'handleVerification'])
    ->middleware(['auth', 'signed'])
    ->name('verification.verify');

// forgot password
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->middleware('guest')
    ->name('password.email');

Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');


// Controller Admin
Route::get('/admin/dashboard', [DashboardController::class, 'indexAdmin'])->middleware(['auth', 'verified', 'role:admin'])->name('admin.dashboard');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/manajemen-merchant', [MerchantController::class, 'index'])->name('admin.manajemen.merchant');
});


Route::get('/admin/manajemen-customer', function () {
    return view('admin.manajemen-customer');
})->middleware(['auth', 'verified', 'role:admin'])->name('admin.manajemen.customer');

Route::get('/admin/manajemen-menu', function () {
    return view('admin.manajemen-menu');
})->middleware(['auth', 'verified', 'role:admin'])->name('admin.manajemen.menu');

Route::get('/admin/manajemen-pesanan', function () {
    return view('admin.manajemen-pesanan');
})->middleware(['auth', 'verified', 'role:admin'])->name('admin.manajemen.pesanan');

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/admin/kategori-tag', [CategoryTagController::class, 'indexCategory'])->name('admin.kategoriTag.index');

    //Category
    Route::get('/admin/kategori-tag/tambah', [CategoryTagController::class, 'createCategory'])->name('admin.category.create');
    Route::post('/admin/kategori-tag', [CategoryTagController::class, 'storeCategory'])->name('admin.category.store');
    Route::get('/admin/kategori-tag/{category}/edit', [CategoryTagController::class, 'editCategory'])->name('admin.category.edit');
    Route::put('/admin/kategori-tag/{category}', [CategoryTagController::class, 'updateCategory'])->name('admin.category.update');
    Route::delete('/admin/kategori-tag/{category}', [CategoryTagController::class, 'destroyCategory'])->name('admin.category.destroy');

    //Tag
    Route::get('/admin/kategori-tag/tambah-tag', [CategoryTagController::class, 'createTag'])->name('admin.tag.create');
    Route::post('/admin/kategori-tag/tag', [CategoryTagController::class, 'storeTag'])->name('admin.tag.store');
    Route::get('/admin/kategori-tag/{tag}/edit-tag', [CategoryTagController::class, 'editTag'])->name('admin.tag.edit');
    Route::put('/admin/kategori-tag/{tag}/tag', [CategoryTagController::class, 'updateTag'])->name('admin.tag.update');
    Route::delete('/admin/kategori-tag/{tag}/tag', [CategoryTagController::class, 'destroyTag'])->name('admin.tag.destroy');
});



// Controller Merchant
Route::prefix('merchant')->middleware(['auth', 'verified', 'role:merchant'])->group(function () {
    Route::get('/dashboard', [ControlMerchantController::class, 'indexMerchantDashboard'])->name('merchant.dashboard');
    // Route::get('/manajemen-profil', [ControlMerchantController::class, 'indexMerchantProfileOverview'])->name('merchant.profil');
    // Route::get('/edit-profil', [ControlMerchantController::class, 'indexMerchantProfileEdit'])->name('merchant.edit.profil');
    Route::get('/ubah-password', [ControlMerchantController::class, 'indexMerchantUpdatePassword'])->name('merchant.password');
    Route::post('/update-password', [ControlMerchantController::class, 'merchantUpdatePassword'])->name('merchant.update.password');
});

Route::middleware(['auth', 'verified', 'role:merchant'])->group(function () {
    Route::get('/merchant/manajemen-menu', [MenuController::class, 'index'])->name('merchant.menu.index');
    Route::get('/menu/tambah-menu', [MenuController::class, 'create'])->name('merchant.menu.create');
    Route::post('/menu', [MenuController::class, 'store'])->name('merchant.menu.store');
    Route::get('/menu/{slug}', [MenuController::class, 'show'])->name('merchant.menu.show');
    Route::get('/menu/{slug}/edit', [MenuController::class, 'edit'])->name('merchant.menu.edit');
    Route::put('/menu/{id}', [MenuController::class, 'update'])->name('merchant.menu.update');
    Route::delete('/menu/{id}', [MenuController::class, 'destroy'])->name('merchant.menu.destroy');
});

Route::middleware(['auth', 'verified', 'role:merchant'])->group(function () {
    Route::get('/merchant/profile', [ProfilController::class, 'index'])->name('merchant.profile.index');
    Route::get('/merchant/profile/edit', [ProfilController::class, 'edit'])->name('merchant.profile.edit');
    Route::put('/merchant/profile', [ProfilController::class, 'update'])->name('merchant.profile.update');
});


Route::get('/merchant/pesanan', function () {
    return view('merchant.pesanan');
})->middleware(['auth', 'verified', 'role:merchant'])->name('merchant.pesanan');

Route::get('/merchant/laporan', function () {
    return view('merchant.laporan');
})->middleware(['auth', 'verified', 'role:merchant'])->name('merchant.laporan');




Route::get('/customer/dashboard', [CustomerDashboardController::class, 'index'])->middleware(['auth', 'verified', 'role:customer'])->name('customer.dashboard');

//route menampilkan halaman pencarian makanan
Route::get('/customer/cari-makanan', function () {
    return view('customer.cari-makanan');
})->middleware(['auth', 'verified', 'role:customer'])->name('customer.cari.makanan');

//route menampilkan halaman Pemesanan Menu
Route::get('/customer/pemesanan-menu', function () {
    return view('customer.pemesanan-menu');
})->middleware(['auth', 'verified', 'role:customer'])->name('customer.pemesanan.menu');

//route menampilkan halaman Riwayat Pemesanan
Route::get('/customer/riwayat-pemesanan', function () {
    return view('customer.riwayat-pemesanan');
})->middleware(['auth', 'verified', 'role:customer'])->name('customer.riwayat.pemesanan');

//route menampilkan halaman Invoice Pemesanan
Route::get('/customer/invoice-pemesanan', function () {
    return view('customer.invoice-pemesanan');
})->middleware(['auth', 'verified', 'role:customer'])->name('customer.invoice.pemesanan');

//route menampilkan halaman Pengaturan Akun
Route::get('/customer/pengaturan-akun', function () {
    return view('customer.pengaturan-akun');
})->middleware(['auth', 'verified', 'role:customer'])->name('customer.pengaturan.akun');


// Route::get('/profile', function () {
//     return view('merchant.profile');
// })->middleware(['auth', 'verified'])->name('profile');
