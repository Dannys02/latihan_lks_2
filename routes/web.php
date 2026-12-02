<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RentalController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::middleware('auth')->group(function () {
    Route::resource('products', ProductController::class)->except(['show', 'create']);
    Route::resource('rentals', RentalController::class)->except(['show', 'create']);
    Route::patch('/rentals/{rental}/return', [RentalController::class, 'returnRental'])->name('rentals.return');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
