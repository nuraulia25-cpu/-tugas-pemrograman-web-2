<?php

use App\Http\Controllers\ApotekController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PembelianController;
use Illuminate\Support\Facades\Route;



Route::get('/apotek', [ApotekController::class, 'index'])->name('apotek.index');
Route::get('/apotek/create', [ApotekController::class, 'create'])->name('apotek.create');
Route::post('/apotek', [ApotekController::class, 'store'])->name('apotek.store');
Route::get('/apotek/{apotek}/edit', [ApotekController::class, 'edit'])->name('apotek.edit');
Route::put('/apotek/{apotek}', [ApotekController::class, 'update'])->name('apotek.update');
Route::delete('/apotek/{apotek}', [ApotekController::class, 'destroy'])->name('apotek.destroy');
Route::get('/apotek/{apotek}', [ApotekController::class, 'show'])->name('apotek.show');

Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
Route::get('/supplier/create', [SupplierController::class, 'create'])->name('supplier.create');
Route::post('/supplier', [SupplierController::class, 'store'])->name('supplier.store');
Route::get('/supplier/{supplier}/edit', [SupplierController::class, 'edit'])->name('supplier.edit');
Route::get('/supplier/{supplier}', [SupplierController::class, 'show'])->name('supplier.show');
Route::put('/supplier/{supplier}', [SupplierController::class, 'update'])->name('supplier.update');
Route::delete('/supplier/{supplier}', [SupplierController::class, 'destroy'])->name('supplier.destroy');

Route::get('/pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
Route::get('/pembelian/create', [PembelianController::class, 'create'])->name('pembelian.create');
Route::post('/pembelian', [PembelianController::class, 'store'])->name('pembelian.store');
Route::get('/pembelian/{pembelian}/edit', [PembelianController::class, 'edit'])->name('pembelian.edit');
Route::delete('/pembelian/{pembelian}', [PembelianController::class, 'destroy'])->name('pembelian.destroy');
Route::get('/pembelian/{pembelian}', [PembelianController::class, 'show'])->name('pembelian.show');
Route::put('/pembelian/{pembelian}', [PembelianController::class, 'update'])->name('pembelian.update');

Route::get('/', function () {
    return to_route('apotek.index');
});
