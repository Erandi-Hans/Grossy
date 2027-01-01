<?php

use App\Http\Controllers\Auth\CustomAuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\Admin\AdminCategoryController;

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

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::post('users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])
            ->name('users.reset-password');
            // Inside Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(...)
Route::resource('categories', AdminCategoryController::class)->except(['show']); 
    });


    // Authenticated POS modules accessible to both Admin and Staff users.
Route::middleware(['auth'])->group(function () {
    Route::resource('stocks', StockController::class)->except(['show']);
    Route::resource('customers', CustomerController::class)->except(['show']);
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

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

