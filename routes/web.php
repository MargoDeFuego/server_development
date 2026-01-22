<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ThingController;
use App\Http\Controllers\PlaceController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /**
     * ADMIN: полный список вещей со всеми свойствами
     */
    Route::get('/admin/things', [ThingController::class, 'all'])
        ->name('admin.things')
        ->middleware('can:things.viewAll');

    /**
     * USER: страницы вещей (не админ)
     */
    Route::get('/things/my', [ThingController::class, 'my'])->name('things.my')->middleware('can:things.user');
    Route::get('/things/repair', [ThingController::class, 'repair'])->name('things.repair')->middleware('can:things.user');
    Route::get('/things/work', [ThingController::class, 'work'])->name('things.work')->middleware('can:things.user');
    Route::get('/things/used', [ThingController::class, 'used'])->name('things.used')->middleware('can:things.user');

    Route::resource('things', ThingController::class)
        ->where(['thing' => '[0-9]+'])
        ->middleware('can:things.user');

    Route::post('/things/{thing}/transfer', [ThingController::class, 'transfer'])
        ->name('things.transfer')
        ->middleware('can:things.user');

    Route::resource('places', PlaceController::class);
    /**
     * PLACES: CRUD только админу
     */
    Route::resource('places', PlaceController::class)
        ->middleware('can:places.manage');
});

require __DIR__.'/auth.php';
