<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\UserBukuController;
use App\Http\Controllers\UserPeminjamanController;
use App\Http\Controllers\UserPengembalianController;
use App\Http\Controllers\UserUlasanController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', [AuthController::class,'landing'])->name('landing');

Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login'])->name('login.post');

Route::get('/register', [AuthController::class,'showRegister'])->name('register');
Route::post('/register', [AuthController::class,'register'])->name('register.post');

Route::post('/logout', [AuthController::class,'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function(){

    Route::get('/admin', [AuthController::class,'adminDashboard'])
        ->name('admin.dashboard');

    Route::get('/admin/petugas', [UserController::class,'petugasIndex'])
        ->name('petugas.index');

    Route::get('/admin/petugas/create', [PetugasController::class,'create'])
        ->name('petugas.create');

    Route::post('/admin/petugas/store', [PetugasController::class,'store'])
        ->name('petugas.store');

    Route::get('/admin/pengembalian', [PengembalianController::class,'index'])
        ->name('pengembalian.index');

    Route::get('/admin/ulasan', [UlasanController::class,'index'])
        ->name('ulasan.index');

    Route::get('/admin/laporan', [LaporanController::class,'index'])
        ->name('laporan.index');

    Route::get('/admin/laporan/print-peminjaman', [LaporanController::class,'printPeminjaman'])
        ->name('laporan.print.peminjaman');

    Route::get('/admin/laporan/print-semua', [LaporanController::class,'printSemua'])
        ->name('laporan.print.semua');

});


/*
|--------------------------------------------------------------------------
| PETUGAS (HANYA LIHAT DATA)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function(){

    Route::get('/dashboard/petugas', [PetugasController::class,'dashboard'])
        ->name('petugas.dashboard');

    Route::get('/petugas/buku', [PetugasController::class,'bukuIndex'])
        ->name('petugas.buku.index');

    Route::get('/petugas/peminjaman', [PetugasController::class,'peminjamanIndex'])
        ->name('petugas.peminjaman.index');

    Route::get('/petugas/pengembalian', [PengembalianController::class,'petugasIndex'])
        ->name('petugas.pengembalian.index');

    Route::get('/petugas/laporan', [PetugasController::class,'laporan'])
        ->name('petugas.laporan');

});


/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function(){

    Route::get('/user/dashboard', [UserController::class,'dashboard'])
        ->name('user.dashboard');

    Route::get('/user/profile', [UserController::class,'profile'])
        ->name('user.profile');

    Route::post('/user/profile/update', [UserController::class,'updateProfile'])
        ->name('user.profile.update');

    /*
    | USER BUKU
    */

    Route::get('/user/buku', [UserBukuController::class,'index'])
        ->name('user.buku');

    Route::get('/user/buku/{id}', [UserBukuController::class,'show'])
        ->name('user.buku.detail');

    Route::post('/user/buku/favorit/{id}', [UserBukuController::class,'toggleFavorit'])
        ->name('user.favorit');

    Route::get('/user/favorit', [UserBukuController::class,'favorit'])
        ->name('user.favorit.page');

    /*
    | USER PEMINJAMAN
    */

    Route::post('/user/pinjam/{id}', [UserPeminjamanController::class,'store'])
        ->name('user.pinjam');

    Route::get('/user/peminjaman', [UserPeminjamanController::class,'index'])
        ->name('user.peminjaman');

    /*
    | USER PENGEMBALIAN
    */

    Route::post('/user/kembalikan/{id}', [UserPengembalianController::class,'kembalikan'])
        ->name('user.kembalikan');

    Route::get('/user/pengembalian', [UserPengembalianController::class,'index'])
        ->name('user.pengembalian');

    Route::get('/user/pengembalian/print/{id}', [UserPengembalianController::class,'printPengembalian'])
        ->name('user.pengembalian.print');

    /*
    | USER MENUNGGU
    */

    Route::get('/user/menunggu', [UserPeminjamanController::class,'menunggu'])
        ->name('user.menunggu');

    /*
    | USER ULASAN
    */

    Route::get('/user/ulasan/create/{buku_id}', [UserUlasanController::class,'create'])
        ->name('user.ulasan.create');

    Route::post('/user/ulasan/store', [UserUlasanController::class,'store'])
        ->name('user.ulasan.store');

});


/*
|--------------------------------------------------------------------------
| CRUD DATA (ADMIN)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function(){

    Route::resource('buku', BukuController::class);
    Route::resource('user', UserController::class)->except(['show']);
    Route::resource('kategori', KategoriController::class);
    Route::resource('peminjaman', PeminjamanController::class);

    Route::resource('ulasan', UlasanController::class);
    Route::resource('laporan', LaporanController::class);

});


/*
|--------------------------------------------------------------------------
| APPROVE PEMINJAMAN (ADMIN)
|--------------------------------------------------------------------------
*/

Route::post('/peminjaman/approve/{id}', [PeminjamanController::class,'approve'])
    ->name('peminjaman.approve');

Route::post('/peminjaman/tolak/{id}', [PeminjamanController::class,'tolak'])
    ->name('peminjaman.tolak');

Route::delete('/peminjaman/{id}', [PeminjamanController::class, 'destroy'])
    ->name('peminjaman.destroy');

Route::delete('/pengembalian/{id}', [PengembalianController::class, 'destroy'])
    ->name('pengembalian.destroy');

/*
|--------------------------------------------------------------------------
| APPROVE PENGEMBALIAN (ADMIN)
|--------------------------------------------------------------------------
*/

Route::post('/pengembalian/approve/{id}', [PengembalianController::class,'approvePengembalian'])
    ->name('pengembalian.approve');

Route::post('/pengembalian/tolak/{id}', [PengembalianController::class,'tolakPengembalian'])
    ->name('pengembalian.tolak');