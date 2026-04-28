<?php

use App\Http\Controllers\BankController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:mitra'])->prefix('mitra')->name('mitra.')->group(function () {
    Route::get('/dashboard', [BankController::class, 'dashboard'])->name('dashboard');
    Route::post('/verify/{deposit}', [BankController::class, 'verify'])->name('verify');
    Route::post('/reject/{deposit}', [BankController::class, 'reject'])->name('reject');
    Route::get('/history', [BankController::class, 'history'])->name('history');
});