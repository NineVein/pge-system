<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MaterialRequestController;
use App\Http\Controllers\StockOpnameController;
use Illuminate\Support\Facades\Route;

// 1. ROUTE DEFAULT (Arahkan ke Login atau Dashboard)
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. ROUTE SISTEM WMS (WAJIB LOGIN)
Route::middleware('auth')->group(function () {
    
    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // FLOW 1: REQUEST BARANG
    Route::get('/requests', [MaterialRequestController::class, 'index'])->name('requests.index');
    Route::post('/requests', [MaterialRequestController::class, 'store'])->middleware('role:peminta');
    Route::post('/requests/{id}/approve', [MaterialRequestController::class, 'approve'])->middleware('role:supervisor');
    Route::post('/requests/{id}/reject', [MaterialRequestController::class, 'reject'])->middleware('role:supervisor');
    Route::post('/requests/{id}/process', [MaterialRequestController::class, 'process'])->middleware('role:operator');

    // FLOW 2: INVENTORY CORE 
    Route::middleware('role:operator,supervisor')->group(function () {
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::post('/inventory/import', [InventoryController::class, 'importExcel'])->name('inventory.import');
    });

    // FLOW 3: STOK OPNAME 
    Route::middleware('role:operator')->group(function () {
        Route::get('/opname', [StockOpnameController::class, 'index'])->name('opname.index');
        Route::post('/opname/store', [StockOpnameController::class, 'store'])->name('opname.store');
        Route::post('/opname/{id}/submit', [StockOpnameController::class, 'submitFisik'])->name('opname.submit');
    });

    // REPORT PDF 
    Route::get('/opname/{id}/pdf', [StockOpnameController::class, 'exportPdf'])->name('opname.pdf')->middleware('role:supervisor,operator');

    // PROFILE BAWAAN BREEZE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// MEMANGGIL ROUTE LOGIN/LOGOUT DARI BREEZE
require __DIR__.'/auth.php';