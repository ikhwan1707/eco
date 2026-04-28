<?php

use App\Http\Controllers\AIScanController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\MapController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:warga'])->prefix('warga')->name('warga.')->group(function () {
    Route::resource('deposits', DepositController::class);
    Route::get('/ai-scan', [AIScanController::class, 'index'])->name('ai-scan');
    Route::post('/ai-scan/detect', [AIScanController::class, 'detect'])->name('ai-scan.detect');
    Route::get('/pilih-bank', [MapController::class, 'index'])->name('map');
    Route::post('/pilih-bank', [MapController::class, 'selectBank'])->name('map.select');
});