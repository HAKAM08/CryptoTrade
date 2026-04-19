<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CryptoController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');
Route::get('/crypto/{id}', [CryptoController::class, 'show'])->middleware('auth')->name('crypto.show');
Route::get('/deposit', [WalletController::class, 'form'])->name('deposit.form')->middleware('auth');
Route::post('/deposit', [WalletController::class, 'deposit'])->name('deposit')->middleware('auth');
Route::post('/crypto/{id}/buy', [CryptoController::class, 'buy'])->name('crypto.buy')->middleware('auth');
Route::post('/crypto/{id}/sell', [CryptoController::class, 'sell'])->name('crypto.sell')->middleware('auth');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/wallet', [WalletController::class, 'index'])->name('wallet')->middleware('auth');
