<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\ExcelController;

// Redirect halaman utama langsung ke halaman dokumen PDF
Route::get('/', function () {
    return redirect()->route('dokumen.index');
});

// ==========================================
// 1. ROUTE PENGELOLAAN PDF
// ==========================================
Route::get('/dokumen', [DokumenController::class, 'index'])->name('dokumen.index');
Route::post('/dokumen', [DokumenController::class, 'store'])->name('dokumen.store');
Route::get('/dokumen/{dokumen}/lihat', [DokumenController::class, 'show'])->name('dokumen.show');
Route::get('/dokumen/{dokumen}/download', [DokumenController::class, 'download'])->name('dokumen.download');
Route::post('/dokumen/merge', [DokumenController::class, 'merge'])->name('dokumen.merge');
Route::post('/dokumen/{dokumen}/split', [DokumenController::class, 'split'])->name('dokumen.split');

// ==========================================
// 2. ROUTE PENGELOLAAN EXCEL
// ==========================================
Route::get('/excel', [ExcelController::class, 'index'])->name('excel.index');
Route::post('/excel/import', [ExcelController::class, 'import'])->name('excel.import');
Route::get('/excel/export', [ExcelController::class, 'export'])->name('excel.export');