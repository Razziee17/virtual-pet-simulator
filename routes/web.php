<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EggController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/garden', [EggController::class, 'index'])->name('garden');
    Route::post('/eggs/{eggType}/adopt', [EggController::class, 'adopt'])->name('eggs.adopt');
    Route::post('/eggs/{egg}/care', [EggController::class, 'care'])->name('eggs.care');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
