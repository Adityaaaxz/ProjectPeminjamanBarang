<?php

use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfoUserController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ResetController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StokBarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::group(['middleware' => 'auth'], function () {

	// Dashboard
	Route::get('/', [HomeController::class, 'home'])->name('home');
	Route::get('dashboard', function () {
		return view('dashboard');
	})->name('dashboard');

	// USER MANAGEMENT - dengan nama route user.*
	Route::get('user-management', [UserManagementController::class, 'index'])->name('user-management');
	Route::post('user-management', [UserManagementController::class, 'store'])->name('user.store');
	Route::get('user-management/{id}/edit', [UserManagementController::class, 'edit'])->name('user.edit');
	Route::put('user-management/{user}', [UserManagementController::class, 'update'])->name('user.update');
	Route::delete('user-management/{user}', [UserManagementController::class, 'destroy'])->name('user.destroy'); // Ini yang digunakan di view

	// STOK BARANG
	Route::get('stok_barang', [StokBarangController::class, 'index'])->name('stok_barang');
	Route::post('stok_barang', [StokBarangController::class, 'store'])->name('stok.store');
	Route::delete('stok_barang/{stok}', [StokBarangController::class, 'destroy'])->name('stok.destroy');

	// PEMINJAMAN
	Route::get('peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
	Route::post('peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
	Route::put('peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
	Route::delete('peminjaman/{id}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');

	// PENGEMBALIAN
	Route::get('pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
	Route::post('pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');
	Route::get('pengembalian/detail/{id}', [PengembalianController::class, 'getDetailPeminjaman'])->name('pengembalian.detail');
	Route::get('pengembalian/{id}', [PengembalianController::class, 'show'])->name('pengembalian.show');
	Route::delete('pengembalian/{id}', [PengembalianController::class, 'destroy'])->name('pengembalian.destroy');
	// routes/web.php
	Route::get('pengembalian/detail/{id}', [PengembalianController::class, 'getDetailPeminjaman'])->name('pengembalian.detail');

	// USER PROFILE
	Route::get('user-profile', [InfoUserController::class, 'create'])->name('user-profile');
	Route::post('user-profile', [InfoUserController::class, 'store'])->name('user-profile.store');

	// Logout
	Route::get('logout', [SessionsController::class, 'destroy'])->name('logout');
});

Route::group(['middleware' => 'guest'], function () {
	Route::get('register', [RegisterController::class, 'create'])->name('register');
	Route::post('register', [RegisterController::class, 'store'])->name('register.store');
	Route::get('login', [SessionsController::class, 'create'])->name('login');
	Route::post('session', [SessionsController::class, 'store'])->name('session');
	Route::get('login/forgot-password', [ResetController::class, 'create'])->name('forgot-password');
	Route::post('forgot-password', [ResetController::class, 'sendEmail'])->name('forgot-password.send');
	Route::get('reset-password/{token}', [ResetController::class, 'resetPass'])->name('password.reset');
	Route::post('reset-password', [ChangePasswordController::class, 'changePassword'])->name('password.update');
});
