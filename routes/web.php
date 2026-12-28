<?php

use App\Http\Controllers\BicycleController;
use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');

Route::get('/', [BicycleController::class, 'index'])->name('home');
Route::get('/basikal/{bicycle}', [BicycleController::class, 'show'])->name('shop.show');
Route::post('/basikal/{bicycle}/order', [BicycleController::class, 'storeOrder'])->name('shop.order');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
