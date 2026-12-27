<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MedicineSearchController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pharmacist\InventoryController;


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
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory');
        Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
        Route::patch('/inventory/{inventory}', [InventoryController::class, 'update'])->name('inventory.update');
    });


Route::middleware(['auth', CheckRole::class . ':admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', fn () => 'لوحة المدير')->name('dashboard');
    });