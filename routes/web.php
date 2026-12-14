<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EggController;
use App\Http\Controllers\MiniGameController;
use App\Http\Controllers\PetCareController;
use App\Http\Controllers\PetNameController;
use App\Http\Controllers\PetPlacementController;
use App\Http\Controllers\ShopController;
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
    Route::get('/mini-games', [MiniGameController::class, 'index'])->name('mini-games.index');
    Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
    Route::post('/shop/purchase', [ShopController::class, 'purchase'])->name('shop.purchase');
    Route::post('/mini-games/rounds', [MiniGameController::class, 'start'])->name('mini-games.rounds.start');
    Route::get('/mini-games/rounds/{round}', [MiniGameController::class, 'show'])->name('mini-games.rounds.show');
    Route::post('/mini-games/rounds/{round}/answer', [MiniGameController::class, 'answer'])->name('mini-games.rounds.answer');
    Route::post('/eggs/{eggType}/adopt', [EggController::class, 'adopt'])->name('eggs.adopt');
    Route::post('/eggs/{egg}/care', [EggController::class, 'care'])->name('eggs.care');
    Route::post('/pets/{pet}/care', [PetCareController::class, 'store'])->name('pets.care');
    Route::put('/pets/{pet}/name', [PetNameController::class, 'update'])->name('pets.name');
    Route::put('/pets/{pet}/placement', [PetPlacementController::class, 'update'])->name('pets.placement');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
