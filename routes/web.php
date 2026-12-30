<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KamarController;
use Illuminate\Support\Facades\Route;


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('kamar.index'));
    Route::get('/kamar', [KamarController::class, 'index'])->name('kamar.index');

    Route::middleware(\App\Http\Middleware\AdminOnly::class)->group(function () {
        Route::resource('kamar', KamarController::class)->except(['index', 'show']);
    });

    Route::get('/api/kamar', fn () => \App\Models\Kamar::all());
});
