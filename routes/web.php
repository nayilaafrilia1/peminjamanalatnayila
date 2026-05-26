<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

// Auth
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Auth\PeminjamAuthController;

// Dashboard
use App\Http\Controllers\Dashboard\DashboardAdminController;
use App\Http\Controllers\Dashboard\DashboardPetugasController;
use App\Http\Controllers\Dashboard\DashboardPeminjamController;

// Landing
use App\Http\Controllers\Landing\LandingController;

// Master
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\Master\KategoriController;
use App\Http\Controllers\Master\AlatController;

// Transaksi
use App\Http\Controllers\Transaksi\PeminjamanController;
use App\Http\Controllers\Transaksi\PengembalianController;

/*
|--------------------------------------------------------------------------
| PUBLIC / LANDING
|--------------------------------------------------------------------------
*/

Route::controller(LandingController::class)->group(function () {

    Route::get('/', 'home');

    Route::get('/tentang', 'tentang');

    Route::get('/kontak', 'kontak');

    Route::get('/daftaralat', 'daftaralat');

    Route::get('/kategori/{id}', 'kategori');

    Route::get('/detailalat/{id}', 'detailalat');
});

/*
|--------------------------------------------------------------------------
| AUTH USER
|--------------------------------------------------------------------------
*/

Route::controller(UserAuthController::class)->group(function () {

    Route::get('/loginuser', 'login')->name('login');

    Route::post('/loginuser', 'loginproses');

    Route::post('/logout', 'logout');
});

/*
|--------------------------------------------------------------------------
| AUTH PEMINJAM
|--------------------------------------------------------------------------
*/

Route::controller(PeminjamAuthController::class)->group(function () {

    Route::get('/loginpeminjam', 'login');

    Route::post('/loginpeminjam', 'loginproses');

    Route::get('/registerpeminjam', 'register');

    Route::post('/registerpeminjam', 'registerproses');

    Route::post('/logoutpeminjam', 'logout');
});

/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboardadmin', [
        DashboardAdminController::class,
        'index'
    ]);

    Route::resource('/user', UserController::class);
});

/*
|--------------------------------------------------------------------------
| ADMIN & PETUGAS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PETUGAS
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboardpetugas', [
        DashboardPetugasController::class,
        'index'
    ]);

    /*
    |--------------------------------------------------------------------------
    | MASTER DATA
    |--------------------------------------------------------------------------
    */

    Route::resource('/kategori', KategoriController::class);

    Route::resource('/alat', AlatController::class);

    /*
    |--------------------------------------------------------------------------
    | PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    Route::resource('/peminjaman', PeminjamanController::class);

    Route::get('/peminjaman/{id}/approve', [
        PeminjamanController::class,
        'approve'
    ])->name('peminjaman.approve');

    Route::get('/peminjaman/{id}/reject', [
        PeminjamanController::class,
        'reject'
    ])->name('peminjaman.reject');

    /*
    |--------------------------------------------------------------------------
    | PENGEMBALIAN
    |--------------------------------------------------------------------------
    */

    Route::resource('/pengembalian', PengembalianController::class);

    /*
    |--------------------------------------------------------------------------
    | LAPORAN
    |--------------------------------------------------------------------------
    */

    Route::get('/laporan/peminjaman', [
        PeminjamanController::class,
        'laporan'
    ])->name('laporan.peminjaman');

    Route::get('/laporan/pengembalian', [
        PengembalianController::class,
        'laporan'
    ])->name('laporan.pengembalian');

    /*
    |--------------------------------------------------------------------------
    | CETAK
    |--------------------------------------------------------------------------
    */

    Route::get('/cetak/peminjaman', [
        PeminjamanController::class,
        'cetak'
    ])->name('cetak.peminjaman');

    Route::get('/cetak/pengembalian', [
        PengembalianController::class,
        'cetak'
    ])->name('cetak.pengembalian');
});

/*
|--------------------------------------------------------------------------
| PEMINJAM ONLY
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:peminjam'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PEMINJAM
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboardpeminjam', [
        DashboardPeminjamController::class,
        'index'
    ]);

    /*
    |--------------------------------------------------------------------------
    | DAFTAR ALAT
    |--------------------------------------------------------------------------
    */

       Route::get('/alat-view', [AlatController::class, 'index']);
    Route::get('/alat-view/{id}', [AlatController::class, 'show']);

});

    /*
    |--------------------------------------------------------------------------
    | PEMINJAMAN SAYA
    |--------------------------------------------------------------------------
    */

    Route::get('/peminjaman-saya', [
        PeminjamanController::class,
        'index'
    ]);

    Route::get('/peminjaman-saya/create', [
        PeminjamanController::class,
        'create'
    ]);

    Route::post('/peminjaman-saya/store', [
        PeminjamanController::class,
        'store'
    ]);

    Route::get('/peminjaman-saya/{id}', [
        PeminjamanController::class,
        'show'
    ]);

    /*
    |--------------------------------------------------------------------------
    | PENGEMBALIAN SAYA
    |--------------------------------------------------------------------------
    */

    Route::get('/pengembalian-saya', [
        PengembalianController::class,
        'index'
    ]);
/*
|--------------------------------------------------------------------------
| 404
|--------------------------------------------------------------------------
*/

Route::fallback(function () {

    return view('errors.404');
});