<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\WasteTypeController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/deposits', [AdminController::class, 'deposits'])->name('deposits');
    Route::get('/deposits/{deposit}', [AdminController::class, 'showDeposit'])->name('deposits.show');
    Route::delete('/deposits/{deposit}', [AdminController::class, 'destroyDeposit'])->name('deposits.destroy');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::post('/reports/generate', [AdminController::class, 'generateReport'])->name('reports.generate');
    Route::get('/mitra', [AdminController::class, 'mitra'])->name('mitra');
    Route::post('/mitra',[AdminController::class, 'store'])->name('mitra.store');
    Route::get('/mitra/create', [AdminController::class, 'create'])->name('mitra.create');
    Route::get('/mitra/{bank}/edit', [AdminController::class, 'edit'])->name('mitra.edit');
    Route::put('/mitra/{bank}', [AdminController::class, 'update'])->name('mitra.update');
    Route::delete('/mitra/{bank}', [AdminController::class, 'destroy'])->name('mitra.destroy');
    Route::post('/mitra/{id}/approve', [AdminController::class, 'approveBank'])->name('mitra.approve');
    Route::resource('waste-types', \App\Http\Controllers\WasteTypeController::class);
});