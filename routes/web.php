<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', 'login');

Route::get('/language/{locale}', [LanguageController::class, 'update'])
    ->name('language.update');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class,'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::delete('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::delete('/tasks/delete-old-tasks', [TaskController::class,'destroyOldTasks'])->name('tasks.destroy-old-tasks');

    Route::get('/tasks', [TaskController::class,'index'])->name('tasks.index');
    Route::get('/tasks/due-tasks', [TaskController::class,'dueTasks'])->name('tasks.due-tasks');

    Route::get('/tasks/create', [TaskController::class,'create'])->name('tasks.create');
    Route::post('/tasks', [TaskController::class,'store'])->name('tasks.store');

    Route::get('/tasks/{task}/edit', [TaskController::class,'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}', [TaskController::class,'update'])->name('tasks.update');

    Route::get('/tasks/{task}', [TaskController::class,'show'])->name('tasks.show');
    Route::delete('/tasks/{task}', [TaskController::class,'destroy'])->name('tasks.destroy');

    Route::get('/profile', [ProfileController::class,'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class,'update'])->name('profile.update');

});
