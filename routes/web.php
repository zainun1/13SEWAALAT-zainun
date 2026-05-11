<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLLER
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Landing\LandingController;
use App\Http\Controllers\Auth\ControllerAuthUser;
use App\Http\Controllers\Auth\ControllerAuthPenyewa;
use App\Http\Controllers\Dashboard\ControllerDashboardAdmin;
use App\Http\Controllers\Dashboard\ControllerDashboardPetugas;
use App\Http\Controllers\Dashboard\ControllerDashboardPenyewa;

use App\Http\Controllers\Master\ControllerUser;
use App\Http\Controllers\Master\ControllerKategori;
use App\Http\Controllers\Master\ControllerMerk;
use App\Http\Controllers\Master\ControllerKondisi;
use App\Http\Controllers\Master\ControllerAlat;
use App\Http\Controllers\Master\ControllerPenyewa;

/*
|--------------------------------------------------------------------------
| LANDING (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::controller(LandingController::class)->group(function () {

    Route::get('/', 'home')->name('home');

    Route::get('/artikel/{slug}', 'detail')->name('artikel.detail');

    // WAJIB: list dulu, baru detail
    Route::get('/kategori', 'kategoriList')->name('daftar.kategori');
    Route::get('/kategori/{slug}', 'kategori')->name('kategori.detail');

    Route::get('/tag/{tag}', 'tag')->name('tag');

    Route::get('/tentang', 'tentang')->name('tentang');
    Route::get('/kontak', 'kontak')->name('kontak');
    Route::get('/daftar-isi', 'daftarIsi')->name('daftarisi');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/loginuser', fn() => view('auth.loginuser'))->name('login.user');
Route::get('/loginpenyewa', fn() => view('auth.loginPenyewa'))->name('login.penyewa');
Route::get('/registerpenyewa', fn() => view('auth.registerPenyewa'))->name('register.penyewa');

Route::post('/loginuser', [ControllerAuthUser::class, 'login'])->name('login.user.post');
Route::post('/loginpenyewa', [ControllerAuthPenyewa::class, 'login'])->name('login.penyewa.post');
Route::post('/registerpenyewa', [ControllerAuthPenyewa::class, 'register'])->name('register.penyewa.post');

Route::post('/logout', [ControllerAuthUser::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::middleware(['login'])->group(function () {

    Route::get('/dashboard/admin', [ControllerDashboardAdmin::class, 'index'])
        ->name('dashboard.admin');

    Route::get('/dashboard/petugas', [ControllerDashboardPetugas::class, 'index'])
        ->name('dashboard.petugas');

    Route::get('/dashboard/penyewa', [ControllerDashboardPenyewa::class, 'index'])
        ->name('dashboard.penyewa');
});

/*
|--------------------------------------------------------------------------
| ADMIN (MASTER DATA) ✅ FIX DISINI
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['login'])->group(function () {

    Route::resource('user', ControllerUser::class);
    Route::resource('kategori', ControllerKategori::class);
    Route::resource('merk', ControllerMerk::class);
    Route::resource('kondisi', ControllerKondisi::class);
    Route::resource('alat', ControllerAlat::class);
    Route::resource('penyewa', ControllerPenyewa::class);
});

/*
|--------------------------------------------------------------------------
| DEFAULT LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return redirect()->route('login.user');
})->name('login');
