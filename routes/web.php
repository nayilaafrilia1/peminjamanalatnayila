<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AUTH CONTROLLER
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Auth\PeminjamAuthController;

/*
|--------------------------------------------------------------------------
| DASHBOARD CONTROLLER
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Dashboard\DashboardAdminController;
use App\Http\Controllers\Dashboard\DashboardPetugasController;
use App\Http\Controllers\Dashboard\DashboardPeminjamController;

/*
|--------------------------------------------------------------------------
| LANDING CONTROLLER
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Landing\LandingController;

/*
|--------------------------------------------------------------------------
| MASTER CONTROLLER
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\Master\KategoriController;
use App\Http\Controllers\Master\AlatController;

/*
|--------------------------------------------------------------------------
| TRANSAKSI CONTROLLER
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Transaksi\PeminjamanController;
use App\Http\Controllers\Transaksi\PengembalianController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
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

    Route::get('/loginuser', 'login')
        ->name('login');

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
| ADMIN & PETUGAS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,petugas'])
    ->group(function () {

    /*
    |--------------------------------------------------------------------------
    | KATEGORI
    |--------------------------------------------------------------------------
    */

    Route::resource('/kategori', KategoriController::class);

    /*
    |--------------------------------------------------------------------------
    | ALAT
    |--------------------------------------------------------------------------
    */

    Route::resource('/alat', AlatController::class);

    /*
    |--------------------------------------------------------------------------
    | PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    Route::resource('/peminjaman',
        PeminjamanController::class);

    Route::get('/peminjaman-approve/{id}',
        [PeminjamanController::class, 'approve']);

    Route::get('/peminjaman-reject/{id}',
        [PeminjamanController::class, 'reject']);

    /*
    |--------------------------------------------------------------------------
    | PENGEMBALIAN
    |--------------------------------------------------------------------------
    */

    Route::resource('/pengembalian',
        PengembalianController::class);
});

/*
|--------------------------------------------------------------------------
| KHUSUS ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboardadmin',
        [DashboardAdminController::class, 'index']);

    /*
    |--------------------------------------------------------------------------
    | CRUD USER
    |--------------------------------------------------------------------------
    */

    Route::resource('/user', UserController::class);
});

/*
|--------------------------------------------------------------------------
| KHUSUS PETUGAS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:petugas'])
    ->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PETUGAS
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboardpetugas',
        [DashboardPetugasController::class, 'index']);
});

/*
|--------------------------------------------------------------------------
| KHUSUS PEMINJAM
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:peminjam'])
    ->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PEMINJAM
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboardpeminjam',
        [DashboardPeminjamController::class, 'index']);

    /*
    |--------------------------------------------------------------------------
    | PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    Route::resource('/peminjaman',
        PeminjamanController::class)
            ->only([
                'index',
                'create',
                'store',
                'show'
            ]);
});

/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/

Route::fallback(function () {

    return view('errors.404');
});