<?php

use App\Http\Controllers\DosenController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LoginDosenController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// halaman login
Route::middleware('guest')->group(function () {
    Route::get('login-admin', [LoginController::class, 'form_login']); // panggil method form_login
    Route::post('proses_login', [LoginController::class, 'proses_login'])->name('proses_login');

    Route::get('login-dosen', [LoginDosenController::class, 'form_login_dosen']);
    Route::post('proses-login-dosen', [LoginDosenController::class, 'proses_login_dosen'])->name('login_dosen');
});

Route::middleware('admin')->group(function () {
    // masukkan ke dalam sini
    Route::get('/dosen', [DosenController::class, 'index'])->name('dosen');
    Route::get('/form_dosen', [DosenController::class, 'create'])->name('form_dosen');
    Route::post('/storeDosen', [DosenController::class, 'store']);
    Route::get('/destroydosen/{id}', [DosenController::class, 'destroy']);
    Route::get('/editdosen/{id}', [DosenController::class, 'edit']);
    Route::post('/DosenUpdate/{id}', [DosenController::class, 'update']);
    Route::post('/logout', function () {
        Auth::guard('admin')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login-dosen');
    })->name('logout');
});

Route::middleware('dosen')->group(function () {
    // masukkan ke dalam sini
    Route::get('tes-dosen', function () {
        return view('tes-dosen');
    });

    // logout
    Route::post('/logout', function () {
        Auth::guard('dosen')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login-dosen');
    })->name('logout');
});
