<?php

use App\Http\Controllers\Auth\CustomAuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminUserController;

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
});


require __DIR__.'/auth.php';


Route::post('/login', [CustomAuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.submit');

Route::post('/logout', [CustomAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::post('/admin/users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])
    ->middleware('auth')
    ->name('admin.users.reset-password');