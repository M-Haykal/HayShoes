<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ShoeController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\Route;

Route::get('locale/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'], true)) {
        session(['locale' => $locale]);
    }

    return back();
})->name('locale.switch');

Route::get('/', [ShoeController::class, 'landing'])->name('home');
Route::get('/shoes/{slug}', [ShoeController::class, 'show'])->name('shoes.show');

Route::prefix('api/wilayah')->name('api.wilayah.')->group(function () {
    Route::get('provinces', [WilayahController::class, 'provinces'])->name('provinces');
    Route::get('regencies/{provinceCode}', [WilayahController::class, 'regencies'])->name('regencies');
    Route::get('districts/{regencyCode}', [WilayahController::class, 'districts'])->name('districts');
    Route::get('villages/{districtCode}', [WilayahController::class, 'villages'])->name('villages');
});

Route::view('dashboard', 'livewire.user.dashboard-page')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::prefix('user')->name('user.')->middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'livewire.user.dashboard-page')->name('dashboard');
    Route::view('orders', 'livewire.user.orders-page')->name('orders.index');
    Route::get('cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('cart', [CartController::class, 'store'])->name('cart.store');
    Route::delete('cart/{index}', [CartController::class, 'destroy'])->name('cart.destroy');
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
