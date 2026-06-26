<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', 'login');

Route::get('/language/{locale}', [LanguageController::class, 'update'])
    ->name('language.update');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class,'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::view('/home', 'home')->name('home'); // after login here to move
    Route::delete('/logout', [AuthController::class, 'destroy'])->name('logout');
});
