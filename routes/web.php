<?php

use App\Http\Controllers\DashboardController; // <-- Import controller baru
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// ...

Route::middleware(['auth', 'verified'])->group(function () {
    // Ganti rute dashboard yang lama dengan yang ini
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
});

// ...
