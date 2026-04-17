<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Manage Items 
    Route::resource('items', App\Http\Controllers\ItemController::class);

    // Manage Stocks
    Route::resource('stocks', App\Http\Controllers\StockController::class)->only(['index', 'create', 'store']);

    // Reports
    Route::get('/reports/stock', [App\Http\Controllers\ReportController::class, 'stock'])->name('reports.stock');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('users', App\Http\Controllers\UserController::class)->except(['show']);
});

require __DIR__.'/auth.php';
