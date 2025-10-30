<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [UserController::class, 'home'])->name('home');

// 🔹 Auth
Route::get('/register', [UserController::class, 'showRegister'])->name('register');
Route::post('/register', [UserController::class, 'register']);
Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

// 🔹 Halaman umum
Route::get('/upcoming/{film}', function ($film) {
    return view('upcoming', compact('film'));
});
Route::get('/detail/{film_id}', [UserController::class, 'detail'])->name('detail');

// 🔹 Hanya untuk user login
Route::middleware('auth')->group(function () {
    // Profil
    Route::get('/profil', [UserController::class, 'profil'])->name('profil');
    Route::put('/profil', [UserController::class, 'update'])->name('profil.update');

    // Kursi
    Route::get('/kursi', [UserController::class, 'kursi'])->name('kursi');

    // Pembayaran / Transaksi
    Route::get('/transaksi', [UserController::class, 'index'])->name('transaksi.index'); // halaman daftar transaksi
    Route::get('/transaksi/{id}', [UserController::class, 'show'])->name('transaksi.show'); // detail transaksi
    Route::get('/transaksi', [UserController::class, 'transaksi'])->name('transaksi'); // tombol "lanjut bayar"

    // 🔹 Route POST untuk proses bayar (INI penting biar gak error POST not supported)
    Route::post('/transaksi', [UserController::class, 'transaksi'])->name('transaksi'); // generate Snap Token & bayar

    // Update profil
    Route::post('/profile/update', [UserController::class, 'updateProfile'])->name('profile.update');
});

// 🔹 Callback Midtrans (tidak pakai auth)
Route::post('/transaksi/callback', [UserController::class, 'callback'])->name('transaksi.callback');

// 🔹 Route ambil Snap Token Midtrans manual (kalau perlu)
Route::post('/get-snap-token', [UserController::class, 'getSnapToken'])->name('get.snap.token');