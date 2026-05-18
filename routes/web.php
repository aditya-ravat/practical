<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('task/change-user/{id}', [TaskController::class, 'changeUser'])->name('task.change-user');
    Route::post('task/change-user/{id}', [TaskController::class, 'storeUser'])->name('task.store-user');
    Route::get('task/change-status/{id}', [TaskController::class, 'storeStatus'])->name('task.change-status');
    Route::resource('task', TaskController::class);
    Route::resource('roles', RoleController::class);
});

require __DIR__.'/auth.php';
