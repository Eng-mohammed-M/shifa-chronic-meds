<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MedicineSearchController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

Route::get('/', [MedicineSearchController::class, 'index'])->name('search.index');
Route::get('/medicines/{medicine}', [MedicineSearchController::class, 'show'])->name('medicines.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', CheckRole::class . ':pharmacist'])
    ->prefix('pharmacist')
    ->name('pharmacist.')
    ->group(function () {
        Route::get('/inventory', fn () => 'لوحة مخزون الصيدلي')->name('inventory');
    });

Route::middleware(['auth', CheckRole::class . ':admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', fn () => 'لوحة المدير')->name('dashboard');
    });
