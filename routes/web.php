<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [SessionController::class, 'create'])->name('login');
Route::post('/login', [SessionController::class, 'store'])->middleware('guest');
Route::get('/api/version', fn () => response()->json(['laravel' => app()->version()]));

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/logout', [SessionController::class, 'destroy']);
    Route::get('/portfolio', [PortfolioController::class, 'show']);
    Route::get('/portfolio/data', [PortfolioController::class, 'index']);
    Route::put('/portfolio/data', [PortfolioController::class, 'update']);
});
