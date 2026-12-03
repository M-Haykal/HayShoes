<?php

use App\Http\Controllers\ShoeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShoeController::class, 'landing'])->name('home');
Route::get('/shoes/{slug}', [ShoeController::class, 'show'])->name('shoes.show');

Route::view('dashboard', 'user.dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::prefix('user')->name('user.')->middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'user.dashboard')->name('dashboard');
    Route::view('orders', 'user.orders.index')->name('orders.index');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::view('dashboard', 'admin.dashboard')->name('dashboard');
    Route::view('products', 'admin.products.index')->name('products.index');
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
