<?php

use App\Http\Controllers\ShoeController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShoeController::class, 'landing'])->name('home');
Route::get('/shoes/{slug}', [ShoeController::class, 'show'])->name('shoes.show');

Route::view('dashboard', 'livewire.user.dashboard-page')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::prefix('user')->name('user.')->middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'livewire.user.dashboard-page')->name('dashboard');
    Route::view('orders', 'livewire.user.orders-page')->name('orders.index');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::view('dashboard', 'livewire.admin.dashboard-page')->name('dashboard');
    Route::view('products', 'livewire.admin.products-page')->name('products.index');
});

Route::view('profile', 'livewire.user.profile-page')
    ->middleware(['auth'])
    ->name('profile');
Route::put('profile', [UserProfileController::class, 'update'])->middleware(['auth', 'verified'])->name('profile.update');

require __DIR__.'/auth.php';
